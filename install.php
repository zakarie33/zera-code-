<?php
/**
 * Zeracode - One-time installer
 * Run once: http://localhost/zera/install.php
 * Delete this file after successful installation.
 */

$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'zeracode';

$message = '';
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = $_POST['db_host'] ?? 'localhost';
    $dbUser = $_POST['db_user'] ?? 'root';
    $dbPass = $_POST['db_pass'] ?? '';
    $dbName = $_POST['db_name'] ?? 'zeracode';
    $baseUrl = rtrim($_POST['base_url'] ?? 'http://localhost/zera', '/');
    
    try {
        $pdo = new PDO("mysql:host=$dbHost;charset=utf8mb4", $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        
        $sqlFile = __DIR__ . '/database.sql';
        if (!file_exists($sqlFile)) {
            throw new Exception('database.sql not found.');
        }
        
        $sql = file_get_contents($sqlFile);
        $pdo->exec($sql);
        
        // Update config files
        $dbConfig = file_get_contents(__DIR__ . '/config/database.php');
        $dbConfig = preg_replace("/define\('DB_HOST', '[^']*'\)/", "define('DB_HOST', '$dbHost')", $dbConfig);
        $dbConfig = preg_replace("/define\('DB_NAME', '[^']*'\)/", "define('DB_NAME', '$dbName')", $dbConfig);
        $dbConfig = preg_replace("/define\('DB_USER', '[^']*'\)/", "define('DB_USER', '$dbUser')", $dbConfig);
        $dbConfig = preg_replace("/define\('DB_PASS', '[^']*'\)/", "define('DB_PASS', '" . addslashes($dbPass) . "')", $dbConfig);
        file_put_contents(__DIR__ . '/config/database.php', $dbConfig);
        
        $appConfig = file_get_contents(__DIR__ . '/config/config.php');
        $appConfig = preg_replace("/define\('BASE_URL', '[^']*'\)/", "define('BASE_URL', '$baseUrl')", $appConfig);
        file_put_contents(__DIR__ . '/config/config.php', $appConfig);
        
        // Ensure directories exist
        $dirs = ['uploads/projects', 'uploads/screenshots', 'uploads/payments', 'uploads/avatars', 'uploads/project_videos', 'storage'];
        foreach ($dirs as $dir) {
            $path = __DIR__ . '/' . $dir;
            if (!is_dir($path)) mkdir($path, 0755, true);
        }
        
        $success = true;
        $message = 'Installation completed successfully!';
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install Zeracode</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Inter, sans-serif; background: #0B1120; color: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .card { background: #1F2937; border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 2.5rem; max-width: 480px; width: 100%; }
        h1 { font-size: 1.5rem; margin-bottom: 0.5rem; }
        h1 span { color: #22C55E; }
        p { color: #9CA3AF; font-size: 0.9rem; margin-bottom: 1.5rem; }
        label { display: block; font-size: 0.85rem; color: #9CA3AF; margin-bottom: 0.4rem; }
        input { width: 100%; padding: 0.75rem 1rem; background: #111827; border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; color: #fff; margin-bottom: 1rem; }
        button { width: 100%; padding: 0.75rem; background: #22C55E; color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        button:hover { background: #16A34A; }
        .alert { padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.85rem; }
        .alert-error { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #ef4444; }
        .alert-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.3); color: #22C55E; }
        .credentials { background: #111827; padding: 1rem; border-radius: 8px; margin-top: 1rem; font-size: 0.85rem; }
        .credentials code { color: #22C55E; }
        a { color: #22C55E; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Zera<span>code</span> Installer</h1>
        <p>Set up your marketplace database and configuration.</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
            <div class="credentials">
                <strong>Admin Login:</strong><br>
                Email: <code>admin@zeracode.com</code><br>
                Password: <code>admin123</code><br><br>
                <strong>Important:</strong> Delete <code>install.php</code> after setup.
            </div>
            <p style="margin-top:1rem;"><a href="<?= htmlspecialchars($_POST['base_url'] ?? 'http://localhost/zera') ?>">Go to Website →</a></p>
            <p style="margin-top:0.5rem;"><a href="<?= htmlspecialchars($_POST['base_url'] ?? 'http://localhost/zera') ?>/admin/">Go to Admin Panel →</a></p>
        <?php else: ?>
            <form method="POST">
                <label>Database Host</label>
                <input type="text" name="db_host" value="<?= htmlspecialchars($dbHost) ?>" required>
                
                <label>Database Name</label>
                <input type="text" name="db_name" value="<?= htmlspecialchars($dbName) ?>" required>
                
                <label>Database User</label>
                <input type="text" name="db_user" value="<?= htmlspecialchars($dbUser) ?>" required>
                
                <label>Database Password</label>
                <input type="password" name="db_pass" value="">
                
                <label>Base URL</label>
                <input type="url" name="base_url" value="http://localhost/zera" required>
                
                <button type="submit">Install Zeracode</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
