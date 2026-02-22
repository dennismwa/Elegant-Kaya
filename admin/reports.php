<?php
$page_title = 'Reports';
require_once 'includes/header.php';

// Date range
$start_date = $_GET['start'] ?? date('Y-m-01');
$end_date = $_GET['end'] ?? date('Y-m-d');
$report_type = $_GET['type'] ?? 'overview';

// Initialize report data
$booking_stats = [];
$revenue_data = [];
$lead_stats = [];
$monthly_revenue = [];

if ($pdo) {
    try {
        // Booking Statistics
        $stmt = $pdo->prepare("SELECT 
            COUNT(*) as total_bookings,
            SUM(CASE WHEN booking_status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
            SUM(CASE WHEN booking_status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN booking_status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN booking_status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
            SUM(total_amount) as total_revenue,
            SUM(paid_amount) as total_paid,
            SUM(CASE WHEN booking_type = 'villa' THEN 1 ELSE 0 END) as villa_bookings,
            SUM(CASE WHEN booking_type = 'wine_tour' THEN 1 ELSE 0 END) as tour_bookings,
            SUM(CASE WHEN booking_type = 'wine_dinner' THEN 1 ELSE 0 END) as dinner_bookings
            FROM bookings 
            WHERE DATE(created_at) BETWEEN ? AND ?");
        $stmt->execute([$start_date, $end_date]);
        $booking_stats = $stmt->fetch();
        
        // Monthly Revenue (last 12 months)
        $stmt = $pdo->query("SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as month,
            SUM(total_amount) as revenue,
            COUNT(*) as bookings
            FROM bookings 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY month ASC");
        $monthly_revenue = $stmt->fetchAll();
        
        // Lead Statistics
        $stmt = $pdo->prepare("SELECT 
            COUNT(*) as total_leads,
            SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_leads,
            SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted_leads
            FROM leads 
            WHERE DATE(created_at) BETWEEN ? AND ?");
        $stmt->execute([$start_date, $end_date]);
        $lead_stats = $stmt->fetch();
        
        // Revenue by booking type
        $stmt = $pdo->prepare("SELECT 
            booking_type,
            SUM(total_amount) as revenue,
            COUNT(*) as count
            FROM bookings 
            WHERE DATE(created_at) BETWEEN ? AND ?
            GROUP BY booking_type");
        $stmt->execute([$start_date, $end_date]);
        $revenue_by_type = $stmt->fetchAll();
        
        // Top performing months
        $stmt = $pdo->query("SELECT 
            DATE_FORMAT(created_at, '%M %Y') as month_name,
            SUM(total_amount) as revenue
            FROM bookings 
            GROUP BY DATE_FORMAT(created_at, '%Y-%m')
            ORDER BY revenue DESC
            LIMIT 5");
        $top_months = $stmt->fetchAll();
        
    } catch (Exception $e) {
        error_log("Reports error: " . $e->getMessage());
    }
}

// Calculate conversion rate
$conversion_rate = ($lead_stats['total_leads'] ?? 0) > 0 
    ? (($lead_stats['converted_leads'] ?? 0) / $lead_stats['total_leads']) * 100 
    : 0;
?>

<!-- Date Filter & Export -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-8">
    <form method="GET" class="flex flex-wrap items-center gap-4">
        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-600">From:</label>
            <input type="date" name="start" value="<?php echo $start_date; ?>" 
                   class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-600">To:</label>
            <input type="date" name="end" value="<?php echo $end_date; ?>" 
                   class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
        </div>
        <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition">
            Generate Report
        </button>
        <div class="ml-auto flex gap-2">
            <button type="button" onclick="window.print()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-print mr-2"></i>Print
            </button>
            <button type="button" onclick="exportCSV()" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-download mr-2"></i>Export CSV
            </button>
        </div>
    </form>
</div>

<!-- Revenue Overview -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-gradient-to-br from-primary to-primary/80 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <i class="fas fa-dollar-sign text-2xl opacity-80"></i>
            <span class="text-xs bg-white/20 px-2 py-1 rounded">Total Revenue</span>
        </div>
        <p class="text-3xl font-bold"><?php echo format_price($booking_stats['total_revenue'] ?? 0); ?></p>
        <p class="text-sm opacity-80 mt-1"><?php echo $start_date; ?> - <?php echo $end_date; ?></p>
    </div>
    
    <div class="bg-gradient-to-br from-secondary to-secondary/80 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <i class="fas fa-credit-card text-2xl opacity-80"></i>
            <span class="text-xs bg-white/20 px-2 py-1 rounded">Collected</span>
        </div>
        <p class="text-3xl font-bold"><?php echo format_price($booking_stats['total_paid'] ?? 0); ?></p>
        <p class="text-sm opacity-80 mt-1"><?php 
            $collection_rate = ($booking_stats['total_revenue'] ?? 0) > 0 
                ? (($booking_stats['total_paid'] ?? 0) / $booking_stats['total_revenue']) * 100 
                : 0;
            echo number_format($collection_rate, 1) . '% collection rate';
        ?></p>
    </div>
    
    <div class="bg-gradient-to-br from-accent to-accent/80 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <i class="fas fa-calendar-check text-2xl opacity-80"></i>
            <span class="text-xs bg-white/20 px-2 py-1 rounded">Bookings</span>
        </div>
        <p class="text-3xl font-bold"><?php echo number_format($booking_stats['total_bookings'] ?? 0); ?></p>
        <p class="text-sm opacity-80 mt-1"><?php echo number_format($booking_stats['confirmed'] ?? 0); ?> confirmed</p>
    </div>
    
    <div class="bg-gradient-to-br from-teal-600 to-teal-700 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between mb-4">
            <i class="fas fa-chart-line text-2xl opacity-80"></i>
            <span class="text-xs bg-white/20 px-2 py-1 rounded">Conversion</span>
        </div>
        <p class="text-3xl font-bold"><?php echo number_format($conversion_rate, 1); ?>%</p>
        <p class="text-sm opacity-80 mt-1"><?php echo number_format($lead_stats['converted_leads'] ?? 0); ?> of <?php echo number_format($lead_stats['total_leads'] ?? 0); ?> leads</p>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Revenue Trend -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Monthly Revenue Trend</h3>
        <canvas id="revenueChart" height="120"></canvas>
    </div>
    
    <!-- Revenue by Type -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Revenue by Booking Type</h3>
        <canvas id="typeChart" height="120"></canvas>
    </div>
</div>

<!-- Detailed Stats -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Booking Breakdown -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Booking Status Breakdown</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                    Confirmed
                </span>
                <span class="font-semibold"><?php echo number_format($booking_stats['confirmed'] ?? 0); ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
                    Pending
                </span>
                <span class="font-semibold"><?php echo number_format($booking_stats['pending'] ?? 0); ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
                    Completed
                </span>
                <span class="font-semibold"><?php echo number_format($booking_stats['completed'] ?? 0); ?></span>
            </div>
            <div class="flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 bg-red-500 rounded-full"></span>
                    Cancelled
                </span>
                <span class="font-semibold"><?php echo number_format($booking_stats['cancelled'] ?? 0); ?></span>
            </div>
        </div>
    </div>
    
    <!-- Booking Types -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Bookings by Type</h3>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span>Villa Stays</span>
                    <span><?php echo number_format($booking_stats['villa_bookings'] ?? 0); ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <?php $villa_pct = ($booking_stats['total_bookings'] ?? 0) > 0 ? (($booking_stats['villa_bookings'] ?? 0) / $booking_stats['total_bookings']) * 100 : 0; ?>
                    <div class="bg-primary rounded-full h-2" style="width: <?php echo $villa_pct; ?>%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span>Wine Tours</span>
                    <span><?php echo number_format($booking_stats['tour_bookings'] ?? 0); ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <?php $tour_pct = ($booking_stats['total_bookings'] ?? 0) > 0 ? (($booking_stats['tour_bookings'] ?? 0) / $booking_stats['total_bookings']) * 100 : 0; ?>
                    <div class="bg-secondary rounded-full h-2" style="width: <?php echo $tour_pct; ?>%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span>Wine Dinners</span>
                    <span><?php echo number_format($booking_stats['dinner_bookings'] ?? 0); ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <?php $dinner_pct = ($booking_stats['total_bookings'] ?? 0) > 0 ? (($booking_stats['dinner_bookings'] ?? 0) / $booking_stats['total_bookings']) * 100 : 0; ?>
                    <div class="bg-accent rounded-full h-2" style="width: <?php echo $dinner_pct; ?>%"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Months -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Top Performing Months</h3>
        <div class="space-y-3">
            <?php if (!empty($top_months)): ?>
                <?php foreach ($top_months as $index => $month): ?>
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 bg-secondary/10 text-secondary rounded-full flex items-center justify-center text-xs font-bold">
                        <?php echo $index + 1; ?>
                    </span>
                    <div class="flex-1">
                        <p class="text-sm font-medium"><?php echo e($month['month_name']); ?></p>
                    </div>
                    <span class="font-semibold text-primary"><?php echo format_price($month['revenue']); ?></span>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500 text-center py-4">No data available</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Outstanding Balance -->
<?php 
$outstanding = ($booking_stats['total_revenue'] ?? 0) - ($booking_stats['total_paid'] ?? 0);
if ($outstanding > 0):
?>
<div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-8">
    <div class="flex items-center gap-4">
        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
            <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
        </div>
        <div>
            <h3 class="font-semibold text-yellow-800">Outstanding Balance</h3>
            <p class="text-yellow-700">You have <strong><?php echo format_price($outstanding); ?></strong> in outstanding payments to collect.</p>
        </div>
        <a href="/admin/bookings?status=confirmed" class="ml-auto bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700 transition">
            View Pending Payments
        </a>
    </div>
</div>
<?php endif; ?>

<script>
// Revenue Trend Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($monthly_revenue, 'month')); ?>,
        datasets: [{
            label: 'Revenue',
            data: <?php echo json_encode(array_column($monthly_revenue, 'revenue')); ?>,
            backgroundColor: '#5C2C35',
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Revenue by Type Chart
const typeCtx = document.getElementById('typeChart').getContext('2d');
new Chart(typeCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_map(function($t) { return ucfirst(str_replace('_', ' ', $t['booking_type'])); }, $revenue_by_type ?? [])); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($revenue_by_type ?? [], 'revenue')); ?>,
            backgroundColor: ['#5C2C35', '#C9A86A', '#00333E']
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

function exportCSV() {
    // Simple CSV export
    const data = [
        ['Report Period', '<?php echo $start_date; ?> to <?php echo $end_date; ?>'],
        ['Total Revenue', '<?php echo $booking_stats['total_revenue'] ?? 0; ?>'],
        ['Total Collected', '<?php echo $booking_stats['total_paid'] ?? 0; ?>'],
        ['Total Bookings', '<?php echo $booking_stats['total_bookings'] ?? 0; ?>'],
        ['Confirmed', '<?php echo $booking_stats['confirmed'] ?? 0; ?>'],
        ['Pending', '<?php echo $booking_stats['pending'] ?? 0; ?>'],
        ['Completed', '<?php echo $booking_stats['completed'] ?? 0; ?>'],
        ['Cancelled', '<?php echo $booking_stats['cancelled'] ?? 0; ?>']
    ];
    
    let csv = data.map(row => row.join(',')).join('\n');
    let blob = new Blob([csv], { type: 'text/csv' });
    let url = URL.createObjectURL(blob);
    let a = document.createElement('a');
    a.href = url;
    a.download = 'report-<?php echo $start_date; ?>-<?php echo $end_date; ?>.csv';
    a.click();
}
</script>

<?php require_once 'includes/footer.php'; ?>
