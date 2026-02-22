<?php
$page_title = 'Newsletter Subscribers';
require_once 'includes/header.php';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    try {
        if ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM newsletter_subscribers WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Subscriber removed successfully!";
        } elseif ($_POST['action'] === 'export') {
            // Export to CSV
            $stmt = $pdo->query("SELECT email, subscribed_at, is_active FROM newsletter_subscribers ORDER BY subscribed_at DESC");
            $subscribers = $stmt->fetchAll();
            
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="subscribers-' . date('Y-m-d') . '.csv"');
            
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Email', 'Subscribed Date', 'Status']);
            
            foreach ($subscribers as $sub) {
                fputcsv($output, [
                    $sub['email'],
                    $sub['subscribed_at'],
                    $sub['is_active'] ? 'Active' : 'Unsubscribed'
                ]);
            }
            
            fclose($output);
            exit;
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get subscribers
$subscribers = [];
$stats = ['total' => 0, 'active' => 0, 'this_month' => 0];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC");
        $subscribers = $stmt->fetchAll();
        
        $stmt = $pdo->query("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active,
            SUM(CASE WHEN MONTH(subscribed_at) = MONTH(CURRENT_DATE()) AND YEAR(subscribed_at) = YEAR(CURRENT_DATE()) THEN 1 ELSE 0 END) as this_month
            FROM newsletter_subscribers");
        $stats = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Subscribers fetch error: " . $e->getMessage());
    }
}
?>

<?php if (isset($success)): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <span><i class="fas fa-check-circle mr-2"></i><?php echo $success; ?></span>
    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-primary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['total'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Total Subscribers</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['active'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Active Subscribers</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-plus text-secondary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['this_month'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">This Month</p>
            </div>
        </div>
    </div>
</div>

<!-- Actions -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <div class="flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">All Subscribers</h3>
        <form method="POST">
            <input type="hidden" name="action" value="export">
            <button type="submit" class="px-4 py-2 bg-secondary text-white rounded-lg hover:bg-primary transition">
                <i class="fas fa-download mr-2"></i>Export CSV
            </button>
        </form>
    </div>
</div>

<!-- Subscribers Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Email</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Subscribed</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($subscribers)): ?>
                    <?php foreach ($subscribers as $subscriber): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                                    <i class="fas fa-envelope text-primary"></i>
                                </div>
                                <span class="font-medium text-gray-800"><?php echo e($subscriber['email']); ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            <?php echo date('M d, Y', strtotime($subscriber['subscribed_at'])); ?>
                            <p class="text-xs text-gray-400"><?php echo time_ago($subscriber['subscribed_at']); ?></p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full font-medium <?php echo $subscriber['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'; ?>">
                                <?php echo $subscriber['is_active'] ? 'Active' : 'Unsubscribed'; ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="mailto:<?php echo e($subscriber['email']); ?>" class="p-2 text-gray-500 hover:text-primary transition" title="Send Email">
                                    <i class="fas fa-paper-plane"></i>
                                </a>
                                <form method="POST" class="inline" onsubmit="return confirm('Remove this subscriber?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $subscriber['id']; ?>">
                                    <button type="submit" class="p-2 text-gray-500 hover:text-red-600 transition" title="Remove">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-envelope-open text-4xl mb-4 text-gray-300"></i>
                            <p>No subscribers yet</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
