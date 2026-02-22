<?php
/**
 * Admin Password Reset Script
 * Run this once to reset the admin password, then delete this file for security
 */

require_once 'config.php';

// Set your new password here
$new_password = 'Admin@123';

if ($pdo) {
    try {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE admins SET password = ?, status = 'active' WHERE username = 'admin' OR email = 'admin@elegantkaya.com'");
        $stmt->execute([$hashed_password]);
        
        echo "✅ Admin password has been reset successfully!\n\n";
        echo "Username: admin\n";
        echo "Email: admin@elegantkaya.com\n";
        echo "Password: {$new_password}\n\n";
        echo "⚠️  IMPORTANT: Delete this file (reset-admin-password.php) immediately for security!\n";
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "❌ Database connection failed!\n";
}

