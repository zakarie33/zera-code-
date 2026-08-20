<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$db = getDB();

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action === 'approve') {
        $db->prepare("UPDATE reviews SET status = 'approved' WHERE id = ?")->execute([$id]);
        // Update project rating
        $review = $db->prepare("SELECT project_id FROM reviews WHERE id = ?");
        $review->execute([$id]);
        $r = $review->fetch();
        if ($r) {
            $db->prepare("UPDATE projects SET rating_avg = (SELECT AVG(rating) FROM reviews WHERE project_id = ? AND status = 'approved'), rating_count = (SELECT COUNT(*) FROM reviews WHERE project_id = ? AND status = 'approved') WHERE id = ?")->execute([$r['project_id'], $r['project_id'], $r['project_id']]);
        }
    } elseif ($action === 'delete') {
        $db->prepare("DELETE FROM reviews WHERE id = ?")->execute([$id]);
    }
    header("Location: " . BASE_URL . "/admin/reviews.php");
    exit;
}

$reviews = $db->query("SELECT r.*, u.name as user_name, p.title as project_title FROM reviews r JOIN users u ON r.user_id = u.id JOIN projects p ON r.project_id = p.id ORDER BY r.created_at DESC")->fetchAll();

$page = 'reviews';
include __DIR__ . '/includes/layout.php';
?>

<div class="admin-content-header">
    <h2>Reviews</h2>
    <p>Manage customer reviews</p>
</div>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Project</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reviews)): ?>
                    <tr><td colspan="7" class="text-center py-4">No reviews yet</td></tr>
                <?php else: ?>
                    <?php foreach ($reviews as $r): ?>
                        <tr>
                            <td><strong style="color:var(--text-main);"><?= sanitize($r['user_name']) ?></strong></td>
                            <td><?= sanitize(truncate($r['project_title'], 30)) ?></td>
                            <td>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star" style="font-size:0.7rem;<?= $i <= $r['rating'] ? 'color:#f59e0b;' : 'color:var(--text-secondary);' ?>"></i>
                                <?php endfor; ?>
                            </td>
                            <td><?= sanitize(truncate($r['comment'], 50)) ?></td>
                            <td><span class="status-badge <?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                            <td><?= timeAgo($r['created_at']) ?></td>
                            <td>
                                <?php if ($r['status'] === 'pending'): ?>
                                    <a href="?action=approve&id=<?= $r['id'] ?>" class="btn btn-sm btn-primary-custom"><i class="fas fa-check"></i></a>
                                <?php endif; ?>
                                <a href="?action=delete&id=<?= $r['id'] ?>" class="btn btn-sm" style="color:#ef4444;" onclick="return confirm('Delete this review?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
