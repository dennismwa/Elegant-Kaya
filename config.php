<?php
/**
 * Elegant Kaya - Database Configuration
 */

// Error reporting (enable for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'elegpzls_kaya');
define('DB_USER', 'elegpzls_kaya');
define('DB_PASS', 'Z01..S)y0!ph8Q3@');
define('DB_CHARSET', 'utf8mb4');

// Site Configuration - canonical URL only (fixes "Google chose different canonical")
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
if ($host === 'elegantkaya.com' || $host === 'www.elegantkaya.com') {
    define('SITE_URL', 'https://elegantkaya.com');
} else {
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    if (strpos($host, 'www.') === 0) {
        $host = substr($host, 4);
    }
    define('SITE_URL', $protocol . '://' . $host);
}
define('ADMIN_URL', SITE_URL . '/admin');
define('UPLOAD_PATH', __DIR__ . '/uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('Africa/Nairobi');

// Initialize site settings with defaults
$site_settings = [
    'site_name' => 'Elegant Kaya',
    'site_tagline' => 'Where Coastal Luxury Meets Fine Wine Culture',
    'primary_color' => '#5C2C35',
    'secondary_color' => '#C9A86A',
    'accent_color' => '#00333E',
    'phone' => '+1 (649) 347-9242',
    'email' => 'info@elegantkaya.com',
    'address' => 'Elegant Kaya, Diani, Kenya',
    'whatsapp_number' => '+16493479242',
    'meta_title' => 'Elegant Kaya - Luxury Villa & Wine Tours in Diani, Kenya',
    'meta_description' => 'Experience coastal luxury at Elegant Kaya. Private villa rentals, curated wine tours, and intimate wine dinners in Diani Beach, Kenya.',
    'meta_keywords' => 'Diani villa, Kenya luxury accommodation, wine tours, wine dinners, Diani Beach',
    'maintenance_mode' => 0
];

// Database Connection
$pdo = null;
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    
    // Load site settings from database if table exists
    try {
        $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
        $db_settings = $stmt->fetch();
        if ($db_settings) {
            $site_settings = array_merge($site_settings, $db_settings);
        }
    } catch (PDOException $e) {
        // Table doesn't exist yet, use defaults
        error_log("Settings table not found, using defaults: " . $e->getMessage());
    }
    
} catch (PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    // Continue with defaults - allows site to show even without database
}

// Helper function to get setting
function get_setting($key, $default = '') {
    global $site_settings;
    return isset($site_settings[$key]) && $site_settings[$key] !== '' ? $site_settings[$key] : $default;
}

// Check maintenance mode
if (get_setting('maintenance_mode') == 1 && !isset($_SESSION['admin_id'])) {
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    if (strpos($request_uri, '/admin') === false) {
        include __DIR__ . '/maintenance.php';
        exit;
    }
}
