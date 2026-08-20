<?php
session_start();

define('BASE_URL', 'http://localhost/zera');
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('STORAGE_PATH', ROOT_PATH . '/storage');

require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/config/helpers.php';
require_once ROOT_PATH . '/config/security.php';

date_default_timezone_set('Africa/Mogadishu');

function getSetting($key) {
    static $settings = null;
    if ($settings === null) {
        $db = getDB();
        $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
    return $settings[$key] ?? '';
}
