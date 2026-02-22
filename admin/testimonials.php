<?php
$page_title = 'Testimonials';
require_once 'includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    try {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $data = [
                'author_name' => clean_input($_POST['author_name']),
                'author_title' => clean_input($_POST['author_title']),
                'content' => clean_input($_POST['content']),
                'rating' => intval($_POST['rating']),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            
            // Handle image upload
            if (!empty($_FILES['author_image']['name'])) {
                $uploaded = upload_file($_FILES['author_image'], 'testimonials');
                if ($uploaded) {
                    $data['author_image'] = $uploaded;
                }
            }
            
            if ($_POST['action'] === 'add') {
                $fields = implode(', ', array_keys($data));
                $placeholders = ':' . implode(', :', array_keys($data));
                $stmt = $pdo->prepare("INSERT INTO testimonials ($fields) VALUES ($placeholders)");
                $stmt->execute($data);
                log_activity($_SESSION['admin_id'], 'create', 'testimonial', $pdo->lastInsertId(), "Created testimonial from {$data['author_name']}");
                $success = "Testimonial added successfully!";
            } else {
                $id = intval($_POST['id']);
                $set = implode(' = ?, ', array_keys($data)) . ' = ?';
                $values = array_values($data);
                $values[] = $id;
                $stmt = $pdo->prepare("UPDATE testimonials SET $set WHERE id = ?");
                $stmt->execute($values);
                log_activity($_SESSION['admin_id'], 'update', 'testimonial', $id, "Updated testimonial from {$data['author_name']}");
                $success = "Testimonial updated successfully!";
            }
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM testimonials WHERE id = ?");
            $stmt->execute([$id]);
            log_activity($_SESSION['admin_id'], 'delete', 'testimonial', $id, "Deleted testimonial");
            $success = "Testimonial deleted successfully!";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get testimonials
$testimonials = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY is_featured DESC, created_at DESC");
        $testimonials = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Testimonials fetch error: " . $e->getMessage());
    }
}

// Edit mode
$edit_testimonial = null;
if (isset($_GET['edit']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM testimonials WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_testimonial = $stmt->fetch();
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
    <!-- Testimonial Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">
                <i class="fas fa-<?php echo $edit_testimonial ? 'edit' : 'plus'; ?> mr-2 text-secondary"></i>
                <?php echo $edit_testimonial ? 'Edit Testimonial' : 'Add New Testimonial'; ?>
            </h3>
            
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_testimonial ? 'edit' : 'add'; ?>">
                <?php if ($edit_testimonial): ?>
                <input type="hidden" name="id" value="<?php echo $edit_testimonial['id']; ?>">
                <?php endif; ?>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Author Name *</label>
                    <input type="text" name="author_name" required value="<?php echo e($edit_testimonial['author_name'] ?? ''); ?>"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Author Title/Location</label>
                    <input type="text" name="author_title" value="<?php echo e($edit_testimonial['author_title'] ?? ''); ?>"
                           placeholder="e.g., Nairobi, Kenya"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Testimonial *</label>
                    <textarea name="content" rows="4" required
                              class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary"><?php echo e($edit_testimonial['content'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rating</label>
                    <select name="rating" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option value="<?php echo $i; ?>" <?php echo ($edit_testimonial['rating'] ?? 5) == $i ? 'selected' : ''; ?>>
                            <?php echo str_repeat('★', $i) . str_repeat('☆', 5 - $i); ?> (<?php echo $i; ?>)
                        </option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Author Photo</label>
                    <input type="file" name="author_image" accept="image/*"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    <?php if (!empty($edit_testimonial['author_image'])): ?>
                    <img src="/<?php echo e($edit_testimonial['author_image']); ?>" alt="" class="mt-2 w-16 h-16 object-cover rounded-full">
                    <?php endif; ?>
                </div>
                
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" 
                               <?php echo ($edit_testimonial['is_active'] ?? 1) ? 'checked' : ''; ?>
                               class="w-4 h-4 text-secondary rounded focus:ring-secondary">
                        <span class="text-sm text-gray-700">Active</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1"
                               <?php echo ($edit_testimonial['is_featured'] ?? 0) ? 'checked' : ''; ?>
                               class="w-4 h-4 text-secondary rounded focus:ring-secondary">
                        <span class="text-sm text-gray-700">Featured</span>
                    </label>
                </div>
                
                <div class="flex gap-2 pt-4">
                    <button type="submit" class="flex-1 bg-secondary text-white py-2 rounded-lg font-medium hover:bg-primary transition">
                        <i class="fas fa-save mr-2"></i><?php echo $edit_testimonial ? 'Update' : 'Add'; ?>
                    </button>
                    <?php if ($edit_testimonial): ?>
                    <a href="/admin/testimonials" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Cancel
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Testimonials List -->
    <div class="lg:col-span-2">
        <div class="grid gap-4">
            <?php if (!empty($testimonials)): ?>
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <div class="flex gap-4">
                        <?php if (!empty($testimonial['author_image'])): ?>
                        <img src="/<?php echo e($testimonial['author_image']); ?>" alt="" class="w-16 h-16 object-cover rounded-full flex-shrink-0">
                        <?php else: ?>
                        <div class="w-16 h-16 bg-primary/10 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-primary text-xl font-bold"><?php echo strtoupper(substr($testimonial['author_name'], 0, 1)); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h4 class="font-semibold text-gray-800"><?php echo e($testimonial['author_name']); ?></h4>
                                    <p class="text-sm text-gray-500"><?php echo e($testimonial['author_title']); ?></p>
                                    <div class="text-secondary mt-1">
                                        <?php echo str_repeat('★', $testimonial['rating']); ?><span class="text-gray-300"><?php echo str_repeat('★', 5 - $testimonial['rating']); ?></span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <?php if ($testimonial['is_featured']): ?>
                                    <span class="px-2 py-1 bg-secondary/10 text-secondary text-xs rounded-full font-medium">Featured</span>
                                    <?php endif; ?>
                                    <span class="px-2 py-1 text-xs rounded-full font-medium <?php echo $testimonial['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'; ?>">
                                        <?php echo $testimonial['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <p class="text-gray-600 mt-3 italic">"<?php echo e($testimonial['content']); ?>"</p>
                            
                            <div class="flex items-center gap-2 mt-4">
                                <a href="/admin/testimonials?edit=<?php echo $testimonial['id']; ?>" 
                                   class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded hover:bg-gray-200 transition">
                                    <i class="fas fa-edit mr-1"></i>Edit
                                </a>
                                <form method="POST" class="inline" onsubmit="return confirm('Delete this testimonial?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $testimonial['id']; ?>">
                                    <button type="submit" class="px-3 py-1 text-sm bg-red-50 text-red-600 rounded hover:bg-red-100 transition">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center text-gray-500">
                    <i class="fas fa-quote-left text-4xl mb-4 text-gray-300"></i>
                    <p>No testimonials yet. Add your first testimonial!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
