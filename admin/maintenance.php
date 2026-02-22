<?php
$page_title = 'Maintenance Mode';
require_once 'includes/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    try {
        if (isset($_POST['toggle_maintenance'])) {
            $current = get_setting('maintenance_mode', '0');
            $new_value = $current === '1' ? '0' : '1';
            
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('maintenance_mode', ?) 
                                   ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$new_value, $new_value]);
            
            log_activity($_SESSION['admin_id'], 'update', 'settings', 0, 
                        $new_value === '1' ? 'Enabled maintenance mode' : 'Disabled maintenance mode');
            
            $success = $new_value === '1' ? 'Maintenance mode enabled!' : 'Maintenance mode disabled!';
        }
        
        if (isset($_POST['save_message'])) {
            $message = clean_input($_POST['maintenance_message']);
            
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('maintenance_message', ?) 
                                   ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$message, $message]);
            
            log_activity($_SESSION['admin_id'], 'update', 'settings', 0, 'Updated maintenance message');
            $success = 'Maintenance message updated!';
        }
        
        if (isset($_POST['save_schedule'])) {
            $start = clean_input($_POST['scheduled_start']);
            $end = clean_input($_POST['scheduled_end']);
            
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('maintenance_scheduled_start', ?) 
                                   ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$start, $start]);
            
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('maintenance_scheduled_end', ?) 
                                   ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$end, $end]);
            
            log_activity($_SESSION['admin_id'], 'update', 'settings', 0, 'Updated maintenance schedule');
            $success = 'Maintenance schedule updated!';
        }
        
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

$maintenance_mode = get_setting('maintenance_mode', '0') === '1';
$maintenance_message = get_setting('maintenance_message', 'We are currently performing scheduled maintenance. Please check back soon.');
$scheduled_start = get_setting('maintenance_scheduled_start', '');
$scheduled_end = get_setting('maintenance_scheduled_end', '');
?>

<?php if (isset($success)): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <span><i class="fas fa-check-circle mr-2"></i><?php echo $success; ?></span>
    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <span><i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?></span>
    <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">&times;</button>
</div>
<?php endif; ?>

<!-- Current Status -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-8">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-6">
            <div class="w-20 h-20 rounded-full flex items-center justify-center <?php echo $maintenance_mode ? 'bg-yellow-100' : 'bg-green-100'; ?>">
                <i class="fas fa-<?php echo $maintenance_mode ? 'tools' : 'check-circle'; ?> text-3xl <?php echo $maintenance_mode ? 'text-yellow-600' : 'text-green-600'; ?>"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    <?php echo $maintenance_mode ? 'Maintenance Mode is ON' : 'Site is Live'; ?>
                </h2>
                <p class="text-gray-500 mt-1">
                    <?php echo $maintenance_mode 
                        ? 'Your website is currently showing a maintenance page to visitors.' 
                        : 'Your website is accessible to all visitors.'; ?>
                </p>
            </div>
        </div>
        
        <form method="POST">
            <button type="submit" name="toggle_maintenance" 
                    class="px-8 py-3 rounded-lg font-semibold transition <?php echo $maintenance_mode 
                        ? 'bg-green-600 hover:bg-green-700 text-white' 
                        : 'bg-yellow-500 hover:bg-yellow-600 text-white'; ?>">
                <i class="fas fa-power-off mr-2"></i>
                <?php echo $maintenance_mode ? 'Disable Maintenance' : 'Enable Maintenance'; ?>
            </button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Maintenance Message -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-comment-alt mr-2 text-secondary"></i>Maintenance Message
        </h3>
        <p class="text-gray-500 text-sm mb-4">This message will be displayed to visitors during maintenance.</p>
        
        <form method="POST">
            <textarea name="maintenance_message" rows="5" 
                      class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary"><?php echo e($maintenance_message); ?></textarea>
            <button type="submit" name="save_message" class="mt-4 bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition">
                <i class="fas fa-save mr-2"></i>Save Message
            </button>
        </form>
    </div>
    
    <!-- Scheduled Maintenance -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-calendar-alt mr-2 text-secondary"></i>Schedule Maintenance
        </h3>
        <p class="text-gray-500 text-sm mb-4">Optionally schedule maintenance for a specific time window.</p>
        
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Start Time</label>
                <input type="datetime-local" name="scheduled_start" value="<?php echo $scheduled_start; ?>"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">End Time</label>
                <input type="datetime-local" name="scheduled_end" value="<?php echo $scheduled_end; ?>"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            <button type="submit" name="save_schedule" class="bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition">
                <i class="fas fa-clock mr-2"></i>Save Schedule
            </button>
        </form>
    </div>
</div>

<!-- Preview -->
<div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-eye mr-2 text-secondary"></i>Maintenance Page Preview
    </h3>
    
    <div class="bg-gray-900 rounded-lg overflow-hidden">
        <div class="p-4 bg-gray-800 flex items-center gap-2">
            <div class="flex gap-2">
                <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
                <span class="w-3 h-3 bg-green-500 rounded-full"></span>
            </div>
            <span class="text-gray-400 text-sm ml-4"><?php echo SITE_URL; ?></span>
        </div>
        <div class="p-12 text-center">
            <div class="w-20 h-20 bg-secondary/20 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-tools text-secondary text-3xl"></i>
            </div>
            <h1 class="text-3xl font-serif text-white mb-4">We'll Be Back Soon</h1>
            <p class="text-gray-400 max-w-md mx-auto"><?php echo e($maintenance_message); ?></p>
            <?php if ($scheduled_end): ?>
            <p class="text-secondary mt-4 text-sm">Expected back: <?php echo date('F j, Y \a\t g:i A', strtotime($scheduled_end)); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
    <h3 class="font-semibold text-blue-800 mb-4"><i class="fas fa-info-circle mr-2"></i>Tips</h3>
    <ul class="text-blue-700 space-y-2 text-sm">
        <li><i class="fas fa-check mr-2"></i>Admin users can still access the website and admin panel during maintenance.</li>
        <li><i class="fas fa-check mr-2"></i>Search engine bots will receive a 503 status code during maintenance.</li>
        <li><i class="fas fa-check mr-2"></i>Scheduled maintenance will automatically enable/disable at the specified times.</li>
        <li><i class="fas fa-check mr-2"></i>Always test your changes before disabling maintenance mode.</li>
    </ul>
</div>

<?php require_once 'includes/footer.php'; ?>
