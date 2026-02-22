<?php
$page_title = 'Dashboard';
require_once 'includes/header.php';

// Get statistics
$stats = [
    'total_bookings' => 0,
    'pending_bookings' => 0,
    'confirmed_bookings' => 0,
    'total_revenue' => 0,
    'total_leads' => 0,
    'new_leads' => 0,
    'total_subscribers' => 0,
    'page_views_today' => 0,
    'page_views_month' => 0
];

$recent_bookings = [];
$recent_leads = [];
$revenue_data = [];

if ($pdo) {
    try {
        // Bookings stats
        $stmt = $pdo->query("SELECT 
            COUNT(*) as total, 
            SUM(CASE WHEN booking_status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN booking_status = 'confirmed' THEN 1 ELSE 0 END) as confirmed,
            COALESCE(SUM(paid_amount), 0) as revenue 
            FROM bookings");
        $booking_stats = $stmt->fetch();
        $stats['total_bookings'] = $booking_stats['total'] ?? 0;
        $stats['pending_bookings'] = $booking_stats['pending'] ?? 0;
        $stats['confirmed_bookings'] = $booking_stats['confirmed'] ?? 0;
        $stats['total_revenue'] = $booking_stats['revenue'] ?? 0;
        
        // Leads stats
        $stmt = $pdo->query("SELECT COUNT(*) as total, SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new_leads FROM leads");
        $lead_stats = $stmt->fetch();
        $stats['total_leads'] = $lead_stats['total'] ?? 0;
        $stats['new_leads'] = $lead_stats['new_leads'] ?? 0;
        
        // Subscribers
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM newsletter_subscribers WHERE status = 'active'");
        $stats['total_subscribers'] = $stmt->fetchColumn() ?? 0;
        
        // Page views
        $stmt = $pdo->query("SELECT COALESCE(SUM(visit_count), 0) as views FROM page_views WHERE visit_date = CURDATE()");
        $stats['page_views_today'] = $stmt->fetchColumn() ?? 0;
        
        $stmt = $pdo->query("SELECT COALESCE(SUM(visit_count), 0) as views FROM page_views WHERE MONTH(visit_date) = MONTH(CURDATE()) AND YEAR(visit_date) = YEAR(CURDATE())");
        $stats['page_views_month'] = $stmt->fetchColumn() ?? 0;
        
        // Recent bookings
        $stmt = $pdo->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5");
        $recent_bookings = $stmt->fetchAll() ?: [];
        
        // Recent leads
        $stmt = $pdo->query("SELECT * FROM leads ORDER BY created_at DESC LIMIT 5");
        $recent_leads = $stmt->fetchAll() ?: [];
        
        // Monthly revenue chart data (last 6 months)
        $stmt = $pdo->query("SELECT 
            DATE_FORMAT(created_at, '%Y-%m') as month, 
            COALESCE(SUM(paid_amount), 0) as revenue 
            FROM bookings 
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
            GROUP BY month 
            ORDER BY month");
        $revenue_data = $stmt->fetchAll() ?: [];
        
    } catch (Exception $e) {
        error_log("Dashboard stats error: " . $e->getMessage());
    }
}

// Prepare chart data
$chart_labels = [];
$chart_values = [];
if (!empty($revenue_data)) {
    foreach ($revenue_data as $item) {
        $chart_labels[] = date('M', strtotime($item['month'] . '-01'));
        $chart_values[] = floatval($item['revenue']);
    }
} else {
    // Default empty data
    $chart_labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
    $chart_values = [0, 0, 0, 0, 0, 0];
}
?>

<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Bookings -->
    <div class="bg-white rounded-xl p-5 border border-gray-100 card-hover">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-calendar-check text-blue-600"></i>
            </div>
            <?php if ($stats['pending_bookings'] > 0): ?>
            <span class="text-xs font-medium text-orange-600 bg-orange-50 px-2 py-1 rounded-full">
                <?php echo $stats['pending_bookings']; ?> pending
            </span>
            <?php endif; ?>
        </div>
        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['total_bookings']); ?></p>
        <p class="text-sm text-gray-500 mt-1">Total Bookings</p>
    </div>
    
    <!-- Revenue -->
    <div class="bg-white rounded-xl p-5 border border-gray-100 card-hover">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-dollar-sign text-green-600"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900"><?php echo format_price($stats['total_revenue']); ?></p>
        <p class="text-sm text-gray-500 mt-1">Total Revenue</p>
    </div>
    
    <!-- Leads -->
    <div class="bg-white rounded-xl p-5 border border-gray-100 card-hover">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-user-plus text-purple-600"></i>
            </div>
            <?php if ($stats['new_leads'] > 0): ?>
            <span class="text-xs font-medium text-red-600 bg-red-50 px-2 py-1 rounded-full">
                <?php echo $stats['new_leads']; ?> new
            </span>
            <?php endif; ?>
        </div>
        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['total_leads']); ?></p>
        <p class="text-sm text-gray-500 mt-1">Total Leads</p>
    </div>
    
    <!-- Page Views -->
    <div class="bg-white rounded-xl p-5 border border-gray-100 card-hover">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 bg-amber-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-eye text-amber-600"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900"><?php echo number_format($stats['page_views_today']); ?></p>
        <p class="text-sm text-gray-500 mt-1">Views Today</p>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid lg:grid-cols-3 gap-6 mb-6">
    <!-- Revenue Chart - Takes 2 columns -->
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-semibold text-gray-900">Revenue Overview</h3>
            <select class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:border-secondary bg-white">
                <option>Last 6 months</option>
            </select>
        </div>
        <div class="relative" style="height: 280px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="bg-white rounded-xl border border-gray-100 p-5">
        <h3 class="font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="space-y-3">
            <a href="/admin/bookings" class="flex items-center gap-3 p-3 bg-gray-50 hover:bg-blue-50 rounded-lg transition group">
                <div class="w-9 h-9 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition">
                    <i class="fas fa-plus text-blue-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">New Booking</p>
                    <p class="text-xs text-gray-500">Add manually</p>
                </div>
            </a>
            
            <a href="/admin/blogs?new=1" class="flex items-center gap-3 p-3 bg-gray-50 hover:bg-purple-50 rounded-lg transition group">
                <div class="w-9 h-9 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition">
                    <i class="fas fa-pen text-purple-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Write Post</p>
                    <p class="text-xs text-gray-500">Create article</p>
                </div>
            </a>
            
            <a href="/admin/leads" class="flex items-center gap-3 p-3 bg-gray-50 hover:bg-green-50 rounded-lg transition group">
                <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition">
                    <i class="fas fa-envelope text-green-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">View Leads</p>
                    <p class="text-xs text-gray-500"><?php echo $stats['new_leads']; ?> new inquiries</p>
                </div>
            </a>
            
            <a href="/admin/settings" class="flex items-center gap-3 p-3 bg-gray-50 hover:bg-amber-50 rounded-lg transition group">
                <div class="w-9 h-9 bg-amber-100 rounded-lg flex items-center justify-center group-hover:bg-amber-200 transition">
                    <i class="fas fa-cog text-amber-600 text-sm"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">Settings</p>
                    <p class="text-xs text-gray-500">Configure site</p>
                </div>
            </a>
        </div>
    </div>
</div>

<!-- Recent Data -->
<div class="grid lg:grid-cols-2 gap-6">
    <!-- Recent Bookings -->
    <div class="bg-white rounded-xl border border-gray-100">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">Recent Bookings</h3>
            <a href="/admin/bookings" class="text-sm text-secondary hover:text-primary font-medium">View All →</a>
        </div>
        <div class="divide-y divide-gray-100">
            <?php if (!empty($recent_bookings)): ?>
                <?php foreach ($recent_bookings as $booking): ?>
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-900 truncate"><?php echo e($booking['customer_name']); ?></p>
                            <p class="text-sm text-gray-500"><?php echo e($booking['reference_id']); ?></p>
                        </div>
                        <div class="text-right ml-4">
                            <p class="font-semibold text-gray-900"><?php echo format_price($booking['total_amount']); ?></p>
                            <span class="inline-block px-2 py-0.5 text-xs rounded-full 
                                <?php echo $booking['booking_status'] === 'confirmed' ? 'bg-green-100 text-green-700' : 
                                    ($booking['booking_status'] === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-600'); ?>">
                                <?php echo ucfirst($booking['booking_status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="p-8 text-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-calendar text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 text-sm">No bookings yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Recent Leads -->
    <div class="bg-white rounded-xl border border-gray-100">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">Recent Inquiries</h3>
            <a href="/admin/leads" class="text-sm text-secondary hover:text-primary font-medium">View All →</a>
        </div>
        <div class="divide-y divide-gray-100">
            <?php if (!empty($recent_leads)): ?>
                <?php foreach ($recent_leads as $lead): ?>
                <div class="p-4 hover:bg-gray-50 transition">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-900 truncate"><?php echo e($lead['name']); ?></p>
                            <p class="text-sm text-gray-500 truncate"><?php echo e($lead['email']); ?></p>
                        </div>
                        <div class="text-right ml-4">
                            <p class="text-xs text-gray-500"><?php echo time_ago($lead['created_at']); ?></p>
                            <span class="inline-block px-2 py-0.5 text-xs rounded-full mt-1
                                <?php echo $lead['status'] === 'new' ? 'bg-red-100 text-red-700' : 
                                    ($lead['status'] === 'contacted' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-600'); ?>">
                                <?php echo ucfirst($lead['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="p-8 text-center">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-inbox text-gray-400"></i>
                    </div>
                    <p class="text-gray-500 text-sm">No inquiries yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chart_labels); ?>,
                datasets: [{
                    label: 'Revenue',
                    data: <?php echo json_encode($chart_values); ?>,
                    borderColor: '#c9a227',
                    backgroundColor: 'rgba(201, 162, 39, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#c9a227',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1a1a2e',
                        titleFont: { size: 12 },
                        bodyFont: { size: 12 },
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(context) {
                                return '$' + context.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)', drawBorder: false },
                        ticks: {
                            font: { size: 11 },
                            color: '#9ca3af',
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, color: '#9ca3af' }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
