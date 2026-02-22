<?php
$page_title = 'Bookings';
require_once 'includes/header.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    try {
        if ($_POST['action'] === 'update_status') {
            $booking_id = intval($_POST['booking_id']);
            $status = clean_input($_POST['status']);
            
            $stmt = $pdo->prepare("UPDATE bookings SET booking_status = ? WHERE id = ?");
            $stmt->execute([$status, $booking_id]);
            
            log_activity($_SESSION['admin_id'], 'update', 'booking', $booking_id, "Updated booking status to $status");
        }
    } catch (Exception $e) {
        error_log("Booking update error: " . $e->getMessage());
    }
}

// Filters
$filter_status = $_GET['status'] ?? '';
$filter_type = $_GET['type'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where = [];
$params = [];

if ($filter_status) {
    $where[] = "booking_status = ?";
    $params[] = $filter_status;
}

if ($filter_type) {
    $where[] = "booking_type = ?";
    $params[] = $filter_type;
}

if ($search) {
    $where[] = "(customer_name LIKE ? OR customer_email LIKE ? OR reference_id LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get bookings
$bookings = [];
if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM bookings $where_clause ORDER BY created_at DESC");
        $stmt->execute($params);
        $bookings = $stmt->fetchAll();
        
        // Stats
        $stmt = $pdo->query("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN booking_status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN booking_status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
            SUM(total_amount) as total_value
            FROM bookings");
        $stats = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Bookings fetch error: " . $e->getMessage());
    }
}
?>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-check text-primary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['total'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Total Bookings</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['pending'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Pending</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['confirmed'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Confirmed</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-dollar-sign text-secondary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo format_price($stats['total_value'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Total Value</p>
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
                       placeholder="Search by name, email, or reference..."
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <select name="status" class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                <option value="">All Status</option>
                <option value="pending" <?php echo $filter_status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                <option value="confirmed" <?php echo $filter_status === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                <option value="completed" <?php echo $filter_status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                <option value="cancelled" <?php echo $filter_status === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
            </select>
            
            <select name="type" class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                <option value="">All Types</option>
                <option value="villa" <?php echo $filter_type === 'villa' ? 'selected' : ''; ?>>Villa</option>
                <option value="wine_tour" <?php echo $filter_type === 'wine_tour' ? 'selected' : ''; ?>>Wine Tour</option>
                <option value="wine_dinner" <?php echo $filter_type === 'wine_dinner' ? 'selected' : ''; ?>>Wine Dinner</option>
            </select>
            
            <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
            
            <?php if ($search || $filter_status || $filter_type): ?>
            <a href="/admin/bookings" class="text-gray-500 hover:text-primary transition">
                <i class="fas fa-times mr-1"></i>Clear
            </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Bookings Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Reference</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Customer</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Type</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Dates</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Amount</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($bookings)): ?>
                    <?php foreach ($bookings as $booking): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <span class="font-mono text-sm font-medium text-primary"><?php echo e($booking['reference_id']); ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-gray-800"><?php echo e($booking['customer_name']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo e($booking['customer_email']); ?></p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs rounded-full font-medium
                                <?php echo $booking['booking_type'] === 'villa' ? 'bg-primary/10 text-primary' : 
                                    ($booking['booking_type'] === 'wine_tour' ? 'bg-secondary/10 text-secondary' : 'bg-teal-100 text-teal-700'); ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $booking['booking_type'])); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php if ($booking['check_in_date']): ?>
                                <?php echo date('M d', strtotime($booking['check_in_date'])); ?> - <?php echo date('M d, Y', strtotime($booking['check_out_date'])); ?>
                            <?php elseif ($booking['event_date']): ?>
                                <?php echo date('M d, Y', strtotime($booking['event_date'])); ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <p class="font-semibold text-gray-800"><?php echo format_price($booking['total_amount']); ?></p>
                            <?php if ($booking['paid_amount'] > 0): ?>
                            <p class="text-xs text-green-600">Paid: <?php echo format_price($booking['paid_amount']); ?></p>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                <select name="status" onchange="this.form.submit()" class="text-xs border-0 rounded-full font-medium px-3 py-1 cursor-pointer
                                    <?php echo $booking['booking_status'] === 'confirmed' ? 'bg-green-100 text-green-700' : 
                                        ($booking['booking_status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 
                                        ($booking['booking_status'] === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700')); ?>">
                                    <option value="pending" <?php echo $booking['booking_status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="confirmed" <?php echo $booking['booking_status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    <option value="completed" <?php echo $booking['booking_status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                    <option value="cancelled" <?php echo $booking['booking_status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <button onclick="viewBooking(<?php echo $booking['id']; ?>)" class="p-2 text-gray-500 hover:text-primary transition" title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="/admin/booking-edit?id=<?php echo $booking['id']; ?>" class="p-2 text-gray-500 hover:text-secondary transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="copyToClipboard('<?php echo $booking['reference_id']; ?>')" class="p-2 text-gray-500 hover:text-green-600 transition" title="Copy Reference">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-calendar-times text-4xl mb-4 text-gray-300"></i>
                            <p>No bookings found</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Booking Detail Modal -->
<div id="booking-modal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-gray-800">Booking Details</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="booking-content" class="p-6">
            <!-- Content loaded via JS -->
        </div>
    </div>
</div>

<script>
function viewBooking(id) {
    // In a real app, this would fetch booking details via AJAX
    document.getElementById('booking-modal').classList.remove('hidden');
    document.getElementById('booking-modal').classList.add('flex');
    document.getElementById('booking-content').innerHTML = '<p class="text-center text-gray-500">Loading...</p>';
}

function closeModal() {
    document.getElementById('booking-modal').classList.add('hidden');
    document.getElementById('booking-modal').classList.remove('flex');
}

// Close modal on outside click
document.getElementById('booking-modal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});
</script>

<?php require_once 'includes/footer.php'; ?>
