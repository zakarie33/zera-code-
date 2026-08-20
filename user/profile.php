<?php
$pageTitle = 'Profile Settings';
require_once __DIR__ . '/../config/config.php';
requireLogin();
$db = getDB();

$userId = $_SESSION['user_id'];
$user = currentUser();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request.';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'update_profile') {
            $name = sanitize($_POST['name']);
            $phone = sanitize($_POST['phone'] ?? '');
            
            if (empty($name)) {
                $error = 'Name is required.';
            } else {
                $db->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?")->execute([$name, $phone, $userId]);
                $_SESSION['user_name'] = $name;
                $success = 'Profile updated successfully.';
                $user = currentUser();
            }
        } elseif ($action === 'change_password') {
            $current = $_POST['current_password'] ?? '';
            $new = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';
            
            if (!password_verify($current, $user['password'])) {
                $error = 'Current password is incorrect.';
            } elseif (strlen($new) < 6) {
                $error = 'New password must be at least 6 characters.';
            } elseif ($new !== $confirm) {
                $error = 'New passwords do not match.';
            } else {
                $hashed = password_hash($new, PASSWORD_DEFAULT);
                $db->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hashed, $userId]);
                $success = 'Password changed successfully.';
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="dashboard-page">
    <div class="container">
        <div class="mb-4">
            <h2 style="font-weight:700;">Profile Settings</h2>
            <p style="color:var(--text-secondary);">Manage your account information</p>
        </div>
        
        <?php if ($success): ?>
            <script>document.addEventListener('DOMContentLoaded', () => showToast('<?= $success ?>'));</script>
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- Profile Info -->
            <div class="col-lg-6">
                <div class="dashboard-card">
                    <h5 class="mb-3">Personal Information</h5>
                    
                    <?php if ($error && ($_POST['action'] ?? '') === 'update_profile'): ?>
                        <div class="alert alert-danger" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;border-radius:8px;font-size:0.85rem;">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="admin-form">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="update_profile">
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
                            <small style="color:var(--text-secondary);">Email cannot be changed</small>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>" placeholder="e.g. +252612345678">
                        </div>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Change Password -->
            <div class="col-lg-6">
                <div class="dashboard-card">
                    <h5 class="mb-3">Change Password</h5>
                    
                    <?php if ($error && ($_POST['action'] ?? '') === 'change_password'): ?>
                        <div class="alert alert-danger" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;border-radius:8px;font-size:0.85rem;">
                            <?= $error ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="admin-form">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="change_password">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-key me-2"></i>Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
