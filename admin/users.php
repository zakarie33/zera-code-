<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();
$db = getDB();

// Handle block/unblock
if (isset($_GET['toggle_status']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $db->prepare("SELECT status FROM users WHERE id = ? AND role = 'user'");
    $stmt->execute([$id]);
    $user = $stmt->fetch();
    if ($user) {
        $newStatus = $user['status'] === 'active' ? 'blocked' : 'active';
        $db->prepare("UPDATE users SET status = ? WHERE id = ?")->execute([$newStatus, $id]);
    }
    header("Location: " . BASE_URL . "/admin/users.php");
    exit;
}

$users = $db->query("SELECT u.*, (SELECT COUNT(*) FROM orders WHERE user_id = u.id AND status = 'approved') as total_purchases FROM users u WHERE u.role = 'user' ORDER BY u.created_at DESC")->fetchAll();

$page = 'users';
include __DIR__ . '/includes/layout.php';
?>

<div class="admin-content-header">
    <h2>Users</h2>
    <p>Manage registered users</p>
</div>

<div class="dashboard-card">
    <div class="table-responsive">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Purchases</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="6" class="text-center py-4">No users yet</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px;height:32px;border-radius:50%;background:rgba(34,197,94,0.1);display:flex;align-items:center;justify-content:center;color:var(--accent);font-size:0.8rem;font-weight:600;">
                                        <?= strtoupper(substr($u['name'], 0, 1)) ?>
                                    </div>
                                    <strong style="color:var(--text-main);"><?= sanitize($u['name']) ?></strong>
                                </div>
                            </td>
                            <td><?= sanitize($u['email']) ?></td>
                            <td><?= $u['total_purchases'] ?></td>
                            <td><span class="status-badge <?= $u['status'] ?>"><?= ucfirst($u['status']) ?></span></td>
                            <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <a href="?toggle_status=1&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-custom" onclick="return confirm('<?= $u['status'] === 'active' ? 'Block' : 'Unblock' ?> this user?')">
                                    <i class="fas fa-<?= $u['status'] === 'active' ? 'ban' : 'check' ?>"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/includes/layout-footer.php'; ?>
