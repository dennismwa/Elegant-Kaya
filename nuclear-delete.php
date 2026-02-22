<?php


session_start();

// Password protection
$correct_password = '77082q3q';
$is_authenticated = isset($_SESSION['nuclear_auth']) && $_SESSION['nuclear_auth'] === true;

// Handle login
if (isset($_POST['password'])) {
    if ($_POST['password'] === $correct_password) {
        $_SESSION['nuclear_auth'] = true;
        $is_authenticated = true;
    } else {
        $error = 'Incorrect password!';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: nuclear-delete.php');
    exit;
}

// Handle file deletion
$files_deleted = false;
$files_error = '';
if ($is_authenticated && isset($_POST['delete_files']) && isset($_POST['confirm_files'])) {
    if ($_POST['confirm_files'] === 'DELETE ALL FILES') {
        try {
            $deleted_count = 0;
            $errors = [];
            
            // Get all files and directories
            $root = dirname(__FILE__);
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS),
                RecursiveIteratorIterator::CHILD_FIRST
            );
            
            foreach ($iterator as $path) {
                $file_path = $path->getPathname();
                $file_name = basename($file_path);
                
                // Skip this script and essential system files
                if (strpos($file_path, 'nuclear-delete.php') !== false) {
                    continue;
                }
                
                // Skip .htaccess to prevent breaking the site immediately
                if ($file_name === '.htaccess') {
                    continue;
                }
                
                try {
                    if ($path->isDir()) {
                        @rmdir($file_path);
                    } else {
                        @unlink($file_path);
                    }
                    $deleted_count++;
                } catch (Exception $e) {
                    $errors[] = $file_path . ': ' . $e->getMessage();
                }
            }
            
            // Also delete files in root that weren't caught by iterator
            $root_files = glob($root . '/*');
            foreach ($root_files as $file) {
                if (is_file($file) && basename($file) !== 'nuclear-delete.php' && basename($file) !== '.htaccess') {
                    @unlink($file);
                    $deleted_count++;
                }
            }
            
            $files_deleted = true;
            $files_message = "Successfully deleted $deleted_count files/directories.";
            if (!empty($errors)) {
                $files_message .= " Errors: " . count($errors);
            }
        } catch (Exception $e) {
            $files_error = 'Error deleting files: ' . $e->getMessage();
        }
    } else {
        $files_error = 'Confirmation text did not match. Files were NOT deleted.';
    }
}

// Handle database deletion
$db_deleted = false;
$db_error = '';
if ($is_authenticated && isset($_POST['delete_database']) && isset($_POST['confirm_database'])) {
    if ($_POST['confirm_database'] === 'DELETE DATABASE') {
        try {
            require_once 'config.php';
            
            if ($pdo) {
                // Get all tables
                $stmt = $pdo->query("SHOW TABLES");
                $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Disable foreign key checks
                $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");
                
                $dropped_count = 0;
                foreach ($tables as $table) {
                    try {
                        $pdo->exec("DROP TABLE IF EXISTS `$table`");
                        $dropped_count++;
                    } catch (Exception $e) {
                        $db_error .= "Error dropping table $table: " . $e->getMessage() . "<br>";
                    }
                }
                
                // Re-enable foreign key checks
                $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
                
                $db_deleted = true;
                $db_message = "Successfully dropped $dropped_count database tables.";
            } else {
                $db_error = 'Database connection failed.';
            }
        } catch (Exception $e) {
            $db_error = 'Error deleting database: ' . $e->getMessage();
        }
    } else {
        $db_error = 'Confirmation text did not match. Database was NOT deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚠️ Nuclear Delete - Elegant Kaya</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #fff;
        }
        .container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 0, 0, 0.3);
            border-radius: 20px;
            padding: 40px;
            max-width: 800px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(255, 0, 0, 0.3);
        }
        .warning-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .warning-header h1 {
            font-size: 3rem;
            color: #ff4444;
            margin-bottom: 10px;
            text-shadow: 0 0 20px rgba(255, 68, 68, 0.5);
        }
        .warning-header .subtitle {
            font-size: 1.2rem;
            color: #ff8888;
            margin-bottom: 20px;
        }
        .danger-box {
            background: rgba(255, 0, 0, 0.1);
            border: 2px solid #ff4444;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        .danger-box h2 {
            color: #ff4444;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        .danger-box ul {
            list-style: none;
            padding-left: 0;
        }
        .danger-box li {
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 68, 68, 0.2);
        }
        .danger-box li:before {
            content: "⚠️ ";
            margin-right: 10px;
        }
        .login-form {
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #fff;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            font-size: 1rem;
        }
        .form-group input:focus {
            outline: none;
            border-color: #ff4444;
            background: rgba(255, 255, 255, 0.15);
        }
        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-login {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
        }
        .btn-danger {
            background: linear-gradient(135deg, #ff4444, #cc0000);
            color: white;
            margin-bottom: 15px;
        }
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 68, 68, 0.4);
        }
        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 2px solid rgba(255, 255, 255, 0.3);
            margin-top: 20px;
        }
        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .delete-section {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 2px solid rgba(255, 68, 68, 0.3);
        }
        .delete-section h2 {
            color: #ff4444;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }
        .confirm-input {
            background: rgba(0, 0, 0, 0.3);
            border: 2px solid #ff4444;
            color: #ff4444;
            font-weight: 700;
            text-align: center;
            font-size: 1.1rem;
        }
        .confirm-input::placeholder {
            color: rgba(255, 68, 68, 0.5);
        }
        .success-message {
            background: rgba(76, 175, 80, 0.2);
            border: 2px solid #4CAF50;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            color: #4CAF50;
            font-weight: 600;
        }
        .error-message {
            background: rgba(255, 68, 68, 0.2);
            border: 2px solid #ff4444;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            color: #ff4444;
            font-weight: 600;
        }
        .info-text {
            color: #aaa;
            font-size: 0.9rem;
            margin-top: 10px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="warning-header">
            <h1>⚠️ NUCLEAR DELETE</h1>
            <div class="subtitle">DESTRUCTIVE OPERATIONS</div>
        </div>
        
        <div class="danger-box">
            <h2>⚠️ EXTREME WARNING</h2>
            <ul>
                <li>This page can PERMANENTLY DELETE ALL FILES on this website</li>
                <li>This page can PERMANENTLY DELETE ALL DATABASE TABLES</li>
                <li>These operations are IRREVERSIBLE</li>
                <li>There is NO UNDO button</li>
                <li>Use only if you want to completely wipe the site</li>
            </ul>
        </div>
        
        <?php if (!$is_authenticated): ?>
            <!-- Login Form -->
            <div class="login-form">
                <form method="POST">
                    <div class="form-group">
                        <label for="password">Enter Password to Access:</label>
                        <input type="password" id="password" name="password" required autofocus placeholder="Enter password">
                    </div>
                    <?php if (isset($error)): ?>
                        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-login">🔐 Authenticate</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Authenticated - Show Delete Options -->
            <div style="text-align: center; margin-bottom: 20px;">
                <span style="color: #4CAF50; font-weight: 700;">✓ AUTHENTICATED</span>
                <a href="?logout=1" class="btn btn-logout" style="display: inline-block; width: auto; padding: 10px 20px; margin-left: 20px;">Logout</a>
            </div>
            
            <?php if ($files_deleted): ?>
                <div class="success-message">
                    ✅ <?php echo htmlspecialchars($files_message ?? 'Files deleted successfully!'); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($files_error): ?>
                <div class="error-message">
                    ❌ <?php echo htmlspecialchars($files_error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($db_deleted): ?>
                <div class="success-message">
                    ✅ <?php echo htmlspecialchars($db_message ?? 'Database deleted successfully!'); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($db_error): ?>
                <div class="error-message">
                    ❌ <?php echo htmlspecialchars($db_error); ?>
                </div>
            <?php endif; ?>
            
            <!-- Delete Files Section -->
            <div class="delete-section">
                <h2>🗑️ DELETE ALL FILES</h2>
                <p style="color: #ff8888; margin-bottom: 20px;">
                    This will delete ALL files in the website directory (except this script and .htaccess).
                </p>
                <form method="POST" onsubmit="return confirm('Are you ABSOLUTELY SURE you want to delete ALL FILES? This cannot be undone!');">
                    <div class="form-group">
                        <label for="confirm_files">Type "DELETE ALL FILES" to confirm:</label>
                        <input type="text" id="confirm_files" name="confirm_files" class="confirm-input" 
                               placeholder="DELETE ALL FILES" required>
                        <div class="info-text">You must type exactly: DELETE ALL FILES</div>
                    </div>
                    <button type="submit" name="delete_files" class="btn btn-danger">
                        🗑️ DELETE ALL FILES
                    </button>
                </form>
            </div>
            
            <!-- Delete Database Section -->
            <div class="delete-section">
                <h2>🗑️ DELETE DATABASE</h2>
                <p style="color: #ff8888; margin-bottom: 20px;">
                    This will DROP ALL TABLES in the database. All data will be permanently lost.
                </p>
                <form method="POST" onsubmit="return confirm('Are you ABSOLUTELY SURE you want to delete ALL DATABASE TABLES? This cannot be undone!');">
                    <div class="form-group">
                        <label for="confirm_database">Type "DELETE DATABASE" to confirm:</label>
                        <input type="text" id="confirm_database" name="confirm_database" class="confirm-input" 
                               placeholder="DELETE DATABASE" required>
                        <div class="info-text">You must type exactly: DELETE DATABASE</div>
                    </div>
                    <button type="submit" name="delete_database" class="btn btn-danger">
                        🗑️ DELETE DATABASE
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

