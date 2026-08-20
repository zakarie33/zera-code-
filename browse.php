<?php
$pageTitle = 'Browse Projects';
require_once __DIR__ . '/config/config.php';
$db = getDB();

$search = sanitize($_GET['search'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$technology = sanitize($_GET['technology'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'newest');
$filter = sanitize($_GET['filter'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;

$where = ["p.status = 'active'"];
$params = [];

if ($search) {
    $where[] = "(p.title LIKE ? OR p.short_description LIKE ? OR p.technologies LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($category) {
    $where[] = "c.slug = ?";
    $params[] = $category;
}

if ($technology) {
    $where[] = "p.technologies LIKE ?";
    $params[] = "%$technology%";
}

if ($filter === 'featured') {
    $where[] = "p.is_featured = 1";
} elseif ($filter === 'trending') {
    $where[] = "p.is_trending = 1";
}

$whereClause = implode(' AND ', $where);

$orderBy = match($sort) {
    'price_low' => 'p.price ASC',
    'price_high' => 'p.price DESC',
    'popular' => 'p.sales_count DESC',
    'rating' => 'p.rating_avg DESC',
    default => 'p.created_at DESC'
};

$countStmt = $db->prepare("SELECT COUNT(*) FROM projects p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereClause");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

$pagination = paginate($total, $perPage, $page);

$stmt = $db->prepare("SELECT p.*, c.name as category_name FROM projects p LEFT JOIN categories c ON p.category_id = c.id WHERE $whereClause ORDER BY $orderBy LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}");
$stmt->execute($params);
$projects = $stmt->fetchAll();

$categoriesStmt = $db->query("SELECT c.*, (SELECT COUNT(*) FROM projects WHERE category_id = c.id AND status = 'active') as project_count FROM categories c WHERE c.status = 'active' ORDER BY c.sort_order ASC");
$categories = $categoriesStmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Browse Projects</h1>
        <p>Discover premium source codes and digital systems</p>
    </div>
</div>

<div class="page-body">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <form method="GET" action="">
                        <?php if ($search): ?>
                            <input type="hidden" name="search" value="<?= $search ?>">
                        <?php endif; ?>
                        
                        <div class="filter-group">
                            <h6>Categories</h6>
                            <?php foreach ($categories as $cat): ?>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="category" value="<?= $cat['slug'] ?>" id="cat_<?= $cat['id'] ?>" <?= $category === $cat['slug'] ? 'checked' : '' ?> onchange="this.form.submit()">
                                    <label class="form-check-label" for="cat_<?= $cat['id'] ?>">
                                        <?= sanitize($cat['name']) ?> <small>(<?= $cat['project_count'] ?>)</small>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="filter-group">
                            <h6>Sort By</h6>
                            <select name="sort" class="form-control form-control-dark" onchange="this.form.submit()">
                                <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
                                <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Most Popular</option>
                                <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Best Rated</option>
                                <option value="price_low" <?= $sort === 'price_low' ? 'selected' : '' ?>>Price: Low to High</option>
                                <option value="price_high" <?= $sort === 'price_high' ? 'selected' : '' ?>>Price: High to Low</option>
                            </select>
                        </div>
                        
                        <?php if ($category || $filter || $technology): ?>
                            <a href="<?= BASE_URL ?>/browse.php<?= $search ? '?search=' . urlencode($search) : '' ?>" class="btn btn-outline-custom w-100">
                                <i class="fas fa-times me-2"></i>Clear Filters
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
            
            <!-- Projects Grid -->
            <div class="col-lg-9">
                <div class="sort-bar">
                    <p class="mb-0" style="color:var(--text-secondary);font-size:0.9rem;">
                        Showing <strong style="color:var(--text-main);"><?= $total ?></strong> projects
                        <?php if ($search): ?> for "<strong style="color:var(--accent);"><?= $search ?></strong>"<?php endif; ?>
                    </p>
                </div>
                
                <div class="row g-4">
                    <?php if (empty($projects)): ?>
                        <div class="col-12 text-center py-5">
                            <i class="fas fa-search" style="font-size:3rem;color:var(--text-secondary);opacity:0.3;"></i>
                            <h5 class="mt-3" style="color:var(--text-secondary);">No projects found</h5>
                            <p class="text-secondary-custom">Try adjusting your search or filters</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($projects as $project): ?>
                            <div class="col-md-6 col-xl-4">
                                <?php include __DIR__ . '/includes/project-card.php'; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($pagination['total_pages'] > 1): ?>
                    <nav class="pagination-custom">
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="page-link <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
