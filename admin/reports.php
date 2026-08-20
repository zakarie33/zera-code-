<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$db = getDB();

// Revenue stats
$totalRevenue = $db->query("SELECT COALESCE(SUM(amount), 0) FROM orders WHERE status = 'approved'")->fetchColumn();
$monthlyRevenue = $db->query("SELECT COALESCE(SUM(amount), 0) FROM orders WHERE status = 'approved' AND MONTH(approved_at) = MONTH(NOW()) AND YEAR(approved_at) = YEAR(NOW())")->fetchColumn();
$weeklyRevenue = $db->query("SELECT COALESCE(SUM(amount), 0) FROM orders WHERE status = 'approved' AND approved_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();

// Monthly revenue breakdown (last 6 months)
$monthlyData = $db->query("SELECT DATE_FORMAT(approved_at, '%Y-%m') as month, SUM(amount) as revenue, COUNT(*) as orders FROM orders WHERE status = 'approved' AND approved_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY month ORDER BY month ASC")->fetchAll();

// Top selling projects
$topSelling = $db->query("SELECT p.title, p.sales_count, p.price, (p.sales_count * p.price) as total_revenue FROM projects p ORDER BY p.sales_count DESC LIMIT 10")->fetchAll();

// Orders by payment method
$methodStats = $db->query("SELECT payment_method, COUNT(*) as count, SUM(amount) as total FROM orders WHERE status = 'approved' GROUP BY payment_method ORDER BY total DESC")->fetchAll();

// User registration stats
$newUsersThisMonth = $db->query("SELECT COUNT(*) FROM users WHERE MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())")->fetchColumn();
$totalDownloads = $db->query("SELECT COALESCE(SUM(download_count), 0) FROM downloads")->fetchColumn();

$page = 'reports';
include __DIR__ . '/includes/layout.php';
?>

<div class="admin-content-header">
    <h2>Reports</h2>
    <p>Sales, revenue, and platform analytics</p>
</div>

<!-- Revenue Overview -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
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
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-stat">
                <div class="icon blue"><i class="fas fa-calendar"></i></div>
                <div class="stat-info">
                    <h4><?= formatPrice($monthlyRevenue) ?></h4>
                    <p>This Month</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="dashboard-card">
            <div class="dashboard-stat">
                <div class="icon purple"><i class="fas fa-chart-line"></i></div>
                <div class="stat-info">
                    <h4><?= formatPrice($weeklyRevenue) ?></h4>
                    <p>This Week</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Top Selling Projects -->
    <div class="col-lg-8">
        <div class="dashboard-card mb-4">
            <h5 class="mb-3">Top Selling Projects</h5>
            <div class="table-responsive">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Project</th>
                            <th>Sales</th>
                            <th>Price</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topSelling as $i => $ts): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong style="color:var(--text-main);"><?= sanitize(truncate($ts['title'], 40)) ?></strong></td>
                                <td><?= $ts['sales_count'] ?></td>
                                <td><?= formatPrice($ts['price']) ?></td>
                                <td style="color:var(--accent);font-weight:600;"><?= formatPrice($ts['total_revenue']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Monthly Revenue -->
        <div class="dashboard-card">
            <h5 class="mb-3">Monthly Revenue (Last 6 Months)</h5>
            <?php if (empty($monthlyData)): ?>
                <p style="color:var(--text-secondary);">No revenue data yet.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table-dark-custom">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Orders</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($monthlyData as $md): ?>
                                <tr>
                                    <td><strong style="color:var(--text-main);"><?= date('F Y', strtotime($md['month'] . '-01')) ?></strong></td>
                                    <td><?= $md['orders'] ?></td>
                                    <td style="color:var(--accent);font-weight:600;"><?= formatPrice($md['revenue']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Sidebar Stats -->
    <div class="col-lg-4">
        <div class="dashboard-card mb-4">
            <h5 class="mb-3">Payment Methods</h5>
            <?php if (empty($methodStats)): ?>
                <p style="color:var(--text-secondary);font-size:0.85rem;">No payment data yet.</p>
            <?php else: ?>
                <?php foreach ($methodStats as $ms): ?>
                    <div class="d-flex justify-content-between align-items-center mb-3 p-2" style="background:var(--bg-secondary);border-radius:8px;">
                        <span style="font-size:0.85rem;font-weight:500;"><?= strtoupper(str_replace('_', ' ', $ms['payment_method'])) ?></span>
                        <div class="text-end">
                            <div style="font-size:0.85rem;color:var(--accent);font-weight:600;"><?= formatPrice($ms['total']) ?></div>
                            <small style="color:var(--text-secondary);"><?= $ms['count'] ?> orders</small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="dashboard-card mb-4">
            <h5 class="mb-3">Quick Stats</h5>
            <div class="d-flex justify-content-between mb-3">
                <span style="color:var(--text-secondary);font-size:0.85rem;">New Users (This Month)</span>
                <strong><?= $newUsersThisMonth ?></strong>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span style="color:var(--text-secondary);font-size:0.85rem;">Total Downloads</span>
                <strong><?= $totalDownloads ?></strong>
            </div>
            <div class="d-flex justify-content-between">
                <span style="color:var(--text-secondary);font-size:0.85rem;">Approved Orders</span>
                <strong><?= $db->query("SELECT COUNT(*) FROM orders WHERE status='approved'")->fetchColumn() ?></strong>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
