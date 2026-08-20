<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$db = getDB();

// Handle approve/reject
if (isset($_GET['action']) && isset($_GET['id'])) {
    $orderId = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action === 'approve') {
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        
        if ($order && $order['status'] !== 'approved') {
            $db->prepare("UPDATE orders SET status = 'approved', approved_at = NOW() WHERE id = ?")->execute([$orderId]);
            
            $exists = $db->prepare("SELECT id FROM downloads WHERE order_id = ?");
            $exists->execute([$orderId]);
            if (!$exists->fetch()) {
                $db->prepare("INSERT INTO downloads (user_id, project_id, order_id) VALUES (?, ?, ?)")->execute([$order['user_id'], $order['project_id'], $orderId]);
            }
            
            $db->prepare("UPDATE projects SET sales_count = sales_count + 1 WHERE id = ?")->execute([$order['project_id']]);
            
            addNotification($order['user_id'], 'Payment Approved', 'Your payment for order ' . $order['order_number'] . ' has been approved. You can now download the project.', 'order', BASE_URL . '/user/downloads.php');
        }
    } elseif ($action === 'reject') {
        $db->prepare("UPDATE orders SET status = 'rejected', rejected_at = NOW() WHERE id = ?")->execute([$orderId]);
        
        $stmt = $db->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        if ($order) {
            addNotification($order['user_id'], 'Payment Rejected', 'Your payment for order ' . $order['order_number'] . ' was not verified. Please contact support.', 'order', BASE_URL . '/user/purchases.php');
        }
    }
    
    header("Location: " . BASE_URL . "/admin/orders.php");
    exit;
}

// Handle admin notes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_notes'])) {
    $orderId = intval($_POST['order_id']);
    $notes = sanitize($_POST['admin_notes']);
    $db->prepare("UPDATE orders SET admin_notes = ? WHERE id = ?")->execute([$notes, $orderId]);
    header("Location: " . BASE_URL . "/admin/orders.php");
    exit;
}

$statusFilter = sanitize($_GET['status'] ?? '');
$where = '';
$params = [];
if ($statusFilter) {
    $where = "WHERE o.status = ?";
    $params = [$statusFilter];
}

$orders = $db->prepare("SELECT o.*, u.name as user_name, u.email as user_email, p.title as project_title FROM orders o JOIN users u ON o.user_id = u.id JOIN projects p ON o.project_id = p.id $where ORDER BY o.created_at DESC");
$orders->execute($params);
$orders = $orders->fetchAll();

$page = 'orders';
include __DIR__ . '/includes/layout.php';
?>

<div class="admin-content-header">
    <h2>Orders</h2>
    <p>Manage and verify payment orders</p>
</div>

<!-- Filter tabs -->
<div class="d-flex gap-2 mb-4 flex-wrap">
    <a href="?status=" class="btn <?= !$statusFilter ? 'btn-primary-custom' : 'btn-outline-custom' ?> btn-sm">All</a>
    <a href="?status=pending" class="btn <?= $statusFilter === 'pending' ? 'btn-primary-custom' : 'btn-outline-custom' ?> btn-sm">Pending</a>
    <a href="?status=approved" class="btn <?= $statusFilter === 'approved' ? 'btn-primary-custom' : 'btn-outline-custom' ?> btn-sm">Approved</a>
    <a href="?status=rejected" class="btn <?= $statusFilter === 'rejected' ? 'btn-primary-custom' : 'btn-outline-custom' ?> btn-sm">Rejected</a>
</div>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Project</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Transaction ID</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="9" class="text-center py-4">No orders found</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><strong style="color:var(--text-main);"><?= $o['order_number'] ?></strong></td>
                            <td>
                                <div><?= sanitize($o['user_name']) ?></div>
                                <small style="color:var(--text-secondary);"><?= $o['sender_phone'] ?></small>
                            </td>
                            <td><?= sanitize(truncate($o['project_title'], 25)) ?></td>
                            <td style="color:var(--accent);font-weight:600;"><?= formatPrice($o['amount']) ?></td>
                            <td><span class="tech-badge"><?= strtoupper(str_replace('_', ' ', $o['payment_method'])) ?></span></td>
                            <td><code style="color:var(--text-main);"><?= sanitize($o['transaction_id']) ?></code></td>
                            <td><span class="status-badge <?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                            <td><?= timeAgo($o['created_at']) ?></td>
                            <td>
                                <?php if ($o['status'] === 'pending'): ?>
                                    <a href="?action=approve&id=<?= $o['id'] ?>" class="btn btn-sm btn-primary-custom" onclick="return confirm('Approve this payment?')">
                                        <i class="fas fa-check"></i>
                                    </a>
                                    <a href="?action=reject&id=<?= $o['id'] ?>" class="btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444;border:1px solid rgba(239,68,68,0.3);border-radius:6px;" onclick="return confirm('Reject this payment?')">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if ($o['payment_screenshot']): ?>
                                    <a href="<?= BASE_URL ?>/uploads/<?= $o['payment_screenshot'] ?>" target="_blank" class="btn btn-sm btn-outline-custom">
                                        <i class="fas fa-image"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
