<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$db = getDB();

$totalUsers = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalProjects = $db->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$totalOrders = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$approvedOrders = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'approved'")->fetchColumn();
$totalRevenue = $db->query("SELECT COALESCE(SUM(amount), 0) FROM orders WHERE status = 'approved'")->fetchColumn();

$recentOrders = $db->query("SELECT o.*, u.name as user_name, p.title as project_title FROM orders o JOIN users u ON o.user_id = u.id JOIN projects p ON o.project_id = p.id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();

$topProjects = $db->query("SELECT * FROM projects ORDER BY sales_count DESC LIMIT 5")->fetchAll();

$page = 'dashboard';
include __DIR__ . '/includes/layout.php';
?>

<div class="admin-content-header">
    <h2>Dashboard</h2>
    <p>Welcome back, <?= sanitize($_SESSION['user_name']) ?></p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="dashboard-stat">
                <div class="icon green"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-info">
                    <h4><?= formatPrice($totalRevenue) ?></h4>
                    <p>Total Revenue</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="dashboard-stat">
                <div class="icon blue"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-info">
                    <h4><?= $totalOrders ?></h4>
                    <p>Total Orders</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="dashboard-stat">
                <div class="icon orange"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <h4><?= $pendingOrders ?></h4>
                    <p>Pending Payments</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="dashboard-stat">
                <div class="icon purple"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h4><?= $totalUsers ?></h4>
                    <p>Total Users</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-8">
        <div class="dashboard-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Recent Orders</h5>
                <a href="<?= BASE_URL ?>/admin/orders.php" class="btn btn-outline-custom btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>Order</th>
                            <th>Customer</th>
                            <th>Project</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentOrders)): ?>
                            <tr><td colspan="6" class="text-center py-4">No orders yet</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td><strong style="color:var(--text-main);"><?= $order['order_number'] ?></strong></td>
                                    <td><?= sanitize($order['user_name']) ?></td>
                                    <td><?= sanitize(truncate($order['project_title'], 30)) ?></td>
                                    <td style="color:var(--accent);font-weight:600;"><?= formatPrice($order['amount']) ?></td>
                                    <td><span class="status-badge <?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></td>
                                    <td><?= timeAgo($order['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Top Projects -->
    <div class="col-lg-4">
        <div class="dashboard-card">
            <h5 class="mb-3">Top Projects</h5>
            <?php if (empty($topProjects)): ?>
                <p style="color:var(--text-secondary);font-size:0.85rem;">No projects yet</p>
            <?php else: ?>
                <?php foreach ($topProjects as $tp): ?>
                    <div class="d-flex align-items-center gap-3 mb-3 p-2" style="background:var(--bg-secondary);border-radius:8px;">
                        <div style="width:40px;height:40px;border-radius:8px;background:rgba(34,197,94,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-code" style="color:var(--accent);"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div style="font-size:0.85rem;font-weight:500;"><?= sanitize(truncate($tp['title'], 25)) ?></div>
                            <small style="color:var(--text-secondary);"><?= $tp['sales_count'] ?> sales</small>
                        </div>
                        <strong style="color:var(--accent);font-size:0.85rem;"><?= formatPrice($tp['price']) ?></strong>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
