<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$db = getDB();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $db->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    header("Location: " . BASE_URL . "/admin/categories.php");
    exit;
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $id = intval($_POST['id'] ?? 0);
        $name = sanitize($_POST['name']);
        $slug = slugify($name);
        $icon = sanitize($_POST['icon'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $sortOrder = intval($_POST['sort_order'] ?? 0);
        
        if (empty($name)) {
            $error = 'Category name is required.';
        } else {
            if ($id) {
                $db->prepare("UPDATE categories SET name = ?, slug = ?, icon = ?, description = ?, sort_order = ? WHERE id = ?")->execute([$name, $slug, $icon, $description, $sortOrder, $id]);
            } else {
                $db->prepare("INSERT INTO categories (name, slug, icon, description, sort_order) VALUES (?, ?, ?, ?, ?)")->execute([$name, $slug, $icon, $description, $sortOrder]);
            }
            header("Location: " . BASE_URL . "/admin/categories.php");
            exit;
        }
    }
}

$categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM projects WHERE category_id = c.id) as project_count FROM categories c ORDER BY c.sort_order ASC")->fetchAll();

$page = 'categories';
include __DIR__ . '/includes/layout.php';
?>

<div class="admin-content-header">
    <h2>Categories</h2>
    <p>Manage project categories</p>
</div>

<div class="row g-4">
    <!-- Add Category Form -->
    <div class="col-lg-4">
        <div class="dashboard-card">
            <h5 class="mb-3">Add Category</h5>
            <form method="POST" class="admin-form">
                <?= csrfField() ?>
                <input type="hidden" name="id" value="">
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Icon (Font Awesome class)</label>
                    <input type="text" name="icon" class="form-control" placeholder="fa-solid fa-code">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
                <button type="submit" class="btn btn-primary-custom w-100">
                    <i class="fas fa-plus me-2"></i>Add Category
                </button>
            </form>
        </div>
    </div>
    
    <!-- Categories List -->
    <div class="col-lg-8">
        <div class="dashboard-card">
            <div class="table-responsive">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>Icon</th>
                            <th>Name</th>
                            <th>Projects</th>
                            <th>Order</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td><i class="<?= $cat['icon'] ?>" style="color:var(--accent);font-size:1.2rem;"></i></td>
                                <td><strong style="color:var(--text-main);"><?= sanitize($cat['name']) ?></strong></td>
                                <td><?= $cat['project_count'] ?></td>
                                <td><?= $cat['sort_order'] ?></td>
                                <td>
                                    <a href="?delete=<?= $cat['id'] ?>" class="btn btn-sm" style="color:#ef4444;" onclick="return confirm('Delete this category?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
