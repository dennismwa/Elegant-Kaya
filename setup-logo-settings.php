<?php
/**
 * Setup Logo Size Settings
 * Run this file once to add the logo size columns to the settings table
 * Delete this file after running it
 */

require_once 'config.php';

echo "<h2>Setting up Logo Size Columns...</h2>";

if (!$pdo) {
    die("<p style='color:red;'>Database connection failed!</p>");
}

$columns_to_add = [
    'logo_height_mobile' => "ALTER TABLE `settings` ADD COLUMN `logo_height_mobile` INT DEFAULT 50",
    'logo_height_desktop' => "ALTER TABLE `settings` ADD COLUMN `logo_height_desktop` INT DEFAULT 60",
    'logo_width_mobile' => "ALTER TABLE `settings` ADD COLUMN `logo_width_mobile` INT DEFAULT 150",
    'logo_width_desktop' => "ALTER TABLE `settings` ADD COLUMN `logo_width_desktop` INT DEFAULT 200",
    'site_logo' => "ALTER TABLE `settings` ADD COLUMN `site_logo` VARCHAR(255) DEFAULT NULL",
    'favicon' => "ALTER TABLE `settings` ADD COLUMN `favicon` VARCHAR(255) DEFAULT NULL",
];

foreach ($columns_to_add as $column => $sql) {
    try {
        // Check if column exists
        $check = $pdo->query("SHOW COLUMNS FROM `settings` LIKE '$column'");
        if ($check->rowCount() == 0) {
            $pdo->exec($sql);
            echo "<p style='color:green;'>✓ Added column: <strong>$column</strong></p>";
        } else {
            echo "<p style='color:blue;'>• Column already exists: <strong>$column</strong></p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color:orange;'>⚠ Column $column: " . $e->getMessage() . "</p>";
    }
}

// Set default values if they're NULL
try {
    $pdo->exec("UPDATE `settings` SET 
        logo_height_mobile = COALESCE(logo_height_mobile, 50),
        logo_height_desktop = COALESCE(logo_height_desktop, 60),
        logo_width_mobile = COALESCE(logo_width_mobile, 150),
        logo_width_desktop = COALESCE(logo_width_desktop, 200)
        WHERE id = 1");
    echo "<p style='color:green;'>✓ Default values set</p>";
} catch (PDOException $e) {
    echo "<p style='color:orange;'>⚠ Setting defaults: " . $e->getMessage() . "</p>";
}

// Show current values
echo "<h3>Current Logo Settings:</h3>";
try {
    $stmt = $pdo->query("SELECT site_logo, logo_height_mobile, logo_height_desktop, logo_width_mobile, logo_width_desktop FROM settings WHERE id = 1");
    $settings = $stmt->fetch();
    if ($settings) {
        echo "<ul>";
        echo "<li><strong>Site Logo:</strong> " . ($settings['site_logo'] ?: '(not set)') . "</li>";
        echo "<li><strong>Mobile Height:</strong> " . ($settings['logo_height_mobile'] ?? 'NULL') . "px</li>";
        echo "<li><strong>Desktop Height:</strong> " . ($settings['logo_height_desktop'] ?? 'NULL') . "px</li>";
        echo "<li><strong>Mobile Width:</strong> " . ($settings['logo_width_mobile'] ?? 'NULL') . "px</li>";
        echo "<li><strong>Desktop Width:</strong> " . ($settings['logo_width_desktop'] ?? 'NULL') . "px</li>";
        echo "</ul>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red;'>Error reading settings: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Setup complete!</strong></p>";
echo "<p>Now go to <a href='/admin/settings'>/admin/settings</a> to adjust your logo size.</p>";
echo "<p style='color:red;'><strong>Important:</strong> Delete this file (setup-logo-settings.php) after you're done!</p>";
?>

