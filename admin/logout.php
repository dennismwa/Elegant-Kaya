<?php
session_start();

// Log the logout activity before destroying session
if (isset($_SESSION['admin_id'])) {
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/../functions.php';
    
    if ($pdo) {
        try {
            log_activity($_SESSION['admin_id'], 'logout', 'admin', $_SESSION['admin_id'], 'Admin logged out');
        } catch (Exception $e) {
            // Silently fail
        }
    }
}

// Destroy all session data
$_SESSION = [];

// Delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: /admin/login');
exit;
