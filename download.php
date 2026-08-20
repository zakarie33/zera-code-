<?php
require_once __DIR__ . '/config/config.php';
requireLogin();

$db = getDB();
$orderId = intval($_GET['order'] ?? 0);

if (!$orderId) {
    redirect('/user/downloads.php');
}

// Verify download access
$stmt = $db->prepare("
    SELECT d.*, o.order_number, o.status as order_status, p.title, p.file_path 
    FROM downloads d 
    JOIN orders o ON d.order_id = o.id 
    JOIN projects p ON d.project_id = p.id 
    WHERE d.order_id = ? AND d.user_id = ? AND o.status = 'approved'
");
$stmt->execute([$orderId, $_SESSION['user_id']]);
$download = $stmt->fetch();

if (!$download) {
    $_SESSION['error'] = 'Download access denied or order not approved.';
    redirect('/user/downloads.php');
}

// Check download limit
if ($download['max_downloads'] > 0 && $download['download_count'] >= $download['max_downloads']) {
    $_SESSION['error'] = 'Download limit reached. Please contact support.';
    redirect('/user/downloads.php');
}

// Verify file exists
$filePath = STORAGE_PATH . '/' . $download['file_path'];
if (!file_exists($filePath)) {
    $_SESSION['error'] = 'File not found. Please contact support.';
    redirect('/user/downloads.php');
}

// Increment download count
$db->prepare("UPDATE downloads SET download_count = download_count + 1, last_downloaded_at = NOW() WHERE id = ?")->execute([$download['id']]);
$db->prepare("UPDATE projects SET download_count = download_count + 1 WHERE id = ?")->execute([$download['project_id']]);

// Serve file securely
$fileName = slugify($download['title']) . '.zip';
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');
header('X-Content-Type-Options: nosniff');

readfile($filePath);
exit;
