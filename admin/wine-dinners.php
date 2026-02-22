<?php
$page_title = 'Wine Dinners Management';
require_once 'includes/header.php';

$success_message = '';
$error_message = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    
    if ($action === 'add' || $action === 'edit') {
        $id = $action === 'edit' ? intval($_POST['id']) : null;
        $title = clean_input($_POST['title']);
        $slug = clean_input($_POST['slug']);
        $description = $_POST['description'];
        $event_date = clean_input($_POST['event_date'] ?? '');
        $price_per_person = floatval($_POST['price_per_person']);
        $deposit_percentage = floatval($_POST['deposit_percentage']);
        $max_guests = intval($_POST['max_guests']);
        $menu = $_POST['menu'] ?? '';
        $wine_pairings = $_POST['wine_pairings'] ?? '';
        $images = clean_input($_POST['images'] ?? '');
        $status = clean_input($_POST['status']);
        $sort_order = intval($_POST['sort_order'] ?? 0);
        
        try {
            if ($id) {
                $stmt = $pdo->prepare("UPDATE wine_dinners SET title = ?, slug = ?, description = ?, event_date = ?, price_per_person = ?, deposit_percentage = ?, max_guests = ?, menu = ?, wine_pairings = ?, images = ?, status = ?, sort_order = ? WHERE id = ?");
                $stmt->execute([$title, $slug, $description, $event_date ?: null, $price_per_person, $deposit_percentage, $max_guests, $menu, $wine_pairings, $images, $status, $sort_order, $id]);
                log_activity($_SESSION['admin_id'], 'update_wine_dinner', 'wine_dinners', $id, 'Updated wine dinner');
                $success_message = 'Wine dinner updated successfully!';
            } else {
                $stmt = $pdo->prepare("INSERT INTO wine_dinners (title, slug, description, event_date, price_per_person, deposit_percentage, max_guests, menu, wine_pairings, images, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $description, $event_date ?: null, $price_per_person, $deposit_percentage, $max_guests, $menu, $wine_pairings, $images, $status, $sort_order]);
                $new_id = $pdo->lastInsertId();
                log_activity($_SESSION['admin_id'], 'create_wine_dinner', 'wine_dinners', $new_id, 'Created wine dinner');
                $success_message = 'Wine dinner added successfully!';
            }
        } catch (Exception $e) {
            $error_message = 'Error: ' . $e->getMessage();
        }
    }
    
    if ($action === 'delete') {
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("DELETE FROM wine_dinners WHERE id = ?");
        $stmt->execute([$id]);
        log_activity($_SESSION['admin_id'], 'delete_wine_dinner', 'wine_dinners', $id, 'Deleted wine dinner');
        $success_message = 'Wine dinner deleted successfully!';
    }
    
    if ($action === 'toggle_status') {
        $id = intval($_POST['id']);
        $current_status = $_POST['current_status'];
        $new_status = $current_status === 'active' ? 'inactive' : 'active';
        $stmt = $pdo->prepare("UPDATE wine_dinners SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $id]);
        $success_message = 'Status updated!';
    }
}

// Get wine dinners
$dinners = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM wine_dinners ORDER BY sort_order ASC, event_date DESC, created_at DESC");
        $dinners = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Wine dinners query error: " . $e->getMessage());
    }
}

// Get dinner for editing
$edit_dinner = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $pdo->prepare("SELECT * FROM wine_dinners WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_dinner = $stmt->fetch();
}
?>

<?php if ($success_message): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6">
    <i class="fas fa-check-circle mr-2"></i> <?php echo $success_message; ?>
</div>
<?php endif; ?>

<?php if ($error_message): ?>
<div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6">
    <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error_message; ?>
</div>
<?php endif; ?>

<div class="flex justify-between items-center mb-8">
    <div>
        <p class="text-gray-600">Manage wine dinner experiences</p>
    </div>
    <button onclick="openDinnerModal()" class="bg-primary hover:bg-accent text-white px-6 py-3 rounded-lg font-semibold transition">
        <i class="fas fa-plus mr-2"></i> Add Wine Dinner
    </button>
</div>

<!-- Wine Dinners Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php if (empty($dinners)): ?>
    <div class="col-span-full bg-white rounded-xl shadow-lg p-12 text-center">
        <i class="fas fa-utensils text-4xl text-gray-400 mb-4"></i>
        <p class="text-gray-500 mb-4">No wine dinners added yet</p>
        <button onclick="openDinnerModal()" class="bg-primary hover:bg-accent text-white px-6 py-3 rounded-lg font-semibold transition">
            Add Your First Wine Dinner
        </button>
    </div>
    <?php else: ?>
    <?php foreach ($dinners as $dinner): 
        $images = $dinner['images'] ? explode(',', $dinner['images']) : [];
        $main_image = !empty($images) ? trim($images[0]) : '';
    ?>
    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition">
        <div class="relative aspect-video overflow-hidden">
            <?php if ($main_image): ?>
            <img src="<?php echo e($main_image); ?>" alt="<?php echo e($dinner['title']); ?>" 
                 class="w-full h-full object-cover">
            <?php else: ?>
            <div class="w-full h-full bg-gradient-to-br from-accent to-primary flex items-center justify-center">
                <i class="fas fa-utensils text-white text-4xl"></i>
            </div>
            <?php endif; ?>
            <div class="absolute top-2 right-2">
                <span class="px-3 py-1 rounded-full text-xs font-semibold <?php 
                    echo $dinner['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700'; 
                ?>">
                    <?php echo ucfirst($dinner['status']); ?>
                </span>
            </div>
            <?php if ($dinner['event_date']): ?>
            <div class="absolute bottom-2 left-2">
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/90 text-primary">
                    <i class="fas fa-calendar mr-1"></i> <?php echo date('M d, Y', strtotime($dinner['event_date'])); ?>
                </span>
            </div>
            <?php endif; ?>
        </div>
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e($dinner['title']); ?></h3>
            <div class="flex items-center text-sm text-gray-600 mb-3">
                <i class="fas fa-users mr-2"></i>
                <span>Max <?php echo $dinner['max_guests']; ?> guests</span>
            </div>
            <p class="text-gray-700 mb-4 line-clamp-2"><?php echo e(substr(strip_tags($dinner['description']), 0, 100)); ?>...</p>
            <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                <span class="text-2xl font-bold text-primary">$<?php echo number_format($dinner['price_per_person'], 2); ?><span class="text-sm text-gray-500">/person</span></span>
                <div class="flex gap-2">
                    <a href="?edit=<?php echo $dinner['id']; ?>" class="text-primary hover:text-accent transition" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?php echo $dinner['id']; ?>">
                        <button type="submit" class="text-red-600 hover:text-red-800 transition" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Dinner Modal -->
<div id="dinnerModal" class="fixed inset-0 bg-black/50 z-50 <?php echo $edit_dinner ? 'flex' : 'hidden'; ?> items-center justify-center">
    <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200 sticky top-0 bg-white">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800"><?php echo $edit_dinner ? 'Edit' : 'Add'; ?> Wine Dinner</h3>
                <button onclick="closeDinnerModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <form method="POST" class="p-6">
            <input type="hidden" name="action" value="<?php echo $edit_dinner ? 'edit' : 'add'; ?>">
            <?php if ($edit_dinner): ?>
            <input type="hidden" name="id" value="<?php echo $edit_dinner['id']; ?>">
            <?php endif; ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Title <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="<?php echo e($edit_dinner['title'] ?? ''); ?>" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Slug <span class="text-red-500">*</span></label>
                    <input type="text" name="slug" value="<?php echo e($edit_dinner['slug'] ?? ''); ?>" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"
                           placeholder="wine-dinner-name">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Event Date</label>
                    <input type="date" name="event_date" value="<?php echo $edit_dinner['event_date'] ?? ''; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Price per Person <span class="text-red-500">*</span></label>
                    <input type="number" name="price_per_person" value="<?php echo $edit_dinner['price_per_person'] ?? 0; ?>" step="0.01" min="0" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Deposit %</label>
                    <input type="number" name="deposit_percentage" value="<?php echo $edit_dinner['deposit_percentage'] ?? 30; ?>" step="0.01" min="0" max="100"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Max Guests</label>
                <input type="number" name="max_guests" value="<?php echo $edit_dinner['max_guests'] ?? 20; ?>" min="1"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Description <span class="text-red-500">*</span></label>
                <textarea name="description" rows="6" required
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"><?php echo e($edit_dinner['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Menu</label>
                <textarea name="menu" rows="6"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"
                          placeholder="Course 1: ...&#10;Course 2: ..."><?php echo e($edit_dinner['menu'] ?? ''); ?></textarea>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Wine Pairings</label>
                <textarea name="wine_pairings" rows="6"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"
                          placeholder="Wine 1: ...&#10;Wine 2: ..."><?php echo e($edit_dinner['wine_pairings'] ?? ''); ?></textarea>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Images (comma-separated URLs)</label>
                <input type="text" name="images" value="<?php echo e($edit_dinner['images'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"
                       placeholder="/image1.jpg, /image2.jpg">
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="<?php echo $edit_dinner['sort_order'] ?? 0; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Status</label>
                    <select name="status"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                        <option value="active" <?php echo ($edit_dinner['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="inactive" <?php echo ($edit_dinner['status'] ?? 'active') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
            </div>
            
            <div class="flex gap-3">
                <button type="submit" class="flex-1 bg-primary hover:bg-accent text-white px-6 py-3 rounded-lg font-semibold transition">
                    <i class="fas fa-check mr-2"></i> <?php echo $edit_dinner ? 'Update' : 'Add'; ?> Wine Dinner
                </button>
                <button type="button" onclick="closeDinnerModal()" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openDinnerModal() {
    document.getElementById('dinnerModal').classList.remove('hidden');
    document.getElementById('dinnerModal').classList.add('flex');
}

function closeDinnerModal() {
    document.getElementById('dinnerModal').classList.add('hidden');
    document.getElementById('dinnerModal').classList.remove('flex');
    window.location.href = '/admin/wine-dinners';
}
</script>

<?php require_once 'includes/footer.php'; ?>

