<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$db = getDB();

// Handle delete
if (isset($_GET['delete']) && validateCSRF($_GET['token'] ?? '')) {
    $id = intval($_GET['delete']);
    $db->prepare("DELETE FROM projects WHERE id = ?")->execute([$id]);
    header("Location: " . BASE_URL . "/admin/projects.php?msg=deleted");
    exit;
}

// Handle toggle featured/trending
if (isset($_GET['toggle'])) {
    $id = intval($_GET['id'] ?? 0);
    $field = $_GET['toggle'] === 'featured' ? 'is_featured' : 'is_trending';
    $db->prepare("UPDATE projects SET $field = NOT $field WHERE id = ?")->execute([$id]);
    header("Location: " . BASE_URL . "/admin/projects.php");
    exit;
}

$projects = $db->query("SELECT p.*, c.name as category_name FROM projects p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC")->fetchAll();

$page = 'projects';
include __DIR__ . '/includes/layout.php';
?>

<div class="admin-content-header d-flex justify-content-between align-items-center">
    <div>
        <h2>Projects</h2>
        <p>Manage your marketplace projects</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/project-form.php" class="btn btn-primary-custom">
        <i class="fas fa-plus me-2"></i>Add Project
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <script>document.addEventListener('DOMContentLoaded', () => showToast('<?= $_GET['msg'] === 'deleted' ? 'Project deleted' : 'Project saved' ?> successfully'));</script>
<?php endif; ?>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Project</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Sales</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($projects)): ?>
                    <tr><td colspan="7" class="text-center py-4">No projects yet. <a href="<?= BASE_URL ?>/admin/project-form.php" style="color:var(--accent);">Add your first project</a></td></tr>
                <?php else: ?>
                    <?php foreach ($projects as $p): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($p['thumbnail']): ?>
                                        <img src="<?= BASE_URL ?>/uploads/<?= $p['thumbnail'] ?>" style="width:40px;height:30px;object-fit:cover;border-radius:4px;">
                                    <?php endif; ?>
                                    <strong style="color:var(--text-main);"><?= sanitize(truncate($p['title'], 35)) ?></strong>
                                </div>
                            </td>
                            <td><?= sanitize($p['category_name']) ?></td>
                            <td style="color:var(--accent);font-weight:600;"><?= formatPrice($p['price']) ?></td>
                            <td><?= $p['sales_count'] ?></td>
                            <td><span class="status-badge <?= $p['status'] ?>"><?= ucfirst($p['status']) ?></span></td>
                            <td>
                                <a href="?toggle=featured&id=<?= $p['id'] ?>" class="btn btn-sm" style="<?= $p['is_featured'] ? 'color:#f59e0b;' : 'color:var(--text-secondary);' ?>">
                                    <i class="fas fa-star"></i>
                                </a>
                                <a href="?toggle=trending&id=<?= $p['id'] ?>" class="btn btn-sm" style="<?= $p['is_trending'] ? 'color:#ef4444;' : 'color:var(--text-secondary);' ?>">
                                    <i class="fas fa-fire"></i>
                                </a>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>/admin/project-form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-custom"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?= $p['id'] ?>&token=<?= generateCSRFToken() ?>" class="btn btn-sm" style="color:#ef4444;" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
