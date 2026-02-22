<?php
$page_title = 'Payment Management';
require_once 'includes/header.php';

// Filters
$filter_status = $_GET['status'] ?? '';
$filter_method = $_GET['method'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where = [];
$params = [];

if ($filter_status) {
    $where[] = "payment_status = ?";
    $params[] = $filter_status;
}

if ($filter_method) {
    $where[] = "payment_method = ?";
    $params[] = $filter_method;
}

if ($search) {
    $where[] = "(reference_id LIKE ? OR customer_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get bookings with payment info
$payments = [];
$stats = ['total' => 0, 'paid' => 0, 'pending' => 0, 'partial' => 0];

if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM bookings $where_clause ORDER BY created_at DESC");
        $stmt->execute($params);
        $payments = $stmt->fetchAll();
        
        // Stats
        $stmt = $pdo->query("SELECT 
            SUM(total_amount) as total,
            SUM(paid_amount) as paid,
            SUM(total_amount - paid_amount) as pending,
            SUM(CASE WHEN paid_amount > 0 AND paid_amount < total_amount THEN 1 ELSE 0 END) as partial_count
            FROM bookings");
        $stats = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Payments fetch error: " . $e->getMessage());
    }
}

// Handle payment update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    try {
        if ($_POST['action'] === 'record_payment') {
            $booking_id = intval($_POST['booking_id']);
            $amount = floatval($_POST['amount']);
            $method = clean_input($_POST['payment_method']);
            $reference = clean_input($_POST['payment_reference']);
            
            $stmt = $pdo->prepare("UPDATE bookings SET 
                paid_amount = paid_amount + ?,
                payment_method = ?,
                payment_reference = ?,
                payment_status = CASE WHEN paid_amount + ? >= total_amount THEN 'paid' ELSE 'partial' END
                WHERE id = ?");
            $stmt->execute([$amount, $method, $reference, $amount, $booking_id]);
            
            log_activity($_SESSION['admin_id'], 'update', 'payment', $booking_id, "Recorded payment of " . format_price($amount));
            
            header('Location: /admin/payments?success=1');
            exit;
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<?php if (isset($_GET['success'])): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <span><i class="fas fa-check-circle mr-2"></i>Payment recorded successfully!</span>
    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-dollar-sign text-primary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo format_price($stats['total'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Total Expected</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo format_price($stats['paid'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Collected</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo format_price($stats['pending'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Outstanding</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-percentage text-blue-600 text-xl"></i>
            </div>
            <div>
                <?php $collection_rate = ($stats['total'] ?? 0) > 0 ? (($stats['paid'] ?? 0) / $stats['total']) * 100 : 0; ?>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($collection_rate, 1); ?>%</p>
                <p class="text-gray-500 text-sm">Collection Rate</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
    <div class="p-4 flex flex-wrap items-center gap-4">
        <form method="GET" class="flex flex-wrap items-center gap-4 flex-1">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="<?php echo e($search); ?>" 
                       placeholder="Search by reference or customer..."
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <select name="status" class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                <option value="">All Payment Status</option>
                <option value="pending" <?php echo $filter_status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="partial" <?php echo $filter_status === 'partial' ? 'selected' : ''; ?>>Partial</option>
                <option value="paid" <?php echo $filter_status === 'paid' ? 'selected' : ''; ?>>Paid</option>
                <option value="refunded" <?php echo $filter_status === 'refunded' ? 'selected' : ''; ?>>Refunded</option>
            </select>
            
            <select name="method" class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                <option value="">All Methods</option>
                <option value="mpesa" <?php echo $filter_method === 'mpesa' ? 'selected' : ''; ?>>M-Pesa</option>
                <option value="stripe" <?php echo $filter_method === 'stripe' ? 'selected' : ''; ?>>Stripe</option>
                <option value="paypal" <?php echo $filter_method === 'paypal' ? 'selected' : ''; ?>>PayPal</option>
                <option value="bank_transfer" <?php echo $filter_method === 'bank_transfer' ? 'selected' : ''; ?>>Bank Transfer</option>
                <option value="cash" <?php echo $filter_method === 'cash' ? 'selected' : ''; ?>>Cash</option>
            </select>
            
            <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </form>
    </div>
</div>

<!-- Payments Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Booking</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Customer</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Paid</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Balance</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Method</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($payments)): ?>
                    <?php foreach ($payments as $payment): ?>
                    <?php $balance = $payment['total_amount'] - $payment['paid_amount']; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <span class="font-mono text-sm font-medium text-primary"><?php echo e($payment['reference_id']); ?></span>
                            <p class="text-xs text-gray-500"><?php echo ucfirst(str_replace('_', ' ', $payment['booking_type'])); ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-800"><?php echo e($payment['customer_name']); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($payment['customer_email']); ?></p>
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-800">
                            <?php echo format_price($payment['total_amount']); ?>
                        </td>
                        <td class="px-6 py-4 text-green-600 font-semibold">
                            <?php echo format_price($payment['paid_amount']); ?>
                        </td>
                        <td class="px-6 py-4 <?php echo $balance > 0 ? 'text-red-600' : 'text-gray-400'; ?> font-semibold">
                            <?php echo format_price($balance); ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full font-medium
                                <?php echo match($payment['payment_status'] ?? 'pending') {
                                    'paid' => 'bg-green-100 text-green-700',
                                    'partial' => 'bg-yellow-100 text-yellow-700',
                                    'refunded' => 'bg-gray-100 text-gray-600',
                                    default => 'bg-red-100 text-red-700'
                                }; ?>">
                                <?php echo ucfirst($payment['payment_status'] ?? 'pending'); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php echo $payment['payment_method'] ? ucfirst(str_replace('_', ' ', $payment['payment_method'])) : '-'; ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if ($balance > 0): ?>
                            <button onclick="openPaymentModal(<?php echo htmlspecialchars(json_encode($payment)); ?>)" 
                                    class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-sm hover:bg-green-200 transition">
                                <i class="fas fa-plus mr-1"></i>Record Payment
                            </button>
                            <?php else: ?>
                            <span class="text-gray-400 text-sm"><i class="fas fa-check-circle mr-1"></i>Paid</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-credit-card text-4xl mb-4 text-gray-300"></i>
                            <p>No payments found</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Payment Modal -->
<div id="payment-modal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-gray-800">Record Payment</h3>
            <button onclick="closePaymentModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" value="record_payment">
            <input type="hidden" name="booking_id" id="modal-booking-id">
            
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Booking Reference</p>
                <p class="font-mono font-semibold text-primary" id="modal-reference"></p>
                <p class="text-sm text-gray-600 mt-1">Balance: <span id="modal-balance" class="font-semibold text-red-600"></span></p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Amount *</label>
                <input type="number" name="amount" id="modal-amount" step="0.01" required
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Method *</label>
                <select name="payment_method" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    <option value="">Select method</option>
                    <option value="mpesa">M-Pesa</option>
                    <option value="stripe">Stripe</option>
                    <option value="paypal">PayPal</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="cash">Cash</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Transaction Reference</label>
                <input type="text" name="payment_reference" placeholder="e.g., MPESA code, Transaction ID"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                <i class="fas fa-check mr-2"></i>Record Payment
            </button>
        </form>
    </div>
</div>

<script>
function openPaymentModal(payment) {
    const balance = payment.total_amount - payment.paid_amount;
    document.getElementById('modal-booking-id').value = payment.id;
    document.getElementById('modal-reference').textContent = payment.reference_id;
    document.getElementById('modal-balance').textContent = '$' + balance.toFixed(2);
    document.getElementById('modal-amount').value = balance.toFixed(2);
    document.getElementById('modal-amount').max = balance;
    
    document.getElementById('payment-modal').classList.remove('hidden');
    document.getElementById('payment-modal').classList.add('flex');
}

function closePaymentModal() {
    document.getElementById('payment-modal').classList.add('hidden');
    document.getElementById('payment-modal').classList.remove('flex');
}

document.getElementById('payment-modal').addEventListener('click', function(e) {
    if (e.target === this) closePaymentModal();
});
</script>

<?php require_once 'includes/footer.php'; ?>
