<?php
$page_title = 'Leads';
require_once 'includes/header.php';

$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    try {
        if ($_POST['action'] === 'add') {
            $name = clean_input($_POST['name']);
            $email = clean_input($_POST['email']);
            $phone = clean_input($_POST['phone'] ?? '');
            $subject = clean_input($_POST['subject'] ?? '');
            $message = clean_input($_POST['message'] ?? '');
            $source = clean_input($_POST['source'] ?? 'manual');
            $lead_type = clean_input($_POST['lead_type'] ?? 'general');
            $status = clean_input($_POST['status'] ?? 'new');
            
            if (empty($name) || empty($email)) {
                throw new Exception("Name and email are required");
            }
            
            $stmt = $pdo->prepare("INSERT INTO leads (name, email, phone, subject, message, source, lead_type, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $subject, $message, $source, $lead_type, $status]);
            
            log_activity($_SESSION['admin_id'], 'create', 'lead', $pdo->lastInsertId(), "Created lead: $name");
            $success = "Lead added successfully!";
            
        } elseif ($_POST['action'] === 'update_status') {
            $lead_id = intval($_POST['lead_id']);
            $status = clean_input($_POST['status']);
            
            $stmt = $pdo->prepare("UPDATE leads SET status = ? WHERE id = ?");
            $stmt->execute([$status, $lead_id]);
            
            log_activity($_SESSION['admin_id'], 'update', 'lead', $lead_id, "Updated lead status to $status");
        } elseif ($_POST['action'] === 'delete') {
            $lead_id = intval($_POST['lead_id']);
            $stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
            $stmt->execute([$lead_id]);
            log_activity($_SESSION['admin_id'], 'delete', 'lead', $lead_id, "Deleted lead");
        } elseif ($_POST['action'] === 'add_note') {
            $lead_id = intval($_POST['lead_id']);
            $note = clean_input($_POST['note']);
            $stmt = $pdo->prepare("UPDATE leads SET notes = CONCAT(IFNULL(notes, ''), '\n[', NOW(), '] ', ?) WHERE id = ?");
            $stmt->execute([$note, $lead_id]);
        }
    } catch (Exception $e) {
        error_log("Lead update error: " . $e->getMessage());
        $error = $e->getMessage();
    }
}

// Filters
$filter_status = $_GET['status'] ?? '';
$filter_source = $_GET['source'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$where = [];
$params = [];

if ($filter_status) {
    $where[] = "status = ?";
    $params[] = $filter_status;
}

if ($filter_source) {
    $where[] = "source = ?";
    $params[] = $filter_source;
}

if ($search) {
    $where[] = "(name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$where_clause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

// Get leads
$leads = [];
$stats = ['total' => 0, 'new' => 0, 'contacted' => 0, 'converted' => 0];
if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM leads $where_clause ORDER BY created_at DESC");
        $stmt->execute($params);
        $leads = $stmt->fetchAll();
        
        // Stats
        $stmt = $pdo->query("SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN status = 'new' THEN 1 ELSE 0 END) as new,
            SUM(CASE WHEN status = 'contacted' THEN 1 ELSE 0 END) as contacted,
            SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted
            FROM leads");
        $stats = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Leads fetch error: " . $e->getMessage());
    }
}
// Edit mode
$edit_lead = null;
if (isset($_GET['edit']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_lead = $stmt->fetch();
}
?>

<?php if ($success): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <span><i class="fas fa-check-circle mr-2"></i><?php echo $success; ?></span>
    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <span><i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?></span>
    <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">&times;</button>
</div>
<?php endif; ?>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-primary text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['total'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Total Leads</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-star text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['new'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">New Leads</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-phone text-yellow-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['contacted'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Contacted</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo number_format($stats['converted'] ?? 0); ?></p>
                <p class="text-gray-500 text-sm">Converted</p>
            </div>
        </div>
    </div>
</div>

<!-- Add Lead Button & Form -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">
            <i class="fas fa-user-plus mr-2 text-secondary"></i>
            <?php echo $edit_lead ? 'Edit Lead' : 'Add New Lead'; ?>
        </h3>
        <?php if ($edit_lead): ?>
        <a href="/admin/leads" class="text-gray-500 hover:text-primary transition">
            <i class="fas fa-times mr-1"></i>Cancel
        </a>
        <?php endif; ?>
    </div>
    <div class="p-4">
        <form method="POST" class="grid md:grid-cols-2 gap-4">
            <input type="hidden" name="action" value="add">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name *</label>
                <input type="text" name="name" required value="<?php echo e($edit_lead['name'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                <input type="email" name="email" required value="<?php echo e($edit_lead['email'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <input type="text" name="phone" value="<?php echo e($edit_lead['phone'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Source</label>
                <select name="source" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    <option value="manual" <?php echo ($edit_lead['source'] ?? 'manual') === 'manual' ? 'selected' : ''; ?>>Manual Entry</option>
                    <option value="website" <?php echo ($edit_lead['source'] ?? '') === 'website' ? 'selected' : ''; ?>>Website</option>
                    <option value="contact_form" <?php echo ($edit_lead['source'] ?? '') === 'contact_form' ? 'selected' : ''; ?>>Contact Form</option>
                    <option value="booking" <?php echo ($edit_lead['source'] ?? '') === 'booking' ? 'selected' : ''; ?>>Booking</option>
                    <option value="referral" <?php echo ($edit_lead['source'] ?? '') === 'referral' ? 'selected' : ''; ?>>Referral</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Interest/Type</label>
                <select name="lead_type" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    <option value="general" <?php echo ($edit_lead['lead_type'] ?? 'general') === 'general' ? 'selected' : ''; ?>>General Inquiry</option>
                    <option value="villa" <?php echo ($edit_lead['lead_type'] ?? '') === 'villa' ? 'selected' : ''; ?>>Villa Rental</option>
                    <option value="wine_tour" <?php echo ($edit_lead['lead_type'] ?? '') === 'wine_tour' ? 'selected' : ''; ?>>Wine Tour</option>
                    <option value="wine_dinner" <?php echo ($edit_lead['lead_type'] ?? '') === 'wine_dinner' ? 'selected' : ''; ?>>Wine Dinner</option>
                    <option value="event" <?php echo ($edit_lead['lead_type'] ?? '') === 'event' ? 'selected' : ''; ?>>Event</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    <option value="new" <?php echo ($edit_lead['status'] ?? 'new') === 'new' ? 'selected' : ''; ?>>New</option>
                    <option value="contacted" <?php echo ($edit_lead['status'] ?? '') === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                    <option value="qualified" <?php echo ($edit_lead['status'] ?? '') === 'qualified' ? 'selected' : ''; ?>>Qualified</option>
                    <option value="converted" <?php echo ($edit_lead['status'] ?? '') === 'converted' ? 'selected' : ''; ?>>Converted</option>
                    <option value="lost" <?php echo ($edit_lead['status'] ?? '') === 'lost' ? 'selected' : ''; ?>>Lost</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                <input type="text" name="subject" value="<?php echo e($edit_lead['subject'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                <textarea name="message" rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary"><?php echo e($edit_lead['message'] ?? ''); ?></textarea>
            </div>
            
            <div class="md:col-span-2">
                <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition">
                    <i class="fas fa-save mr-2"></i><?php echo $edit_lead ? 'Update Lead' : 'Add Lead'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
    <div class="p-4 flex flex-wrap items-center gap-4">
        <form method="GET" class="flex flex-wrap items-center gap-4 flex-1">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="<?php echo e($search); ?>" 
                       placeholder="Search by name, email, or phone..."
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <select name="status" class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                <option value="">All Status</option>
                <option value="new" <?php echo $filter_status === 'new' ? 'selected' : ''; ?>>New</option>
                <option value="contacted" <?php echo $filter_status === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                <option value="qualified" <?php echo $filter_status === 'qualified' ? 'selected' : ''; ?>>Qualified</option>
                <option value="converted" <?php echo $filter_status === 'converted' ? 'selected' : ''; ?>>Converted</option>
                <option value="lost" <?php echo $filter_status === 'lost' ? 'selected' : ''; ?>>Lost</option>
            </select>
            
            <select name="source" class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                <option value="">All Sources</option>
                <option value="website" <?php echo $filter_source === 'website' ? 'selected' : ''; ?>>Website</option>
                <option value="contact_form" <?php echo $filter_source === 'contact_form' ? 'selected' : ''; ?>>Contact Form</option>
                <option value="booking" <?php echo $filter_source === 'booking' ? 'selected' : ''; ?>>Booking</option>
                <option value="referral" <?php echo $filter_source === 'referral' ? 'selected' : ''; ?>>Referral</option>
            </select>
            
            <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition">
                <i class="fas fa-search mr-2"></i>Filter
            </button>
            
            <?php if ($search || $filter_status || $filter_source): ?>
            <a href="/admin/leads" class="text-gray-500 hover:text-primary transition">
                <i class="fas fa-times mr-1"></i>Clear
            </a>
            <?php endif; ?>
        </form>
    </div>
</div>

<!-- Leads Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Contact</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Interest</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Source</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($leads)): ?>
                    <?php foreach ($leads as $lead): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-gray-800"><?php echo e($lead['name']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo e($lead['email']); ?></p>
                                <?php if (!empty($lead['phone'])): ?>
                                <p class="text-sm text-gray-500"><?php echo e($lead['phone']); ?></p>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-600"><?php echo e(ucfirst(str_replace('_', ' ', $lead['lead_type'] ?? 'general'))); ?></span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-full">
                                <?php echo ucfirst(str_replace('_', ' ', $lead['source'] ?? 'website')); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <form method="POST" class="inline">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="lead_id" value="<?php echo $lead['id']; ?>">
                                <select name="status" onchange="this.form.submit()" class="text-xs border-0 rounded-full font-medium px-3 py-1 cursor-pointer
                                    <?php 
                                    $status = $lead['status'] ?? 'new';
                                    echo match($status) {
                                        'new' => 'bg-blue-100 text-blue-700',
                                        'contacted' => 'bg-yellow-100 text-yellow-700',
                                        'qualified' => 'bg-purple-100 text-purple-700',
                                        'converted' => 'bg-green-100 text-green-700',
                                        'lost' => 'bg-gray-100 text-gray-600',
                                        default => 'bg-gray-100 text-gray-600'
                                    };
                                    ?>">
                                    <option value="new" <?php echo $status === 'new' ? 'selected' : ''; ?>>New</option>
                                    <option value="contacted" <?php echo $status === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                    <option value="qualified" <?php echo $status === 'qualified' ? 'selected' : ''; ?>>Qualified</option>
                                    <option value="converted" <?php echo $status === 'converted' ? 'selected' : ''; ?>>Converted</option>
                                    <option value="lost" <?php echo $status === 'lost' ? 'selected' : ''; ?>>Lost</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <?php echo time_ago($lead['created_at']); ?>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="mailto:<?php echo e($lead['email']); ?>" class="p-2 text-gray-500 hover:text-primary transition" title="Email">
                                    <i class="fas fa-envelope"></i>
                                </a>
                                <?php if (!empty($lead['phone'])): ?>
                                <a href="tel:<?php echo e($lead['phone']); ?>" class="p-2 text-gray-500 hover:text-green-600 transition" title="Call">
                                    <i class="fas fa-phone"></i>
                                </a>
                                <?php endif; ?>
                                <button onclick="viewLead(<?php echo $lead['id']; ?>)" class="p-2 text-gray-500 hover:text-secondary transition" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form method="POST" class="inline" onsubmit="return confirm('Delete this lead?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="lead_id" value="<?php echo $lead['id']; ?>">
                                    <button type="submit" class="p-2 text-gray-500 hover:text-red-600 transition" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-user-plus text-4xl mb-4 text-gray-300"></i>
                            <p>No leads found</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function viewLead(id) {
    // In production, this would open a modal with full lead details
    alert('Lead details modal - implement with AJAX in production');
}
</script>

<?php require_once 'includes/footer.php'; ?>
