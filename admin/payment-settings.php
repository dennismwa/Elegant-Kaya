<?php
$page_title = 'Payment Settings';
require_once 'includes/header.php';

$success = '';
$error = '';

// Get payment credentials
$payment_gateways = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM payment_credentials ORDER BY payment_gateway");
        $payment_gateways = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Payment settings error: " . $e->getMessage());
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    try {
        $gateway = clean_input($_POST['gateway'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $is_test_mode = isset($_POST['is_test_mode']) ? 1 : 0;
        
        $credentials = [];
        
        if ($gateway === 'stripe') {
            $credentials = [
                'public_key' => clean_input($_POST['stripe_public_key'] ?? ''),
                'secret_key' => clean_input($_POST['stripe_secret_key'] ?? ''),
                'webhook_secret' => clean_input($_POST['stripe_webhook_secret'] ?? ''),
            ];
        } elseif ($gateway === 'mpesa') {
            $credentials = [
                'consumer_key' => clean_input($_POST['mpesa_consumer_key'] ?? ''),
                'consumer_secret' => clean_input($_POST['mpesa_consumer_secret'] ?? ''),
                'passkey' => clean_input($_POST['mpesa_passkey'] ?? ''),
                'shortcode' => clean_input($_POST['mpesa_shortcode'] ?? ''),
                'callback_url' => clean_input($_POST['mpesa_callback_url'] ?? ''),
            ];
        } elseif ($gateway === 'paypal') {
            $credentials = [
                'client_id' => clean_input($_POST['paypal_client_id'] ?? ''),
                'client_secret' => clean_input($_POST['paypal_client_secret'] ?? ''),
            ];
        }
        
        $stmt = $pdo->prepare("UPDATE payment_credentials SET is_active = ?, is_test_mode = ?, credentials = ? WHERE payment_gateway = ?");
        $stmt->execute([$is_active, $is_test_mode, json_encode($credentials), $gateway]);
        
        log_activity($_SESSION['admin_id'], 'update', 'payment_settings', null, "Updated $gateway payment settings");
        $success = ucfirst($gateway) . ' settings updated successfully!';
        
        // Refresh data
        $stmt = $pdo->query("SELECT * FROM payment_credentials ORDER BY payment_gateway");
        $payment_gateways = $stmt->fetchAll();
        
    } catch (Exception $e) {
        error_log("Payment settings update error: " . $e->getMessage());
        $error = 'An error occurred while saving settings.';
    }
}

// Helper to get gateway data
function get_gateway($gateways, $name) {
    foreach ($gateways as $g) {
        if ($g['payment_gateway'] === $name) {
            return $g;
        }
    }
    return ['is_active' => 0, 'is_test_mode' => 1, 'credentials' => '{}'];
}

$stripe = get_gateway($payment_gateways, 'stripe');
$mpesa = get_gateway($payment_gateways, 'mpesa');
$paypal = get_gateway($payment_gateways, 'paypal');

$stripe_creds = json_decode($stripe['credentials'] ?? '{}', true) ?: [];
$mpesa_creds = json_decode($mpesa['credentials'] ?? '{}', true) ?: [];
$paypal_creds = json_decode($paypal['credentials'] ?? '{}', true) ?: [];
?>

<?php if ($success): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6 flex items-center gap-3">
    <i class="fas fa-check-circle text-xl"></i>
    <p><?php echo $success; ?></p>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6 flex items-center gap-3">
    <i class="fas fa-exclamation-circle text-xl"></i>
    <p><?php echo $error; ?></p>
</div>
<?php endif; ?>

<!-- Payment Overview -->
<div class="grid lg:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <i class="fab fa-stripe text-purple-600 text-xl"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Stripe</p>
                    <p class="text-gray-500 text-sm">Credit/Debit Cards</p>
                </div>
            </div>
            <span class="px-3 py-1 text-xs rounded-full <?php echo $stripe['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'; ?>">
                <?php echo $stripe['is_active'] ? 'Active' : 'Inactive'; ?>
            </span>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-mobile-alt text-green-600 text-xl"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">M-Pesa</p>
                    <p class="text-gray-500 text-sm">Mobile Money</p>
                </div>
            </div>
            <span class="px-3 py-1 text-xs rounded-full <?php echo $mpesa['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'; ?>">
                <?php echo $mpesa['is_active'] ? 'Active' : 'Inactive'; ?>
            </span>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <i class="fab fa-paypal text-blue-600 text-xl"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">PayPal</p>
                    <p class="text-gray-500 text-sm">Online Payments</p>
                </div>
            </div>
            <span class="px-3 py-1 text-xs rounded-full <?php echo $paypal['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'; ?>">
                <?php echo $paypal['is_active'] ? 'Active' : 'Inactive'; ?>
            </span>
        </div>
    </div>
</div>

<!-- Stripe Settings -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                <i class="fab fa-stripe text-purple-600"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Stripe</h3>
                <p class="text-gray-500 text-sm">Accept credit and debit card payments</p>
            </div>
        </div>
    </div>
    <form method="POST" class="p-6 space-y-6">
        <input type="hidden" name="gateway" value="stripe">
        
        <div class="flex items-center gap-6">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" <?php echo $stripe['is_active'] ? 'checked' : ''; ?> class="w-5 h-5 text-secondary rounded">
                <span class="font-medium">Enable Stripe</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_test_mode" value="1" <?php echo $stripe['is_test_mode'] ? 'checked' : ''; ?> class="w-5 h-5 text-secondary rounded">
                <span class="font-medium">Test Mode</span>
            </label>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Publishable Key</label>
                <input type="text" name="stripe_public_key" value="<?php echo e($stripe_creds['public_key'] ?? ''); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                       placeholder="pk_test_...">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Secret Key</label>
                <input type="password" name="stripe_secret_key" value="<?php echo e($stripe_creds['secret_key'] ?? ''); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                       placeholder="sk_test_...">
            </div>
        </div>
        
        <div>
            <label class="block text-gray-700 font-medium mb-2">Webhook Secret</label>
            <input type="text" name="stripe_webhook_secret" value="<?php echo e($stripe_creds['webhook_secret'] ?? ''); ?>" 
                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                   placeholder="whsec_...">
        </div>
        
        <div class="flex justify-end">
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition flex items-center gap-2">
                <i class="fas fa-save"></i>
                Save Stripe Settings
            </button>
        </div>
    </form>
</div>

<!-- M-Pesa Settings -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-mobile-alt text-green-600"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800">M-Pesa</h3>
                <p class="text-gray-500 text-sm">Accept mobile money payments via Safaricom M-Pesa</p>
            </div>
        </div>
    </div>
    <form method="POST" class="p-6 space-y-6">
        <input type="hidden" name="gateway" value="mpesa">
        
        <div class="flex items-center gap-6">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" <?php echo $mpesa['is_active'] ? 'checked' : ''; ?> class="w-5 h-5 text-secondary rounded">
                <span class="font-medium">Enable M-Pesa</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_test_mode" value="1" <?php echo $mpesa['is_test_mode'] ? 'checked' : ''; ?> class="w-5 h-5 text-secondary rounded">
                <span class="font-medium">Sandbox Mode</span>
            </label>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Consumer Key</label>
                <input type="text" name="mpesa_consumer_key" value="<?php echo e($mpesa_creds['consumer_key'] ?? ''); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Consumer Secret</label>
                <input type="password" name="mpesa_consumer_secret" value="<?php echo e($mpesa_creds['consumer_secret'] ?? ''); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition">
            </div>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Passkey</label>
                <input type="password" name="mpesa_passkey" value="<?php echo e($mpesa_creds['passkey'] ?? ''); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Shortcode</label>
                <input type="text" name="mpesa_shortcode" value="<?php echo e($mpesa_creds['shortcode'] ?? ''); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                       placeholder="174379">
            </div>
        </div>
        
        <div>
            <label class="block text-gray-700 font-medium mb-2">Callback URL</label>
            <input type="url" name="mpesa_callback_url" value="<?php echo e($mpesa_creds['callback_url'] ?? ''); ?>" 
                   class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition"
                   placeholder="https://yourdomain.com/api/mpesa/callback">
        </div>
        
        <div class="flex justify-end">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition flex items-center gap-2">
                <i class="fas fa-save"></i>
                Save M-Pesa Settings
            </button>
        </div>
    </form>
</div>

<!-- PayPal Settings -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fab fa-paypal text-blue-600"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-800">PayPal</h3>
                <p class="text-gray-500 text-sm">Accept PayPal and card payments</p>
            </div>
        </div>
    </div>
    <form method="POST" class="p-6 space-y-6">
        <input type="hidden" name="gateway" value="paypal">
        
        <div class="flex items-center gap-6">
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" <?php echo $paypal['is_active'] ? 'checked' : ''; ?> class="w-5 h-5 text-secondary rounded">
                <span class="font-medium">Enable PayPal</span>
            </label>
            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="is_test_mode" value="1" <?php echo $paypal['is_test_mode'] ? 'checked' : ''; ?> class="w-5 h-5 text-secondary rounded">
                <span class="font-medium">Sandbox Mode</span>
            </label>
        </div>
        
        <div class="grid md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Client ID</label>
                <input type="text" name="paypal_client_id" value="<?php echo e($paypal_creds['client_id'] ?? ''); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition">
            </div>
            <div>
                <label class="block text-gray-700 font-medium mb-2">Client Secret</label>
                <input type="password" name="paypal_client_secret" value="<?php echo e($paypal_creds['client_secret'] ?? ''); ?>" 
                       class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary transition">
            </div>
        </div>
        
        <div class="flex justify-end">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition flex items-center gap-2">
                <i class="fas fa-save"></i>
                Save PayPal Settings
            </button>
        </div>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
