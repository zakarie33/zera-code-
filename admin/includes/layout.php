<?php
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/../../config/config.php';
    requireAdmin();
}
if (!isset($db)) {
    $db = getDB();
}
?>
<!DOCTYPE html>
<html lang="en" class="admin-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= getSetting('site_name') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-header">
            <h4 class="brand-name">Zera<span>code</span></h4>
            <small style="color:var(--text-secondary);font-size:0.7rem;">ADMIN PANEL</small>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/admin/" class="sidebar-link <?= $page === 'dashboard' ? 'active' : '' ?>">
                <i class="fas fa-gauge-high"></i><span>Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/projects.php" class="sidebar-link <?= $page === 'projects' ? 'active' : '' ?>">
                <i class="fas fa-code"></i><span>Projects</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/categories.php" class="sidebar-link <?= $page === 'categories' ? 'active' : '' ?>">
                <i class="fas fa-folder"></i><span>Categories</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/orders.php" class="sidebar-link <?= $page === 'orders' ? 'active' : '' ?>">
                <i class="fas fa-shopping-cart"></i><span>Orders</span>
                <?php 
                $pendingCount = $db->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
                if ($pendingCount > 0): ?>
                    <span class="sidebar-badge"><?= $pendingCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>/admin/users.php" class="sidebar-link <?= $page === 'users' ? 'active' : '' ?>">
                <i class="fas fa-users"></i><span>Users</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/reviews.php" class="sidebar-link <?= $page === 'reviews' ? 'active' : '' ?>">
                <i class="fas fa-star"></i><span>Reviews</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/settings.php" class="sidebar-link <?= $page === 'settings' ? 'active' : '' ?>">
                <i class="fas fa-gear"></i><span>Settings</span>
            </a>
            <a href="<?= BASE_URL ?>/admin/reports.php" class="sidebar-link <?= $page === 'reports' ? 'active' : '' ?>">
                <i class="fas fa-chart-bar"></i><span>Reports</span>
            </a>
            <div class="sidebar-divider"></div>
            <a href="<?= BASE_URL ?>" class="sidebar-link">
                <i class="fas fa-globe"></i><span>View Site</span>
            </a>
            <a href="<?= BASE_URL ?>/logout.php" class="sidebar-link text-danger">
                <i class="fas fa-sign-out-alt"></i><span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
        <!-- Topbar -->
        <header class="admin-topbar">
            <button class="sidebar-toggle" onclick="document.getElementById('adminSidebar').classList.toggle('collapsed')">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-right">
                <span style="color:var(--text-secondary);font-size:0.85rem;">
                    <i class="fas fa-user-circle me-1"></i><?= sanitize($_SESSION['user_name']) ?>
                </span>
            </div>
        </header>
        
        <div class="admin-content">
