<?php
$pageTitle = 'My Purchases';
require_once __DIR__ . '/../config/config.php';
requireLogin();
$db = getDB();

$userId = $_SESSION['user_id'];
$orders = $db->prepare("SELECT o.*, p.title as project_title, p.thumbnail, p.slug FROM orders o JOIN projects p ON o.project_id = p.id WHERE o.user_id = ? ORDER BY o.created_at DESC");
$orders->execute([$userId]);
$orders = $orders->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-page">
    <div class="container">
        <div class="mb-4">
            <h2 style="font-weight:700;">My Purchases</h2>
            <p style="color:var(--text-secondary);">View all your orders and their status</p>
        </div>
        
        <div class="dashboard-card">
            <?php if (empty($orders)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-shopping-bag" style="font-size:3rem;color:var(--text-secondary);opacity:0.3;"></i>
                    <h5 class="mt-3" style="color:var(--text-secondary);">No purchases yet</h5>
                    <p class="text-secondary-custom">Start exploring our premium projects</p>
                    <a href="<?= BASE_URL ?>/browse.php" class="btn btn-primary-custom">Browse Projects</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table-dark-custom">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Project</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong style="color:var(--text-main);"><?= $order['order_number'] ?></strong></td>
                                    <td>
                                        <a href="<?= BASE_URL ?>/project.php?slug=<?= $order['slug'] ?>" style="color:var(--text-main);">
                                            <?= sanitize(truncate($order['project_title'], 30)) ?>
                                        </a>
                                    </td>
                                    <td style="color:var(--accent);font-weight:600;"><?= formatPrice($order['amount']) ?></td>
                                    <td><span class="tech-badge"><?= strtoupper(str_replace('_', ' ', $order['payment_method'])) ?></span></td>
                                    <td><span class="status-badge <?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                    <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                    <td>
                                        <?php if ($order['status'] === 'approved'): ?>
                                            <a href="<?= BASE_URL ?>/download.php?order=<?= $order['id'] ?>" class="btn btn-sm btn-primary-custom" title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <a href="<?= BASE_URL ?>/user/review.php?project=<?= $order['project_id'] ?>" class="btn btn-sm btn-outline-custom" title="Review">
                                                <i class="fas fa-star"></i>
                                            </a>
                                        <?php elseif ($order['status'] === 'pending'): ?>
                                            <span style="font-size:0.75rem;color:#f59e0b;">Awaiting verification</span>
                                        <?php elseif ($order['status'] === 'rejected'): ?>
                                            <a href="<?= getWhatsAppLink('Hello, my order ' . $order['order_number'] . ' was rejected. Can you help?') ?>" target="_blank" class="btn btn-sm btn-whatsapp-sm">
                                                <i class="fab fa-whatsapp"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
