<?php
$page_title = 'Analytics';
require_once 'includes/header.php';

// Date range
$start_date = $_GET['start'] ?? date('Y-m-d', strtotime('-30 days'));
$end_date = $_GET['end'] ?? date('Y-m-d');

// Get analytics data
$page_views = [];
$top_pages = [];
$daily_views = [];
$total_views = 0;
$unique_visitors = 0;

if ($pdo) {
    try {
        // Total views in period
        $stmt = $pdo->prepare("SELECT COUNT(*) as total, COUNT(DISTINCT ip_address) as unique_visitors 
                               FROM page_views 
                               WHERE DATE(viewed_at) BETWEEN ? AND ?");
        $stmt->execute([$start_date, $end_date]);
        $totals = $stmt->fetch();
        $total_views = $totals['total'];
        $unique_visitors = $totals['unique_visitors'];
        
        // Daily views
        $stmt = $pdo->prepare("SELECT DATE(viewed_at) as date, COUNT(*) as views 
                               FROM page_views 
                               WHERE DATE(viewed_at) BETWEEN ? AND ?
                               GROUP BY DATE(viewed_at) 
                               ORDER BY date ASC");
        $stmt->execute([$start_date, $end_date]);
        $daily_views = $stmt->fetchAll();
        
        // Top pages
        $stmt = $pdo->prepare("SELECT page_url, page_title, COUNT(*) as views 
                               FROM page_views 
                               WHERE DATE(viewed_at) BETWEEN ? AND ?
                               GROUP BY page_url, page_title 
                               ORDER BY views DESC 
                               LIMIT 10");
        $stmt->execute([$start_date, $end_date]);
        $top_pages = $stmt->fetchAll();
        
        // Traffic sources
        $stmt = $pdo->prepare("SELECT 
                               CASE 
                                   WHEN referrer IS NULL OR referrer = '' THEN 'Direct'
                                   WHEN referrer LIKE '%google%' THEN 'Google'
                                   WHEN referrer LIKE '%facebook%' THEN 'Facebook'
                                   WHEN referrer LIKE '%instagram%' THEN 'Instagram'
                                   WHEN referrer LIKE '%twitter%' OR referrer LIKE '%x.com%' THEN 'Twitter/X'
                                   ELSE 'Other'
                               END as source,
                               COUNT(*) as visits
                               FROM page_views 
                               WHERE DATE(viewed_at) BETWEEN ? AND ?
                               GROUP BY source
                               ORDER BY visits DESC");
        $stmt->execute([$start_date, $end_date]);
        $traffic_sources = $stmt->fetchAll();
        
        // Device breakdown
        $stmt = $pdo->prepare("SELECT 
                               CASE 
                                   WHEN user_agent LIKE '%Mobile%' OR user_agent LIKE '%Android%' OR user_agent LIKE '%iPhone%' THEN 'Mobile'
                                   WHEN user_agent LIKE '%Tablet%' OR user_agent LIKE '%iPad%' THEN 'Tablet'
                                   ELSE 'Desktop'
                               END as device,
                               COUNT(*) as visits
                               FROM page_views 
                               WHERE DATE(viewed_at) BETWEEN ? AND ?
                               GROUP BY device");
        $stmt->execute([$start_date, $end_date]);
        $devices = $stmt->fetchAll();
        
        // Recent activity
        $stmt = $pdo->query("SELECT * FROM activity_log ORDER BY created_at DESC LIMIT 20");
        $recent_activity = $stmt->fetchAll();
        
    } catch (Exception $e) {
        error_log("Analytics error: " . $e->getMessage());
    }
}

// Prepare chart data
$chart_labels = array_column($daily_views, 'date');
$chart_data = array_column($daily_views, 'views');
?>

<!-- Date Filter -->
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
            Apply
        </button>
        <div class="flex gap-2 ml-auto">
            <a href="?start=<?php echo date('Y-m-d', strtotime('-7 days')); ?>&end=<?php echo date('Y-m-d'); ?>" 
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">Last 7 days</a>
            <a href="?start=<?php echo date('Y-m-d', strtotime('-30 days')); ?>&end=<?php echo date('Y-m-d'); ?>" 
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">Last 30 days</a>
            <a href="?start=<?php echo date('Y-m-01'); ?>&end=<?php echo date('Y-m-d'); ?>" 
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm">This Month</a>
        </div>
    </form>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-eye text-primary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($total_views); ?></p>
                <p class="text-gray-500 text-sm">Page Views</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-secondary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($unique_visitors); ?></p>
                <p class="text-gray-500 text-sm">Unique Visitors</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo $unique_visitors > 0 ? number_format($total_views / $unique_visitors, 1) : 0; ?></p>
                <p class="text-gray-500 text-sm">Pages/Visitor</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo count($daily_views) > 0 ? number_format($total_views / count($daily_views)) : 0; ?></p>
                <p class="text-gray-500 text-sm">Avg Daily Views</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Traffic Chart -->
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Traffic Overview</h3>
        <canvas id="trafficChart" height="100"></canvas>
    </div>
    
    <!-- Traffic Sources -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Traffic Sources</h3>
        <canvas id="sourcesChart" height="200"></canvas>
        <div class="mt-4 space-y-2">
            <?php foreach ($traffic_sources ?? [] as $source): ?>
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-600"><?php echo e($source['source']); ?></span>
                <span class="font-medium text-gray-800"><?php echo number_format($source['visits']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Tables Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Top Pages -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Top Pages</h3>
        </div>
        <div class="divide-y divide-gray-100">
            <?php if (!empty($top_pages)): ?>
                <?php foreach ($top_pages as $page): ?>
                <div class="p-4 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-800 truncate"><?php echo e($page['page_title'] ?: $page['page_url']); ?></p>
                        <p class="text-xs text-gray-500 truncate"><?php echo e($page['page_url']); ?></p>
                    </div>
                    <span class="ml-4 px-3 py-1 bg-primary/10 text-primary text-sm rounded-full font-medium">
                        <?php echo number_format($page['views']); ?>
                    </span>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="p-8 text-center text-gray-500">
                    <i class="fas fa-chart-bar text-3xl mb-2 text-gray-300"></i>
                    <p>No page view data yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Device Breakdown -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Devices</h3>
        </div>
        <div class="p-6">
            <?php if (!empty($devices)): ?>
                <?php 
                $total_device_visits = array_sum(array_column($devices, 'visits'));
                foreach ($devices as $device): 
                    $percentage = $total_device_visits > 0 ? ($device['visits'] / $total_device_visits) * 100 : 0;
                ?>
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-gray-700 flex items-center gap-2">
                            <i class="fas fa-<?php echo $device['device'] === 'Mobile' ? 'mobile-alt' : ($device['device'] === 'Tablet' ? 'tablet-alt' : 'desktop'); ?> text-gray-400"></i>
                            <?php echo e($device['device']); ?>
                        </span>
                        <span class="text-sm text-gray-500"><?php echo number_format($percentage, 1); ?>%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-secondary rounded-full h-2" style="width: <?php echo $percentage; ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center text-gray-500 py-8">
                    <i class="fas fa-desktop text-3xl mb-2 text-gray-300"></i>
                    <p>No device data yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 border-b border-gray-100">
        <h3 class="font-semibold text-gray-800">Recent Activity</h3>
    </div>
    <div class="divide-y divide-gray-100 max-h-96 overflow-y-auto">
        <?php if (!empty($recent_activity)): ?>
            <?php foreach ($recent_activity as $activity): ?>
            <div class="p-4 flex items-center gap-4 hover:bg-gray-50">
                <div class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="fas fa-<?php echo match($activity['action']) {
                        'create' => 'plus text-green-500',
                        'update' => 'edit text-blue-500',
                        'delete' => 'trash text-red-500',
                        'login' => 'sign-in-alt text-purple-500',
                        default => 'circle text-gray-400'
                    }; ?>"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm text-gray-800"><?php echo e($activity['description']); ?></p>
                    <p class="text-xs text-gray-500"><?php echo time_ago($activity['created_at']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="p-8 text-center text-gray-500">
                <i class="fas fa-history text-3xl mb-2 text-gray-300"></i>
                <p>No recent activity</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Traffic Chart
const trafficCtx = document.getElementById('trafficChart').getContext('2d');
new Chart(trafficCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [{
            label: 'Page Views',
            data: <?php echo json_encode($chart_data); ?>,
            borderColor: '#C9A86A',
            backgroundColor: 'rgba(201, 168, 106, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

// Sources Chart
const sourcesCtx = document.getElementById('sourcesChart').getContext('2d');
new Chart(sourcesCtx, {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode(array_column($traffic_sources ?? [], 'source')); ?>,
        datasets: [{
            data: <?php echo json_encode(array_column($traffic_sources ?? [], 'visits')); ?>,
            backgroundColor: ['#5C2C35', '#C9A86A', '#00333E', '#3A6E6A', '#D7CBB2', '#1D1D1B']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
