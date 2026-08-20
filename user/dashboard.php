<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../config/config.php';
requireLogin();
$db = getDB();

$userId = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'approved'");
$stmt->execute([$userId]);
$totalPurchases = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'pending'");
$stmt->execute([$userId]);
$pendingOrders = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COALESCE(SUM(download_count), 0) FROM downloads WHERE user_id = ?");
$stmt->execute([$userId]);
$totalDownloads = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COUNT(*) FROM reviews WHERE user_id = ?");
$stmt->execute([$userId]);
$totalReviews = $stmt->fetchColumn();

$recentOrders = $db->prepare("SELECT o.*, p.title as project_title, p.thumbnail FROM orders o JOIN projects p ON o.project_id = p.id WHERE o.user_id = ? ORDER BY o.created_at DESC LIMIT 5");
$recentOrders->execute([$userId]);
$recentOrders = $recentOrders->fetchAll();

// Get notifications
$notifications = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$notifications->execute([$userId]);
$notifications = $notifications->fetchAll();

// Mark as read
$db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?")->execute([$userId]);

include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-page">
    <div class="container">
        <div class="mb-4">
            <h2 style="font-weight:700;">Welcome, <?= sanitize($_SESSION['user_name']) ?></h2>
            <p style="color:var(--text-secondary);">Here's your account overview</p>
        </div>
        
        <!-- Stats -->
        <div class="row g-4 mb-4">
            <div class="col-6 col-md-3">
                <div class="dashboard-card">
                    <div class="dashboard-stat">
                        <div class="icon green"><i class="fas fa-shopping-bag"></i></div>
                        <div class="stat-info">
                            <h4><?= $totalPurchases ?></h4>
                            <p>Purchases</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="dashboard-card">
                    <div class="dashboard-stat">
                        <div class="icon orange"><i class="fas fa-clock"></i></div>
                        <div class="stat-info">
                            <h4><?= $pendingOrders ?></h4>
                            <p>Pending</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="dashboard-card">
                    <div class="dashboard-stat">
                        <div class="icon blue"><i class="fas fa-download"></i></div>
                        <div class="stat-info">
                            <h4><?= $totalDownloads ?></h4>
                            <p>Downloads</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="dashboard-card">
                    <div class="dashboard-stat">
                        <div class="icon purple"><i class="fas fa-star"></i></div>
                        <div class="stat-info">
                            <h4><?= $totalReviews ?></h4>
                            <p>Reviews</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Recent Orders</h5>
                        <a href="<?= BASE_URL ?>/user/purchases.php" class="btn btn-outline-custom btn-sm">View All</a>
                    </div>
                    <?php if (empty($recentOrders)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-cart" style="font-size:2rem;color:var(--text-secondary);opacity:0.3;"></i>
                            <p class="mt-2" style="color:var(--text-secondary);">No orders yet. <a href="<?= BASE_URL ?>/browse.php" style="color:var(--accent);">Browse projects</a></p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <div class="d-flex align-items-center gap-3 mb-3 p-3" style="background:var(--bg-secondary);border-radius:10px;">
                                <?php if ($order['thumbnail']): ?>
                                    <img src="<?= BASE_URL ?>/uploads/<?= $order['thumbnail'] ?>" style="width:50px;height:40px;object-fit:cover;border-radius:6px;">
                                <?php else: ?>
                                    <div style="width:50px;height:40px;border-radius:6px;background:var(--bg-card);display:flex;align-items:center;justify-content:center;">
                                        <i class="fas fa-code" style="color:var(--accent);"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <div style="font-size:0.85rem;font-weight:500;"><?= sanitize(truncate($order['project_title'], 40)) ?></div>
                                    <small style="color:var(--text-secondary);"><?= $order['order_number'] ?> &bull; <?= timeAgo($order['created_at']) ?></small>
                                </div>
                                <div class="text-end">
                                    <div style="font-size:0.9rem;font-weight:600;color:var(--accent);"><?= formatPrice($order['amount']) ?></div>
                                    <span class="status-badge <?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Notifications -->
            <div class="col-lg-4">
                <div class="dashboard-card">
                    <h5 class="mb-3">Notifications</h5>
                    <?php if (empty($notifications)): ?>
                        <p style="color:var(--text-secondary);font-size:0.85rem;">No notifications yet.</p>
                    <?php else: ?>
                        <?php foreach ($notifications as $notif): ?>
                            <div class="mb-3 p-2" style="border-left:3px solid var(--accent);padding-left:1rem !important;">
                                <div style="font-size:0.85rem;font-weight:500;"><?= sanitize($notif['title']) ?></div>
                                <small style="color:var(--text-secondary);"><?= sanitize($notif['message']) ?></small>
                                <div><small style="color:var(--text-secondary);opacity:0.7;"><?= timeAgo($notif['created_at']) ?></small></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Quick Actions -->
                <div class="dashboard-card mt-4">
                    <h5 class="mb-3">Quick Actions</h5>
                    <a href="<?= BASE_URL ?>/browse.php" class="btn btn-outline-custom w-100 mb-2 text-start">
                        <i class="fas fa-compass me-2"></i>Browse Projects
                    </a>
                    <a href="<?= BASE_URL ?>/user/downloads.php" class="btn btn-outline-custom w-100 mb-2 text-start">
                        <i class="fas fa-download me-2"></i>My Downloads
                    </a>
                    <a href="<?= getWhatsAppLink() ?>" class="btn btn-whatsapp-sm w-100 text-start" target="_blank">
                        <i class="fab fa-whatsapp me-2"></i>Get Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
