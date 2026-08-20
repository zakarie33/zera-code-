<?php
$pageTitle = 'Register';
require_once __DIR__ . '/config/config.php';

if (isLoggedIn()) {
    redirect('/user/dashboard.php');
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        
        if (empty($name) || empty($email) || empty($password)) {
            $error = 'Please fill in all fields.';
        } else if (!validateEmail($email)) {
            $error = 'Please enter a valid email address.';
        } else if (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else if ($password !== $confirm) {
            $error = 'Passwords do not match.';
        } else {
            $db = getDB();
            $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = 'An account with this email already exists.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$name, $email, $hashedPassword]);
                
                $userId = $db->lastInsertId();
                session_regenerate_id(true);
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'user';
                
                redirect('/user/dashboard.php');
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
        <h2>Create Account</h2>
        <p class="subtitle">Join Zeracode to access premium projects</p>
        
        <?php if ($error): ?>
            <div class="alert alert-danger" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;border-radius:8px;font-size:0.85rem;">
                <i class="fas fa-exclamation-circle me-2"></i><?= $error ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label-custom">Full Name</label>
                <input type="text" name="name" class="form-control form-control-dark" placeholder="Your full name" value="<?= sanitize($_POST['name'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">Email Address</label>
                <input type="email" name="email" class="form-control form-control-dark" placeholder="you@example.com" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">Password</label>
                <input type="password" name="password" class="form-control form-control-dark" placeholder="Min 6 characters" required>
            </div>
            <div class="mb-3">
                <label class="form-label-custom">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control form-control-dark" placeholder="Repeat your password" required>
            </div>
            <button type="submit" class="btn btn-primary-custom w-100 mb-3">Create Account</button>
        </form>
        <p class="text-center" style="font-size:0.85rem;color:var(--text-secondary);">
            Already have an account? <a href="<?= BASE_URL ?>/login.php" style="color:var(--accent);">Sign in</a>
        </p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
