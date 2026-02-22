<?php
$page_title = 'Wine Dinners';

// Include config and functions first (without HTML output)
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: /admin/login.php');
    exit;
}

// Handle form submissions BEFORE any HTML output
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    try {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $title = clean_input($_POST['title']);
            $slug = !empty($_POST['slug']) ? clean_input($_POST['slug']) : generate_slug($title);
            
            // Handle image upload
            $images = '';
            if (!empty($_FILES['images']['name']) && $_FILES['images']['error'] === UPLOAD_ERR_OK) {
                $uploaded = upload_file($_FILES['images'], 'dinners');
                if ($uploaded) {
                    $images = $uploaded;
                }
            } elseif (!empty($_POST['existing_images'])) {
                $images = $_POST['existing_images'];
            }
            
            if ($_POST['action'] === 'add') {
                $stmt = $pdo->prepare("INSERT INTO wine_dinners (title, slug, description, event_date, price_per_person, deposit_percentage, max_guests, menu, wine_pairings, images, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $title,
                    $slug,
                    clean_input($_POST['description'] ?? ''),
                    !empty($_POST['event_date']) ? $_POST['event_date'] : null,
                    floatval($_POST['price_per_person'] ?? 0),
                    floatval($_POST['deposit_percentage'] ?? 30),
                    intval($_POST['max_guests'] ?? 20),
                    clean_input($_POST['menu'] ?? ''),
                    clean_input($_POST['wine_pairings'] ?? ''),
                    $images,
                    $_POST['status'] ?? 'active',
                    intval($_POST['sort_order'] ?? 0)
                ]);
                log_activity($_SESSION['admin_id'], 'create', 'wine_dinner', $pdo->lastInsertId(), "Created wine dinner: {$title}");
                $_SESSION['success_message'] = "Wine dinner added successfully!";
            } else {
                $id = intval($_POST['id']);
                $stmt = $pdo->prepare("UPDATE wine_dinners SET title = ?, slug = ?, description = ?, event_date = ?, price_per_person = ?, deposit_percentage = ?, max_guests = ?, menu = ?, wine_pairings = ?, images = ?, status = ?, sort_order = ? WHERE id = ?");
                $stmt->execute([
                    $title,
                    $slug,
                    clean_input($_POST['description'] ?? ''),
                    !empty($_POST['event_date']) ? $_POST['event_date'] : null,
                    floatval($_POST['price_per_person'] ?? 0),
                    floatval($_POST['deposit_percentage'] ?? 30),
                    intval($_POST['max_guests'] ?? 20),
                    clean_input($_POST['menu'] ?? ''),
                    clean_input($_POST['wine_pairings'] ?? ''),
                    $images,
                    $_POST['status'] ?? 'active',
                    intval($_POST['sort_order'] ?? 0),
                    $id
                ]);
                log_activity($_SESSION['admin_id'], 'update', 'wine_dinner', $id, "Updated wine dinner: {$title}");
                $_SESSION['success_message'] = "Wine dinner updated successfully!";
            }
            header("Location: /admin/dinners");
            exit;
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM wine_dinners WHERE id = ?");
            $stmt->execute([$id]);
            log_activity($_SESSION['admin_id'], 'delete', 'wine_dinner', $id, "Deleted wine dinner");
            $_SESSION['success_message'] = "Wine dinner deleted successfully!";
            header("Location: /admin/dinners");
            exit;
        } elseif ($_POST['action'] === 'toggle_status') {
            $id = intval($_POST['id']);
            $new_status = $_POST['new_status'];
            $stmt = $pdo->prepare("UPDATE wine_dinners SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $id]);
            $_SESSION['success_message'] = "Status updated successfully!";
            header("Location: /admin/dinners");
            exit;
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Now include the header (which outputs HTML)
require_once 'includes/header.php';

// Check for session messages
if (isset($_SESSION['success_message'])) {
    $success = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

// Get dinners
$dinners = [];
$stats = ['total' => 0, 'active' => 0, 'upcoming' => 0];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM wine_dinners ORDER BY sort_order ASC, created_at DESC");
        $dinners = $stmt->fetchAll();
        
        $stats['total'] = count($dinners);
        foreach ($dinners as $dinner) {
            if ($dinner['status'] === 'active') $stats['active']++;
            if (!empty($dinner['event_date']) && strtotime($dinner['event_date']) >= strtotime('today')) {
                $stats['upcoming']++;
            }
        }
    } catch (Exception $e) {
        error_log("Dinners fetch error: " . $e->getMessage());
    }
}

// Edit mode
$edit_dinner = null;
if (isset($_GET['edit']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM wine_dinners WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_dinner = $stmt->fetch();
}

$show_form = isset($_GET['add']) || $edit_dinner;
?>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Wine Dinners</h1>
        <p class="text-gray-500 mt-1">Manage your exclusive wine dinner experiences</p>
    </div>
    <?php if (!$show_form): ?>
    <a href="/admin/dinners?add=1" class="inline-flex items-center justify-center gap-2 bg-secondary hover:bg-primary text-white px-5 py-2.5 rounded-lg font-medium transition-all shadow-lg shadow-secondary/25">
        <i class="fas fa-plus"></i>
        <span>Add Wine Dinner</span>
    </a>
    <?php endif; ?>
</div>

<!-- Alerts -->
<?php if (isset($success)): ?>
<div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl mb-6 flex items-center justify-between animate-fade-in">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center">
            <i class="fas fa-check text-emerald-600"></i>
        </div>
        <span class="font-medium"><?php echo $success; ?></span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 p-1">
        <i class="fas fa-times"></i>
    </button>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl mb-6 flex items-center justify-between">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
            <i class="fas fa-exclamation-circle text-red-600"></i>
        </div>
        <span class="font-medium"><?php echo $error; ?></span>
    </div>
    <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 p-1">
        <i class="fas fa-times"></i>
    </button>
</div>
<?php endif; ?>

<?php if ($show_form): ?>
<!-- Add/Edit Form -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
    <div class="bg-gradient-to-r from-primary to-accent px-6 py-4">
        <h2 class="text-lg font-semibold text-white flex items-center gap-2">
            <i class="fas fa-<?php echo $edit_dinner ? 'edit' : 'plus-circle'; ?>"></i>
            <?php echo $edit_dinner ? 'Edit Wine Dinner' : 'Add New Wine Dinner'; ?>
        </h2>
    </div>
    
    <form method="POST" enctype="multipart/form-data" class="p-6">
        <input type="hidden" name="action" value="<?php echo $edit_dinner ? 'edit' : 'add'; ?>">
        <?php if ($edit_dinner): ?>
        <input type="hidden" name="id" value="<?php echo $edit_dinner['id']; ?>">
        <input type="hidden" name="existing_images" value="<?php echo e($edit_dinner['images'] ?? ''); ?>">
        <?php endif; ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Dinner Title *</label>
                        <input type="text" name="title" required value="<?php echo e($edit_dinner['title'] ?? ''); ?>"
                               placeholder="e.g., Italian Wine Journey"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Slug</label>
                        <input type="text" name="slug" value="<?php echo e($edit_dinner['slug'] ?? ''); ?>"
                               placeholder="auto-generated-from-title"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                        <p class="text-xs text-gray-400 mt-1">Leave empty to auto-generate</p>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                    <textarea name="description" rows="3" placeholder="Describe this wine dinner experience..."
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition"><?php echo e($edit_dinner['description'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Menu Details</label>
                    <textarea name="menu" rows="5" placeholder="Describe the courses and menu items (one per line)..."
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition font-mono text-sm"><?php echo e($edit_dinner['menu'] ?? ''); ?></textarea>
                    <p class="text-xs text-gray-400 mt-1">Enter each course on a new line</p>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Wine Pairings</label>
                    <textarea name="wine_pairings" rows="4" placeholder="List the wines paired with each course (one per line)..."
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition font-mono text-sm"><?php echo e($edit_dinner['wine_pairings'] ?? ''); ?></textarea>
                    <p class="text-xs text-gray-400 mt-1">Enter each wine on a new line</p>
                </div>
            </div>
            
            <!-- Right Column - Settings -->
            <div class="space-y-6">
                <!-- Image Upload -->
                <div class="bg-gray-50 rounded-xl p-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Featured Image</label>
                    <?php if (!empty($edit_dinner['images'])): ?>
                    <div class="mb-3 relative group">
                        <img src="/<?php echo e($edit_dinner['images']); ?>" alt="" class="w-full h-40 object-cover rounded-lg">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center">
                            <span class="text-white text-sm">Upload new to replace</span>
                        </div>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="images" accept="image/*"
                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20 cursor-pointer">
                </div>
                
                <!-- Pricing & Capacity -->
                <div class="bg-gray-50 rounded-xl p-5 space-y-4">
                    <h4 class="font-semibold text-gray-700 flex items-center gap-2">
                        <i class="fas fa-dollar-sign text-secondary"></i>
                        Pricing & Capacity
                    </h4>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Price per Person (USD) *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                            <input type="number" name="price_per_person" step="0.01" required
                                   value="<?php echo e($edit_dinner['price_per_person'] ?? ''); ?>"
                                   class="w-full pl-8 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Deposit Percentage</label>
                        <div class="relative">
                            <input type="number" name="deposit_percentage" step="0.01" min="0" max="100"
                                   value="<?php echo e($edit_dinner['deposit_percentage'] ?? 30); ?>"
                                   class="w-full pr-8 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">%</span>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Max Guests</label>
                        <input type="number" name="max_guests" min="1"
                               value="<?php echo e($edit_dinner['max_guests'] ?? 20); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                    </div>
                </div>
                
                <!-- Event Date -->
                <div class="bg-gray-50 rounded-xl p-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-alt text-secondary mr-1"></i>
                        Event Date (Optional)
                    </label>
                    <input type="date" name="event_date" value="<?php echo e($edit_dinner['event_date'] ?? ''); ?>"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                    <p class="text-xs text-gray-400 mt-1">Leave empty for recurring dinners</p>
                </div>
                
                <!-- Status & Order -->
                <div class="bg-gray-50 rounded-xl p-5 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition bg-white">
                            <option value="active" <?php echo ($edit_dinner['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($edit_dinner['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Sort Order</label>
                        <input type="number" name="sort_order" value="<?php echo e($edit_dinner['sort_order'] ?? 0); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition">
                        <p class="text-xs text-gray-400 mt-1">Lower numbers appear first</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-gray-100">
            <a href="/admin/dinners" class="px-6 py-2.5 text-gray-600 hover:text-gray-800 font-medium transition">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center gap-2 bg-secondary hover:bg-primary text-white px-6 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-secondary/25">
                <i class="fas fa-save"></i>
                <?php echo $edit_dinner ? 'Update Wine Dinner' : 'Add Wine Dinner'; ?>
            </button>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-utensils text-primary text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900"><?php echo $stats['total']; ?></p>
                <p class="text-sm text-gray-500">Total Dinners</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-check-circle text-emerald-600 text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900"><?php echo $stats['active']; ?></p>
                <p class="text-sm text-gray-500">Active</p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-5 border border-gray-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center">
                <i class="fas fa-calendar-check text-secondary text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900"><?php echo $stats['upcoming']; ?></p>
                <p class="text-sm text-gray-500">Upcoming Events</p>
            </div>
        </div>
    </div>
</div>

<!-- Dinners List -->
<?php if (!empty($dinners)): ?>
<div class="grid gap-6">
    <?php foreach ($dinners as $dinner): ?>
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300">
        <div class="flex flex-col lg:flex-row">
            <!-- Image -->
            <div class="lg:w-72 flex-shrink-0">
                <?php if (!empty($dinner['images'])): ?>
                <img src="/<?php echo e($dinner['images']); ?>" alt="<?php echo e($dinner['title']); ?>" 
                     class="w-full h-56 lg:h-full object-cover">
                <?php else: ?>
                <div class="w-full h-56 lg:h-full bg-gradient-to-br from-primary/10 via-secondary/10 to-accent/10 flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-utensils text-4xl text-primary/30 mb-2"></i>
                        <p class="text-sm text-gray-400">No image</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Content -->
            <div class="flex-1 p-6">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-4">
                    <div>
                        <div class="flex items-center gap-3 mb-2">
                            <h3 class="text-xl font-bold text-gray-900"><?php echo e($dinner['title']); ?></h3>
                            <span class="px-2.5 py-1 text-xs font-semibold rounded-full <?php echo $dinner['status'] === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600'; ?>">
                                <?php echo ucfirst($dinner['status']); ?>
                            </span>
                        </div>
                        <p class="text-gray-500 text-sm flex flex-wrap items-center gap-x-4 gap-y-1">
                            <span><i class="fas fa-users mr-1 text-secondary"></i>Up to <?php echo $dinner['max_guests']; ?> guests</span>
                            <?php if (!empty($dinner['event_date'])): ?>
                            <span><i class="fas fa-calendar mr-1 text-secondary"></i><?php echo date('M d, Y', strtotime($dinner['event_date'])); ?></span>
                            <?php else: ?>
                            <span><i class="fas fa-sync-alt mr-1 text-secondary"></i>Recurring</span>
                            <?php endif; ?>
                            <span><i class="fas fa-percentage mr-1 text-secondary"></i><?php echo $dinner['deposit_percentage']; ?>% deposit</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold text-primary"><?php echo format_price($dinner['price_per_person']); ?></p>
                        <p class="text-xs text-gray-500 uppercase tracking-wide">per person</p>
                    </div>
                </div>
                
                <?php if (!empty($dinner['description'])): ?>
                <p class="text-gray-600 text-sm mb-4 line-clamp-2"><?php echo e($dinner['description']); ?></p>
                <?php endif; ?>
                
                <!-- Wine Pairings Preview -->
                <?php if (!empty($dinner['wine_pairings'])): ?>
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Wine Pairings</p>
                    <div class="flex flex-wrap gap-2">
                        <?php 
                        $wines = array_filter(array_map('trim', explode("\n", $dinner['wine_pairings'])));
                        foreach (array_slice($wines, 0, 4) as $wine): 
                        ?>
                        <span class="px-3 py-1 bg-primary/5 text-primary text-xs rounded-full font-medium">
                            <i class="fas fa-wine-glass-alt mr-1 text-secondary"></i><?php echo e($wine); ?>
                        </span>
                        <?php endforeach; ?>
                        <?php if (count($wines) > 4): ?>
                        <span class="px-3 py-1 bg-gray-100 text-gray-500 text-xs rounded-full">
                            +<?php echo count($wines) - 4; ?> more
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Actions -->
                <div class="flex flex-wrap items-center gap-2 pt-4 border-t border-gray-100">
                    <a href="/admin/dinners?edit=<?php echo $dinner['id']; ?>" 
                       class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>
                    
                    <form method="POST" class="inline">
                        <input type="hidden" name="action" value="toggle_status">
                        <input type="hidden" name="id" value="<?php echo $dinner['id']; ?>">
                        <input type="hidden" name="new_status" value="<?php echo $dinner['status'] === 'active' ? 'inactive' : 'active'; ?>">
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 <?php echo $dinner['status'] === 'active' ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'; ?> rounded-lg transition text-sm font-medium">
                            <i class="fas fa-<?php echo $dinner['status'] === 'active' ? 'pause' : 'play'; ?>"></i>
                            <?php echo $dinner['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>
                        </button>
                    </form>
                    
                    <a href="/wine-dinners" target="_blank" 
                       class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition text-sm font-medium">
                        <i class="fas fa-external-link-alt"></i>
                        View
                    </a>
                    
                    <form method="POST" class="inline ml-auto" onsubmit="return confirm('Are you sure you want to delete this wine dinner? This action cannot be undone.');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $dinner['id']; ?>">
                        <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition text-sm font-medium">
                            <i class="fas fa-trash"></i>
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<!-- Empty State -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
    <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-secondary/10 rounded-full flex items-center justify-center mx-auto mb-6">
        <i class="fas fa-utensils text-3xl text-primary"></i>
    </div>
    <h3 class="text-xl font-bold text-gray-900 mb-2">No Wine Dinners Yet</h3>
    <p class="text-gray-500 mb-6 max-w-md mx-auto">Create your first wine dinner experience to start offering exclusive culinary events to your guests.</p>
    <a href="/admin/dinners?add=1" class="inline-flex items-center gap-2 bg-secondary hover:bg-primary text-white px-6 py-3 rounded-xl font-medium transition-all shadow-lg shadow-secondary/25">
        <i class="fas fa-plus"></i>
        Add Your First Wine Dinner
    </a>
</div>
<?php endif; ?>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
</style>

<?php require_once 'includes/footer.php'; ?>
