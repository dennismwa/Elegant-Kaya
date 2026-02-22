<?php
$page_title = 'Wine Tours';
require_once 'includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    try {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $data = [
                'title' => clean_input($_POST['title']),
                'slug' => generate_slug($_POST['title']),
                'destination' => clean_input($_POST['destination']),
                'description' => clean_input($_POST['description']),
                'duration' => clean_input($_POST['duration']),
                'price' => floatval($_POST['price']),
                'max_guests' => intval($_POST['max_guests']),
                'highlights' => clean_input($_POST['highlights']),
                'inclusions' => clean_input($_POST['inclusions']),
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0
            ];
            
            // Handle image upload
            if (!empty($_FILES['image']['name'])) {
                $uploaded = upload_file($_FILES['image'], 'tours');
                if ($uploaded) {
                    $data['image'] = $uploaded;
                }
            }
            
            if ($_POST['action'] === 'add') {
                $fields = implode(', ', array_keys($data));
                $placeholders = ':' . implode(', :', array_keys($data));
                $stmt = $pdo->prepare("INSERT INTO wine_tours ($fields) VALUES ($placeholders)");
                $stmt->execute($data);
                log_activity($_SESSION['admin_id'], 'create', 'wine_tour', $pdo->lastInsertId(), "Created wine tour: {$data['title']}");
                $success = "Tour added successfully!";
            } else {
                $id = intval($_POST['id']);
                $set = implode(' = ?, ', array_keys($data)) . ' = ?';
                $values = array_values($data);
                $values[] = $id;
                $stmt = $pdo->prepare("UPDATE wine_tours SET $set WHERE id = ?");
                $stmt->execute($values);
                log_activity($_SESSION['admin_id'], 'update', 'wine_tour', $id, "Updated wine tour: {$data['title']}");
                $success = "Tour updated successfully!";
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM wine_tours WHERE id = ?");
            $stmt->execute([$id]);
            log_activity($_SESSION['admin_id'], 'delete', 'wine_tour', $id, "Deleted wine tour");
            $success = "Tour deleted successfully!";
        } elseif ($_POST['action'] === 'toggle') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("UPDATE wine_tours SET is_active = NOT is_active WHERE id = ?");
            $stmt->execute([$id]);
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get tours
$tours = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM wine_tours ORDER BY created_at DESC");
        $tours = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Tours fetch error: " . $e->getMessage());
    }
}

// Edit mode
$edit_tour = null;
if (isset($_GET['edit']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM wine_tours WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_tour = $stmt->fetch();
}
?>

<?php if (isset($success)): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <span><i class="fas fa-check-circle mr-2"></i><?php echo $success; ?></span>
    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900">&times;</button>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
    <span><i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?></span>
    <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">&times;</button>
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Tour Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">
                <i class="fas fa-<?php echo $edit_tour ? 'edit' : 'plus'; ?> mr-2 text-secondary"></i>
                <?php echo $edit_tour ? 'Edit Tour' : 'Add New Tour'; ?>
            </h3>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_tour ? 'edit' : 'add'; ?>">
                <?php if ($edit_tour): ?>
                <input type="hidden" name="id" value="<?php echo $edit_tour['id']; ?>">
                <?php endif; ?>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                    <input type="text" name="title" required value="<?php echo e($edit_tour['title'] ?? ''); ?>"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Destination *</label>
                    <input type="text" name="destination" required value="<?php echo e($edit_tour['destination'] ?? ''); ?>"
                           placeholder="e.g., South Africa, Kenya"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="4"
                              class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary"><?php echo e($edit_tour['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Duration</label>
                        <input type="text" name="duration" value="<?php echo e($edit_tour['duration'] ?? ''); ?>"
                               placeholder="e.g., 7 days"
                               class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price (USD)</label>
                        <input type="number" name="price" step="0.01" value="<?php echo e($edit_tour['price'] ?? ''); ?>"
                               class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Max Guests</label>
                    <input type="number" name="max_guests" value="<?php echo e($edit_tour['max_guests'] ?? 12); ?>"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Highlights</label>
                    <textarea name="highlights" rows="3" placeholder="One highlight per line"
                              class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary"><?php echo e($edit_tour['highlights'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Inclusions</label>
                    <textarea name="inclusions" rows="3" placeholder="One inclusion per line"
                              class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary"><?php echo e($edit_tour['inclusions'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                    <input type="file" name="image" accept="image/*"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    <?php if (!empty($edit_tour['image'])): ?>
                    <p class="text-xs text-gray-500 mt-1">Current: <?php echo e($edit_tour['image']); ?></p>
                    <?php endif; ?>
                </div>
                
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" 
                               <?php echo ($edit_tour['is_active'] ?? 1) ? 'checked' : ''; ?>
                               class="w-4 h-4 text-secondary rounded focus:ring-secondary">
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1"
                               <?php echo ($edit_tour['is_featured'] ?? 0) ? 'checked' : ''; ?>
                               class="w-4 h-4 text-secondary rounded focus:ring-secondary">
                        <span class="text-sm text-gray-700">Featured</span>
                    </label>
                </div>
                
                <div class="flex gap-2 pt-4">
                    <button type="submit" class="flex-1 bg-secondary text-white py-2 rounded-lg font-medium hover:bg-primary transition">
                        <i class="fas fa-save mr-2"></i><?php echo $edit_tour ? 'Update' : 'Add Tour'; ?>
                    </button>
                    <?php if ($edit_tour): ?>
                    <a href="/admin/tours" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Cancel
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Tours List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-800">All Wine Tours (<?php echo count($tours); ?>)</h3>
            </div>
            
            <div class="divide-y divide-gray-100">
                <?php if (!empty($tours)): ?>
                    <?php foreach ($tours as $tour): ?>
                    <div class="p-4 hover:bg-gray-50 transition">
                        <div class="flex gap-4">
                            <?php if (!empty($tour['image'])): ?>
                            <img src="/<?php echo e($tour['image']); ?>" alt="" class="w-24 h-24 object-cover rounded-lg">
                            <?php else: ?>
                            <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-wine-glass text-gray-400 text-2xl"></i>
                            </div>
                            <?php endif; ?>
                            
                            <div class="flex-1">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-800"><?php echo e($tour['title']); ?></h4>
                                        <p class="text-sm text-gray-500 flex items-center gap-2">
                                            <i class="fas fa-map-marker-alt"></i><?php echo e($tour['destination']); ?>
                                            <span class="text-gray-300">|</span>
                                            <i class="fas fa-clock"></i><?php echo e($tour['duration']); ?>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <?php if ($tour['is_featured']): ?>
                                        <span class="px-2 py-1 bg-secondary/10 text-secondary text-xs rounded-full font-medium">Featured</span>
                                        <?php endif; ?>
                                        <span class="px-2 py-1 text-xs rounded-full font-medium <?php echo $tour['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'; ?>">
                                            <?php echo $tour['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <p class="text-sm text-gray-600 mt-2 line-clamp-2"><?php echo e($tour['description']); ?></p>
                                
                                <div class="flex items-center justify-between mt-3">
                                    <p class="font-semibold text-primary"><?php echo format_price($tour['price']); ?></p>
                                    <div class="flex items-center gap-2">
                                        <a href="/admin/tours?edit=<?php echo $tour['id']; ?>" 
                                           class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition">
                                            <i class="fas fa-edit mr-1"></i>Edit
                                        </a>
                                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this tour?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo $tour['id']; ?>">
                                            <button type="submit" class="px-3 py-1 text-sm bg-red-50 text-red-600 rounded hover:bg-red-100 transition">
                                                <i class="fas fa-trash mr-1"></i>Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-12 text-center text-gray-500">
                        <i class="fas fa-wine-glass-alt text-4xl mb-4 text-gray-300"></i>
                        <p>No wine tours yet. Add your first tour!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

