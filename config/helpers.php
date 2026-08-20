<?php
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function currentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect('/login.php');
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('/login.php');
    }
}

function generateOrderNumber() {
    return 'ZC-' . strtoupper(substr(uniqid(), -8)) . rand(10, 99);
}

function formatPrice($price) {
    $symbol = getSetting('currency_symbol') ?: '$';
    return $symbol . number_format($price, 2);
}

function timeAgo($datetime) {
    $now = new DateTime();
    $past = new DateTime($datetime);
    $diff = $now->diff($past);
    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
    return 'Just now';
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text);
}

function truncate($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

function getProjectLiveDemoUrl($project) {
    if (!empty($project['live_demo_url'])) {
        return $project['live_demo_url'];
    }
    if (!empty($project['demo_url'])) {
        return $project['demo_url'];
    }
    return null;
}

function youtubeEmbedUrl($url) {
    if (empty($url)) {
        return null;
    }
    $url = trim($url);
    if (preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/', $url, $m)) {
        return 'https://www.youtube.com/embed/' . $m[1];
    }
    if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
        return 'https://www.youtube.com/embed/' . $m[1];
    }
    return null;
}

function projectHasDemos($project) {
    return getProjectLiveDemoUrl($project)
        || youtubeEmbedUrl($project['youtube_demo_url'] ?? '')
        || !empty($project['demo_video_file']);
}

function safeExternalUrl($url) {
    $url = trim($url ?? '');
    if ($url === '') {
        return null;
    }
    if (!preg_match('#^https?://#i', $url)) {
        $url = 'https://' . $url;
    }
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }
    $scheme = parse_url($url, PHP_URL_SCHEME);
    if (!in_array(strtolower($scheme), ['http', 'https'], true)) {
        return null;
    }
    return $url;
}

function uploadDemoVideo($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $allowedExt = ['mp4', 'webm', 'mov'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowedExt, true)) {
        return false;
    }

    $allowedMime = [
        'video/mp4',
        'video/webm',
        'video/quicktime',
        'video/x-msvideo',
    ];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : $file['type'];
    if ($finfo) {
        finfo_close($finfo);
    }
    if ($mime && !in_array($mime, $allowedMime, true)) {
        return false;
    }

    $maxSize = 100 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        return false;
    }

    $filename = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
    $targetDir = UPLOAD_PATH . '/project_videos';

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $targetPath = $targetDir . '/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return 'project_videos/' . $filename;
    }
    return false;
}

function getWhatsAppLink($message = '') {
    $number = getSetting('whatsapp_number');
    if (empty($number) || strpos($number, 'X') !== false) {
        $number = '+252672024315';
    }
    $msg = urlencode($message ?: 'Hello, I need support from Zeracode');
    return "https://wa.me/{$number}?text={$msg}";
}

function uploadFile($file, $directory, $allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif']) {
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    
    if (!in_array($file['type'], $allowedTypes)) return false;
    
    $maxSize = 10 * 1024 * 1024;
    if ($file['size'] > $maxSize) return false;
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $targetDir = UPLOAD_PATH . '/' . $directory;
    
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    $targetPath = $targetDir . '/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $directory . '/' . $filename;
    }
    return false;
}

function uploadZip($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) return false;
    
    $allowedTypes = ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if ($ext !== 'zip') return false;
    
    $maxSize = 500 * 1024 * 1024;
    if ($file['size'] > $maxSize) return false;
    
    $filename = uniqid() . '_' . time() . '.zip';
    $targetDir = STORAGE_PATH;
    
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    $targetPath = $targetDir . '/' . $filename;
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $filename;
    }
    return false;
}

function getNotificationCount($userId) {
    $db = getDB();
    $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$userId]);
    return $stmt->fetchColumn();
}

function addNotification($userId, $title, $message, $type = 'system', $link = null) {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO notifications (user_id, title, message, type, link) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $title, $message, $type, $link]);
}

function paginate($total, $perPage = 12, $currentPage = 1) {
    $totalPages = ceil($total / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => $offset
    ];
}
