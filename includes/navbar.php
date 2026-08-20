<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand brand-name" href="<?= BASE_URL ?>">
            Zera<span>code</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/browse.php">Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/categories.php">Categories</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/contact.php">Contact</a>
                </li>
            </ul>
            <div class="navbar-actions">
                <?php if (isLoggedIn()): ?>
                    <div class="dropdown">
                        <button class="btn btn-nav-user dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i>
                            <?= sanitize($_SESSION['user_name'] ?? 'Account') ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-dark">
                            <?php if (isAdmin()): ?>
                                <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/"><i class="fas fa-gauge-high me-2"></i>Admin Panel</a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/dashboard.php"><i class="fas fa-th-large me-2"></i>Dashboard</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/purchases.php"><i class="fas fa-shopping-bag me-2"></i>My Purchases</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/downloads.php"><i class="fas fa-download me-2"></i>Downloads</a></li>
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>/user/profile.php"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/login.php" class="btn btn-outline-light btn-sm me-2">Login</a>
                    <a href="<?= BASE_URL ?>/register.php" class="btn btn-primary-custom btn-sm">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
