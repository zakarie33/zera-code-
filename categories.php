<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Categories';
$db = getDB();

$categoriesStmt = $db->query("SELECT c.*, (SELECT COUNT(*) FROM projects WHERE category_id = c.id AND status = 'active') as project_count FROM categories c WHERE c.status = 'active' ORDER BY c.sort_order ASC");
$categories = $categoriesStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>All Categories</h1>
        <p>Browse projects by category</p>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div class="row g-4">
            <?php foreach ($categories as $cat): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <a href="<?= BASE_URL ?>/browse.php?category=<?= $cat['slug'] ?>" class="category-card d-block" style="padding:2rem;">
                        <i class="<?= $cat['icon'] ?>" style="font-size:2.5rem;"></i>
                        <h5 class="mt-3"><?= sanitize($cat['name']) ?></h5>
                        <p><?= $cat['project_count'] ?> projects</p>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
