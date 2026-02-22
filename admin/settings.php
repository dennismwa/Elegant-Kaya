<?php
$page_title = 'Website Settings';
require_once 'includes/header.php';

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    try {
        $update_data = [];
        
        // Handle logo upload
        $logo_path = null;
        if (!empty($_FILES['site_logo']['name']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/logos/';
            
            // Create directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_ext = strtolower(pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
            
            if (in_array($file_ext, $allowed_ext)) {
                $new_filename = 'logo_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $upload_path)) {
                    $logo_path = 'uploads/logos/' . $new_filename;
                    $update_data['site_logo'] = $logo_path;
                }
            }
        }
        
        // Handle favicon upload
        if (!empty($_FILES['favicon']['name']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/logos/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_ext = strtolower(pathinfo($_FILES['favicon']['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'ico', 'svg', 'webp'];
            
            if (in_array($file_ext, $allowed_ext)) {
                $new_filename = 'favicon_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['favicon']['tmp_name'], $upload_path)) {
                    $update_data['favicon'] = 'uploads/logos/' . $new_filename;
                }
            }
        }
        
        // Handle sticky logo upload
        if (!empty($_FILES['sticky_logo']['name']) && $_FILES['sticky_logo']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/logos/';
            
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_ext = strtolower(pathinfo($_FILES['sticky_logo']['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
            
            if (in_array($file_ext, $allowed_ext)) {
                $new_filename = 'sticky_logo_' . time() . '.' . $file_ext;
                $upload_path = $upload_dir . $new_filename;
                
                if (move_uploaded_file($_FILES['sticky_logo']['tmp_name'], $upload_path)) {
                    $update_data['sticky_logo'] = 'uploads/logos/' . $new_filename;
                }
            }
        }
        
        // Collect other settings
        $text_settings = [
            'site_name', 'site_tagline', 'primary_color', 'secondary_color', 'accent_color',
            'phone', 'email', 'address', 'whatsapp_number',
            'facebook_url', 'instagram_url', 'tiktok_url', 'youtube_url',
            'currency', 'timezone', 'booking_email', 'footer_text',
            'logo_height_mobile', 'logo_height_desktop', 'logo_width_mobile', 'logo_width_desktop'
        ];
        
        foreach ($text_settings as $key) {
            if (isset($_POST[$key])) {
                $update_data[$key] = clean_input($_POST[$key]);
            }
        }
        
        // Build and execute UPDATE query using INSERT ... ON DUPLICATE KEY UPDATE for reliability
        if (!empty($update_data)) {
            // First, ensure the row exists
            $check = $pdo->query("SELECT id FROM settings WHERE id = 1")->fetch();
            if (!$check) {
                // Insert a new row with id = 1
                $pdo->exec("INSERT INTO settings (id) VALUES (1)");
            }
            
            // Ensure required columns exist (for logo-related columns)
            $logo_columns = ['site_logo', 'sticky_logo', 'favicon', 'logo_height_mobile', 'logo_height_desktop', 'logo_width_mobile', 'logo_width_desktop'];
            foreach ($logo_columns as $col) {
                if (isset($update_data[$col])) {
                    try {
                        $col_check = $pdo->query("SHOW COLUMNS FROM `settings` LIKE '$col'")->fetch();
                        if (!$col_check) {
                            if (in_array($col, ['site_logo', 'sticky_logo', 'favicon'])) {
                                $pdo->exec("ALTER TABLE `settings` ADD COLUMN `$col` VARCHAR(255) DEFAULT NULL");
                            } elseif (strpos($col, 'height') !== false || strpos($col, 'width') !== false) {
                                $default = strpos($col, 'mobile') !== false ? (strpos($col, 'height') !== false ? 50 : 150) : (strpos($col, 'height') !== false ? 60 : 200);
                                $pdo->exec("ALTER TABLE `settings` ADD COLUMN `$col` INT DEFAULT $default");
                            }
                        }
                    } catch (PDOException $e) {
                        // Column might already exist, ignore error
                        error_log("Column check for $col: " . $e->getMessage());
                    }
                }
            }
            
            // Build UPDATE query
            $set_parts = [];
            $values = [];
            
            foreach ($update_data as $key => $value) {
                $set_parts[] = "`$key` = ?";
                $values[] = $value;
            }
            
            // Execute UPDATE query
            $sql = "UPDATE settings SET " . implode(', ', $set_parts) . " WHERE id = 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($values);
            
            // Log the update for debugging
            error_log("Settings update attempted: " . json_encode($update_data));
            
            // Verify the update worked by reloading from database
            $verify_stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
            $verified_settings = $verify_stmt->fetch();
            
            if ($verified_settings) {
                // Update global settings with verified data
                global $site_settings;
                foreach ($update_data as $key => $value) {
                    if (isset($verified_settings[$key])) {
                        $site_settings[$key] = $verified_settings[$key];
                        // Log if values don't match
                        if ($verified_settings[$key] != $value) {
                            error_log("Warning: Setting '$key' mismatch. Expected: '$value', Got: '{$verified_settings[$key]}'");
                        }
                    } else {
                        error_log("Warning: Setting '$key' not found in verified settings after update");
                    }
                }
            } else {
                error_log("Error: Could not verify settings update - row not found after update");
                throw new Exception("Settings update failed - could not verify changes");
            }
        }
        
        log_activity($_SESSION['admin_id'], 'update', 'settings', 1, 'Updated website settings');
        $success = 'Settings updated successfully!';
        
    } catch (Exception $e) {
        error_log("Settings update error: " . $e->getMessage());
        $error = 'An error occurred while saving settings: ' . $e->getMessage();
    }
}

// Get current settings
$current_settings = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
        $current_settings = $stmt->fetch() ?: [];
    } catch (Exception $e) {
        // Use defaults
    }
}

// Helper to get current value
function current_val($key, $default = '') {
    global $current_settings;
    return isset($current_settings[$key]) && $current_settings[$key] !== '' ? $current_settings[$key] : $default;
}
?>

<?php if ($success): ?>
<div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-xl mb-6 flex items-center justify-between animate-fade-in">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
            <i class="fas fa-check text-emerald-600"></i>
        </div>
        <span class="font-medium"><?php echo $success; ?></span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">
        <i class="fas fa-times"></i>
    </button>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
            <i class="fas fa-exclamation-circle text-red-600"></i>
        </div>
        <span class="font-medium"><?php echo $error; ?></span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
        <i class="fas fa-times"></i>
    </button>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="space-y-8">
    
    <!-- Logo & Branding -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-accent px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                <i class="fas fa-image"></i>
                Logo & Branding
            </h3>
        </div>
        <div class="p-6">
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Site Logo -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-3">Site Logo</label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-secondary transition-colors bg-gray-50">
                        <?php $current_logo = current_val('site_logo'); ?>
                        <?php if ($current_logo && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $current_logo)): ?>
                            <img src="/<?php echo e($current_logo); ?>" alt="Current Logo" class="max-h-20 mx-auto mb-4 object-contain">
                            <p class="text-xs text-gray-500 mb-4">Current logo</p>
                        <?php else: ?>
                            <div class="w-20 h-20 bg-gray-200 rounded-xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-image text-gray-400 text-3xl"></i>
                            </div>
                            <p class="text-sm text-gray-500 mb-4">No logo uploaded</p>
                        <?php endif; ?>
                        <input type="file" name="site_logo" id="site_logo" accept="image/*" class="hidden" onchange="previewLogo(this, 'logo-preview')">
                        <label for="site_logo" class="cursor-pointer inline-block bg-secondary hover:bg-primary text-white px-6 py-2.5 rounded-lg font-medium transition-all">
                            <i class="fas fa-upload mr-2"></i>Upload Logo
                        </label>
                        <p class="text-xs text-gray-500 mt-3">PNG with transparent background recommended. Max 2MB.</p>
                        <img id="logo-preview" src="" alt="" class="max-h-16 mx-auto mt-4 hidden">
                    </div>
                    
                    <!-- Logo Size Settings -->
                    <div class="mt-4 p-4 bg-white border border-gray-200 rounded-xl">
                        <label class="block text-gray-700 font-semibold mb-3">
                            <i class="fas fa-expand-alt text-secondary mr-2"></i>Logo Size (Header)
                        </label>
                        
                        <!-- Mobile Size -->
                        <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                            <p class="text-sm font-semibold text-blue-800 mb-2"><i class="fas fa-mobile-alt mr-1"></i> Mobile Size</p>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Height (px)</label>
                                    <input type="number" name="logo_height_mobile" id="logo_height_mobile" 
                                           value="<?php echo e(current_val('logo_height_mobile', '50')); ?>" 
                                           min="20" max="120" step="1"
                                           class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-center text-lg font-semibold">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Max Width (px)</label>
                                    <input type="number" name="logo_width_mobile" id="logo_width_mobile" 
                                           value="<?php echo e(current_val('logo_width_mobile', '150')); ?>" 
                                           min="50" max="300" step="5"
                                           class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-center text-lg font-semibold">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Desktop Size -->
                        <div class="mb-4 p-3 bg-green-50 rounded-lg">
                            <p class="text-sm font-semibold text-green-800 mb-2"><i class="fas fa-desktop mr-1"></i> Desktop Size</p>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Height (px)</label>
                                    <input type="number" name="logo_height_desktop" id="logo_height_desktop" 
                                           value="<?php echo e(current_val('logo_height_desktop', '60')); ?>" 
                                           min="30" max="150" step="1"
                                           class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-center text-lg font-semibold">
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-600 mb-1">Max Width (px)</label>
                                    <input type="number" name="logo_width_desktop" id="logo_width_desktop" 
                                           value="<?php echo e(current_val('logo_width_desktop', '200')); ?>" 
                                           min="80" max="400" step="5"
                                           class="w-full px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition text-center text-lg font-semibold">
                                </div>
                            </div>
                        </div>
                        
                        <p class="text-xs text-gray-500 mb-4">
                            <i class="fas fa-info-circle mr-1"></i>
                            Adjust height and max width. Logo will scale proportionally within these bounds.
                        </p>
                        
                        <!-- Live Preview -->
                        <?php if ($current_logo && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $current_logo)): ?>
                        <div class="p-4 bg-gray-100 rounded-lg">
                            <p class="text-xs font-semibold text-gray-600 mb-4 text-center">Live Preview (drag sliders to see changes)</p>
                            <div class="flex items-center justify-center gap-8">
                                <div class="text-center bg-white p-4 rounded-lg shadow-sm">
                                    <div class="bg-primary/10 p-3 rounded mb-2 flex items-center justify-center" style="min-height: 80px;">
                                        <img src="/<?php echo e($current_logo); ?>" alt="Mobile Preview" id="preview-logo-mobile" 
                                             style="height: <?php echo e(current_val('logo_height_mobile', '50')); ?>px; max-width: <?php echo e(current_val('logo_width_mobile', '150')); ?>px;" 
                                             class="object-contain">
                                    </div>
                                    <span class="text-xs text-gray-500 font-medium">📱 Mobile</span>
                                </div>
                                <div class="text-center bg-white p-4 rounded-lg shadow-sm">
                                    <div class="bg-primary/10 p-3 rounded mb-2 flex items-center justify-center" style="min-height: 100px;">
                                        <img src="/<?php echo e($current_logo); ?>" alt="Desktop Preview" id="preview-logo-desktop" 
                                             style="height: <?php echo e(current_val('logo_height_desktop', '60')); ?>px; max-width: <?php echo e(current_val('logo_width_desktop', '200')); ?>px;" 
                                             class="object-contain">
                                    </div>
                                    <span class="text-xs text-gray-500 font-medium">🖥️ Desktop</span>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="p-4 bg-yellow-50 rounded-lg text-center">
                            <i class="fas fa-image text-yellow-500 text-2xl mb-2"></i>
                            <p class="text-sm text-yellow-700">Upload a logo to see the size preview</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Favicon -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-3">Favicon</label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-secondary transition-colors bg-gray-50">
                        <?php $current_favicon = current_val('favicon'); ?>
                        <?php if ($current_favicon && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $current_favicon)): ?>
                            <img src="/<?php echo e($current_favicon); ?>" alt="Current Favicon" class="w-16 h-16 mx-auto mb-4 object-contain">
                            <p class="text-xs text-gray-500 mb-4">Current favicon</p>
                        <?php else: ?>
                            <div class="w-16 h-16 bg-gray-200 rounded-xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-globe text-gray-400 text-2xl"></i>
                            </div>
                            <p class="text-sm text-gray-500 mb-4">No favicon uploaded</p>
                        <?php endif; ?>
                        <input type="file" name="favicon" id="favicon" accept="image/*,.ico" class="hidden" onchange="previewLogo(this, 'favicon-preview')">
                        <label for="favicon" class="cursor-pointer inline-block bg-secondary hover:bg-primary text-white px-6 py-2.5 rounded-lg font-medium transition-all">
                            <i class="fas fa-upload mr-2"></i>Upload Favicon
                        </label>
                        <p class="text-xs text-gray-500 mt-3">32x32px or 64x64px PNG/ICO recommended</p>
                        <img id="favicon-preview" src="" alt="" class="w-12 h-12 mx-auto mt-4 hidden">
                    </div>
                </div>
                
                <!-- Sticky Logo -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-3">
                        <i class="fas fa-paperclip text-secondary mr-2"></i>Sticky Logo
                    </label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-secondary transition-colors bg-gray-50">
                        <?php $current_sticky_logo = current_val('sticky_logo'); ?>
                        <?php if ($current_sticky_logo && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $current_sticky_logo)): ?>
                            <img src="/<?php echo e($current_sticky_logo); ?>" alt="Current Sticky Logo" class="max-h-20 mx-auto mb-4 object-contain">
                            <p class="text-xs text-gray-500 mb-4">Current sticky logo</p>
                        <?php else: ?>
                            <div class="w-20 h-20 bg-gray-200 rounded-xl flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-image text-gray-400 text-3xl"></i>
                            </div>
                            <p class="text-sm text-gray-500 mb-4">No sticky logo uploaded</p>
                            <p class="text-xs text-gray-400 mb-4">Will use main logo if not set</p>
                        <?php endif; ?>
                        <input type="file" name="sticky_logo" id="sticky_logo" accept="image/*" class="hidden" onchange="previewLogo(this, 'sticky-logo-preview')">
                        <label for="sticky_logo" class="cursor-pointer inline-block bg-secondary hover:bg-primary text-white px-6 py-2.5 rounded-lg font-medium transition-all">
                            <i class="fas fa-upload mr-2"></i>Upload Sticky Logo
                        </label>
                        <p class="text-xs text-gray-500 mt-3">PNG with transparent background recommended. Same size as main logo.</p>
                        <img id="sticky-logo-preview" src="" alt="" class="max-h-16 mx-auto mt-4 hidden">
                    </div>
                    <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                        <p class="text-xs text-gray-600">
                            <i class="fas fa-info-circle text-blue-600 mr-1"></i>
                            This logo appears when the header is scrolled (sticky state). If not set, the main logo will be used.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- General Settings -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-accent px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                <i class="fas fa-cog"></i>
                General Settings
            </h3>
        </div>
        <div class="p-6 space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Site Name</label>
                    <input type="text" name="site_name" value="<?php echo e(current_val('site_name', 'Elegant Kaya')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Site Tagline</label>
                    <input type="text" name="site_tagline" value="<?php echo e(current_val('site_tagline', 'Luxury Villa & Wine Experiences')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Default Currency</label>
                    <select name="currency" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition bg-white">
                        <option value="USD" <?php echo current_val('currency', 'USD') === 'USD' ? 'selected' : ''; ?>>USD - US Dollar ($)</option>
                        <option value="KES" <?php echo current_val('currency') === 'KES' ? 'selected' : ''; ?>>KES - Kenyan Shilling (KSh)</option>
                        <option value="EUR" <?php echo current_val('currency') === 'EUR' ? 'selected' : ''; ?>>EUR - Euro (€)</option>
                        <option value="GBP" <?php echo current_val('currency') === 'GBP' ? 'selected' : ''; ?>>GBP - British Pound (£)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Timezone</label>
                    <select name="timezone" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition bg-white">
                        <option value="Africa/Nairobi" <?php echo current_val('timezone', 'Africa/Nairobi') === 'Africa/Nairobi' ? 'selected' : ''; ?>>Africa/Nairobi (EAT)</option>
                        <option value="UTC" <?php echo current_val('timezone') === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                        <option value="America/New_York" <?php echo current_val('timezone') === 'America/New_York' ? 'selected' : ''; ?>>America/New_York (EST)</option>
                        <option value="Europe/London" <?php echo current_val('timezone') === 'Europe/London' ? 'selected' : ''; ?>>Europe/London (GMT)</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Footer Text</label>
                <textarea name="footer_text" rows="2" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"><?php echo e(current_val('footer_text', 'Experience coastal luxury at its finest.')); ?></textarea>
            </div>
        </div>
    </div>
    
    <!-- Brand Colors -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-accent px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                <i class="fas fa-palette"></i>
                Brand Colors
            </h3>
        </div>
        <div class="p-6">
            <div class="grid md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Primary Color</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="primary_color" id="primary_color" value="<?php echo e(current_val('primary_color', '#1a1a2e')); ?>" 
                               class="w-16 h-12 border-0 rounded-lg cursor-pointer">
                        <input type="text" id="primary_color_text" value="<?php echo e(current_val('primary_color', '#1a1a2e')); ?>" 
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                               onchange="document.getElementById('primary_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Main brand color (dark)</p>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Secondary Color (Gold)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="secondary_color" id="secondary_color" value="<?php echo e(current_val('secondary_color', '#c9a227')); ?>" 
                               class="w-16 h-12 border-0 rounded-lg cursor-pointer">
                        <input type="text" id="secondary_color_text" value="<?php echo e(current_val('secondary_color', '#c9a227')); ?>" 
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                               onchange="document.getElementById('secondary_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Accent gold color</p>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Accent Color</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="accent_color" id="accent_color" value="<?php echo e(current_val('accent_color', '#16213e')); ?>" 
                               class="w-16 h-12 border-0 rounded-lg cursor-pointer">
                        <input type="text" id="accent_color_text" value="<?php echo e(current_val('accent_color', '#16213e')); ?>" 
                               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                               onchange="document.getElementById('accent_color').value = this.value">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Secondary dark color</p>
                </div>
            </div>
            
            <!-- Color Preview -->
            <div class="mt-6 p-6 bg-gray-50 rounded-xl">
                <p class="text-sm text-gray-600 mb-4 font-semibold">Live Preview:</p>
                <div class="flex gap-4 items-center">
                    <div id="preview-primary" class="w-24 h-24 rounded-xl shadow-lg flex items-center justify-center text-white text-xs font-medium" style="background-color: <?php echo e(current_val('primary_color', '#1a1a2e')); ?>">Primary</div>
                    <div id="preview-secondary" class="w-24 h-24 rounded-xl shadow-lg flex items-center justify-center text-white text-xs font-medium" style="background-color: <?php echo e(current_val('secondary_color', '#c9a227')); ?>">Gold</div>
                    <div id="preview-accent" class="w-24 h-24 rounded-xl shadow-lg flex items-center justify-center text-white text-xs font-medium" style="background-color: <?php echo e(current_val('accent_color', '#16213e')); ?>">Accent</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact Information -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-accent px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                <i class="fas fa-address-card"></i>
                Contact Information
            </h3>
        </div>
        <div class="p-6 space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Phone Number</label>
                    <input type="text" name="phone" value="<?php echo e(current_val('phone', '+254 700 000 000')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                           placeholder="+254 700 000 000">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                    <input type="email" name="email" value="<?php echo e(current_val('email', 'info@elegantkaya.com')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                           placeholder="info@elegantkaya.com">
                </div>
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">WhatsApp Number</label>
                    <input type="text" name="whatsapp_number" value="<?php echo e(current_val('whatsapp_number')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                           placeholder="254700000000">
                    <p class="text-xs text-gray-500 mt-1">Numbers only, with country code (e.g., 254700000000)</p>
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Booking Email</label>
                    <input type="email" name="booking_email" value="<?php echo e(current_val('booking_email', 'bookings@elegantkaya.com')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                           placeholder="bookings@elegantkaya.com">
                </div>
            </div>
            
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Physical Address</label>
                <textarea name="address" rows="2" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                          placeholder="Elegant Kaya Villa, Diani Beach, Kwale County, Kenya"><?php echo e(current_val('address')); ?></textarea>
            </div>
        </div>
    </div>
    
    <!-- Social Media -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-accent px-6 py-4">
            <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                <i class="fas fa-share-alt"></i>
                Social Media Links
            </h3>
        </div>
        <div class="p-6">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fab fa-facebook text-blue-600 mr-2"></i>Facebook
                    </label>
                    <input type="url" name="facebook_url" value="<?php echo e(current_val('facebook_url')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                           placeholder="https://facebook.com/elegantkaya">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fab fa-instagram text-pink-600 mr-2"></i>Instagram
                    </label>
                    <input type="url" name="instagram_url" value="<?php echo e(current_val('instagram_url')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                           placeholder="https://instagram.com/elegantkaya">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fab fa-tiktok text-gray-800 mr-2"></i>TikTok
                    </label>
                    <input type="url" name="tiktok_url" value="<?php echo e(current_val('tiktok_url')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                           placeholder="https://tiktok.com/@elegantkaya">
                </div>
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fab fa-youtube text-red-600 mr-2"></i>YouTube
                    </label>
                    <input type="url" name="youtube_url" value="<?php echo e(current_val('youtube_url')); ?>" 
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"
                           placeholder="https://youtube.com/@elegantkaya">
                </div>
            </div>
        </div>
    </div>
    
    <!-- Submit Button -->
    <div class="flex justify-end gap-4">
        <button type="reset" class="px-8 py-3 border border-gray-300 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 transition">
            Reset Changes
        </button>
        <button type="submit" class="bg-secondary hover:bg-primary text-white px-8 py-3 rounded-xl font-semibold transition-all shadow-lg shadow-secondary/25 flex items-center gap-2">
            <i class="fas fa-save"></i>
            Save All Settings
        </button>
    </div>
</form>

<script>
// Logo preview
function previewLogo(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Color sync
document.getElementById('primary_color').addEventListener('input', function() {
    document.getElementById('primary_color_text').value = this.value;
    document.getElementById('preview-primary').style.backgroundColor = this.value;
});

document.getElementById('secondary_color').addEventListener('input', function() {
    document.getElementById('secondary_color_text').value = this.value;
    document.getElementById('preview-secondary').style.backgroundColor = this.value;
});

document.getElementById('accent_color').addEventListener('input', function() {
    document.getElementById('accent_color_text').value = this.value;
    document.getElementById('preview-accent').style.backgroundColor = this.value;
});

// Logo size preview - Mobile
const logoHeightMobile = document.getElementById('logo_height_mobile');
const logoWidthMobile = document.getElementById('logo_width_mobile');
const previewLogoMobile = document.getElementById('preview-logo-mobile');

if (logoHeightMobile && previewLogoMobile) {
    logoHeightMobile.addEventListener('input', function() {
        previewLogoMobile.style.height = this.value + 'px';
    });
}

if (logoWidthMobile && previewLogoMobile) {
    logoWidthMobile.addEventListener('input', function() {
        previewLogoMobile.style.maxWidth = this.value + 'px';
    });
}

// Logo size preview - Desktop
const logoHeightDesktop = document.getElementById('logo_height_desktop');
const logoWidthDesktop = document.getElementById('logo_width_desktop');
const previewLogoDesktop = document.getElementById('preview-logo-desktop');

if (logoHeightDesktop && previewLogoDesktop) {
    logoHeightDesktop.addEventListener('input', function() {
        previewLogoDesktop.style.height = this.value + 'px';
    });
}

if (logoWidthDesktop && previewLogoDesktop) {
    logoWidthDesktop.addEventListener('input', function() {
        previewLogoDesktop.style.maxWidth = this.value + 'px';
    });
}
</script>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
</style>

<?php require_once 'includes/footer.php'; ?>
