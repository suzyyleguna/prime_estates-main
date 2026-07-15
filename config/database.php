<?php
// config/database.php
// Bootstraps the OOP class layer and provides legacy-compatible helpers.

require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/Encryption.php';
require_once __DIR__ . '/../classes/BaseModel.php';
require_once __DIR__ . '/../classes/Property.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Inquiry.php';
require_once __DIR__ . '/../classes/ActivityLog.php';

// Provide a legacy $pdo variable for any views that still use it directly
$pdo = Database::getInstance()->getConnection();

// Base URL helper
$base_url = '/prime_estates-main/prime_estates-main/public';

function url(string $path = ''): string
{
    global $base_url;
    return rtrim($base_url, '/') . '/' . ltrim($path, '/');
}

// Global Settings Cache
$settings = [];
try {
    $stmt = $pdo->query("SELECT * FROM settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (\Exception $e) {
    // Settings table may not exist yet — fail silently
}

function get_setting(string $key, string $default = ''): string
{
    global $settings;
    return $settings[$key] ?? $default;
}
