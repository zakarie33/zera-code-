<?php
$pageTitle = 'Login';
require_once __DIR__ . '/config/config.php';

if (isLoggedIn()) {
    redirect('/user/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else if (!rateLimit('login_' . ($_POST['email'] ?? ''), 5, 15)) {
        $error = 'Too many attempts. Please wait 15 minutes.';
    } else {
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $error = 'Please fill in all fields.';
        } else {
            $db = getDB();
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                if ($user['status'] === 'blocked') {
                    $error = 'Your account has been suspended.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    if ($user['role'] === 'admin') {
                        redirect('/admin/');
                    } else {
                        $redirectTo = $_SESSION['redirect_after_login'] ?? '/user/dashboard.php';
                        unset($_SESSION['redirect_after_login']);
                        redirect($redirectTo);
                    }
                }
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}

$bodyClass = 'auth-layout';
include __DIR__ . '/includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <div class="text-center mb-4">
            <h3 class="brand-name">Zera<span>code</span></h3>
        </div>
        <h2>Welcome back</h2>
        <p class="subtitle">Sign in to your account to continue</p>
        
        <?php if ($error): ?>
            <div class="alert alert-danger" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;border-radius:8px;font-size:0.85rem;">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label-custom">Email Address</label>
                <input type="email" name="email" class="form-control form-control-dark" placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">Password</label>
                <input type="password" name="password" class="form-control form-control-dark" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 mb-3">Sign In</button>
        </form>
        <p class="text-center" style="font-size:0.85rem;color:var(--text-secondary);">
            Don't have an account? <a href="<?= BASE_URL ?>/register.php" style="color:var(--accent);">Create one</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
