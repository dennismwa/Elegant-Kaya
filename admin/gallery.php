<?php
$page_title = 'Gallery';
require_once 'includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo) {
    try {
        if ($_POST['action'] === 'upload') {
            if (!empty($_FILES['images']['name'][0])) {
                $uploaded_count = 0;
                $category = clean_input($_POST['category']);
                
                foreach ($_FILES['images']['name'] as $key => $name) {
                    if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                        $file = [
                            'name' => $_FILES['images']['name'][$key],
                            'type' => $_FILES['images']['type'][$key],
                            'tmp_name' => $_FILES['images']['tmp_name'][$key],
                            'error' => $_FILES['images']['error'][$key],
                            'size' => $_FILES['images']['size'][$key]
                        ];
                        
                        $uploaded = upload_file($file, 'gallery');
                        if ($uploaded) {
                            $stmt = $pdo->prepare("INSERT INTO gallery (image_path, title, category, is_active) VALUES (?, ?, ?, 1)");
                            $stmt->execute([$uploaded, pathinfo($name, PATHINFO_FILENAME), $category]);
                            $uploaded_count++;
                        }
                    }
                }
                
                log_activity($_SESSION['admin_id'], 'create', 'gallery', 0, "Uploaded $uploaded_count images");
                $success = "$uploaded_count image(s) uploaded successfully!";
            }
        } elseif ($_POST['action'] === 'update') {
            $id = intval($_POST['id']);
            $title = clean_input($_POST['title']);
            $category = clean_input($_POST['category']);
            $alt_text = clean_input($_POST['alt_text']);
            $is_featured = isset($_POST['is_featured']) ? 1 : 0;
            
            $stmt = $pdo->prepare("UPDATE gallery SET title = ?, category = ?, alt_text = ?, is_featured = ? WHERE id = ?");
            $stmt->execute([$title, $category, $alt_text, $is_featured, $id]);
            
            $success = "Image updated successfully!";
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
            $stmt->execute([$id]);
            $image = $stmt->fetch();
            
            if ($image && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $image['image_path'])) {
                unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $image['image_path']);
            }
            
            $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
            $stmt->execute([$id]);
            log_activity($_SESSION['admin_id'], 'delete', 'gallery', $id, "Deleted gallery image");
            $success = "Image deleted successfully!";
        } elseif ($_POST['action'] === 'bulk_delete') {
            $ids = $_POST['selected_ids'] ?? [];
            if (!empty($ids)) {
                foreach ($ids as $id) {
                    $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
                    $stmt->execute([intval($id)]);
                    $image = $stmt->fetch();
                    
                    if ($image && file_exists($_SERVER['DOCUMENT_ROOT'] . '/' . $image['image_path'])) {
                        unlink($_SERVER['DOCUMENT_ROOT'] . '/' . $image['image_path']);
                    }
                }
                
                $placeholders = str_repeat('?,', count($ids) - 1) . '?';
                $stmt = $pdo->prepare("DELETE FROM gallery WHERE id IN ($placeholders)");
                $stmt->execute(array_map('intval', $ids));
                
                $success = count($ids) . " image(s) deleted successfully!";
            }
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Filters
$filter_category = $_GET['category'] ?? '';

// Get gallery images
$images = [];
$categories = [];
if ($pdo) {
    try {
        $where = $filter_category ? "WHERE category = ?" : "";
        $params = $filter_category ? [$filter_category] : [];
        
        $stmt = $pdo->prepare("SELECT * FROM gallery $where ORDER BY is_featured DESC, created_at DESC");
        $stmt->execute($params);
        $images = $stmt->fetchAll();
        
        // Get unique categories
        $stmt = $pdo->query("SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL AND category != '' ORDER BY category");
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        error_log("Gallery fetch error: " . $e->getMessage());
    }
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

<!-- Upload Section -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">
        <i class="fas fa-cloud-upload-alt mr-2 text-secondary"></i>Upload Images
    </h3>
    
    <form method="POST" enctype="multipart/form-data" class="flex flex-wrap items-end gap-4">
        <input type="hidden" name="action" value="upload">
        
        <div class="flex-1 min-w-[250px]">
            <label class="block text-sm font-medium text-gray-700 mb-1">Select Images</label>
            <input type="file" name="images[]" multiple accept="image/*" required
                   class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
        </div>
        
        <div class="w-48">
            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
            <input type="text" name="category" list="categories" placeholder="e.g., Villa, Wine Tour"
                   class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            <datalist id="categories">
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo e($cat); ?>">
                <?php endforeach; ?>
            </datalist>
        </div>
        
        <button type="submit" class="bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition h-[42px]">
            <i class="fas fa-upload mr-2"></i>Upload
        </button>
    </form>
</div>

<!-- Filter & Actions -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <select onchange="window.location.href='?category='+this.value" 
                    class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo e($cat); ?>" <?php echo $filter_category === $cat ? 'selected' : ''; ?>>
                    <?php echo e($cat); ?>
                </option>
                <?php endforeach; ?>
            </select>
            
            <span class="text-gray-500"><?php echo count($images); ?> images</span>
        </div>
        
        <div class="flex items-center gap-2">
            <button onclick="toggleSelectMode()" id="select-btn" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                <i class="fas fa-check-square mr-2"></i>Select
            </button>
            <button onclick="deleteSelected()" id="delete-selected-btn" class="px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition hidden">
                <i class="fas fa-trash mr-2"></i>Delete Selected
            </button>
        </div>
    </div>
</div>

<!-- Gallery Grid -->
<form method="POST" id="gallery-form">
    <input type="hidden" name="action" value="bulk_delete">
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        <?php if (!empty($images)): ?>
            <?php foreach ($images as $image): ?>
            <div class="gallery-item group relative bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Selection Checkbox -->
                <label class="select-checkbox absolute top-2 left-2 z-10 hidden cursor-pointer">
                    <input type="checkbox" name="selected_ids[]" value="<?php echo $image['id']; ?>" 
                           class="w-5 h-5 text-secondary rounded focus:ring-secondary">
                </label>
                
                <!-- Featured Badge -->
                <?php if ($image['is_featured']): ?>
                <span class="absolute top-2 right-2 z-10 px-2 py-1 bg-secondary text-white text-xs rounded-full">
                    <i class="fas fa-star"></i>
                </span>
                <?php endif; ?>
                
                <!-- Image -->
                <div class="aspect-square overflow-hidden">
                    <img src="/<?php echo e($image['image_path']); ?>" alt="<?php echo e($image['alt_text'] ?? $image['title']); ?>" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                </div>
                
                <!-- Overlay -->
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                    <button type="button" onclick="editImage(<?php echo htmlspecialchars(json_encode($image)); ?>)" 
                            class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-700 hover:text-secondary transition">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button type="button" onclick="deleteImage(<?php echo $image['id']; ?>)" 
                            class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-700 hover:text-red-600 transition">
                        <i class="fas fa-trash"></i>
                    </button>
                    <a href="/<?php echo e($image['image_path']); ?>" target="_blank" 
                       class="w-10 h-10 bg-white rounded-full flex items-center justify-center text-gray-700 hover:text-primary transition">
                        <i class="fas fa-expand"></i>
                    </a>
                </div>
                
                <!-- Info -->
                <div class="p-3">
                    <p class="text-sm font-medium text-gray-800 truncate"><?php echo e($image['title'] ?? 'Untitled'); ?></p>
                    <p class="text-xs text-gray-500"><?php echo e($image['category'] ?? 'Uncategorized'); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-span-full bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center text-gray-500">
                <i class="fas fa-images text-4xl mb-4 text-gray-300"></i>
                <p>No images in gallery. Upload your first image!</p>
            </div>
        <?php endif; ?>
    </div>
</form>

<!-- Edit Modal -->
<div id="edit-modal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-semibold text-gray-800">Edit Image</h3>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-id">
            
            <div class="text-center">
                <img id="edit-preview" src="" alt="" class="max-h-48 mx-auto rounded-lg">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                <input type="text" name="title" id="edit-title"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <input type="text" name="category" id="edit-category" list="categories"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alt Text (SEO)</label>
                <input type="text" name="alt_text" id="edit-alt"
                       class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
            </div>
            
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" id="edit-featured" value="1"
                       class="w-4 h-4 text-secondary rounded focus:ring-secondary">
                <span class="text-sm text-gray-700">Featured Image</span>
            </label>
            
            <button type="submit" class="w-full bg-secondary text-white py-2 rounded-lg font-medium hover:bg-primary transition">
                <i class="fas fa-save mr-2"></i>Save Changes
            </button>
        </form>
    </div>
</div>

<!-- Delete Confirmation Form -->
<form method="POST" id="delete-form" class="hidden">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="delete-id">
</form>

<script>
let selectMode = false;

function toggleSelectMode() {
    selectMode = !selectMode;
    document.querySelectorAll('.select-checkbox').forEach(el => {
        el.classList.toggle('hidden', !selectMode);
    });
    document.getElementById('delete-selected-btn').classList.toggle('hidden', !selectMode);
    document.getElementById('select-btn').innerHTML = selectMode 
        ? '<i class="fas fa-times mr-2"></i>Cancel' 
        : '<i class="fas fa-check-square mr-2"></i>Select';
}

function deleteSelected() {
    if (confirm('Delete selected images?')) {
        document.getElementById('gallery-form').submit();
    }
}

function editImage(image) {
    document.getElementById('edit-id').value = image.id;
    document.getElementById('edit-preview').src = '/' + image.image_path;
    document.getElementById('edit-title').value = image.title || '';
    document.getElementById('edit-category').value = image.category || '';
    document.getElementById('edit-alt').value = image.alt_text || '';
    document.getElementById('edit-featured').checked = image.is_featured == 1;
    
    document.getElementById('edit-modal').classList.remove('hidden');
    document.getElementById('edit-modal').classList.add('flex');
}

function closeEditModal() {
    document.getElementById('edit-modal').classList.add('hidden');
    document.getElementById('edit-modal').classList.remove('flex');
}

function deleteImage(id) {
    if (confirm('Delete this image?')) {
        document.getElementById('delete-id').value = id;
        document.getElementById('delete-form').submit();
    }
}

document.getElementById('edit-modal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>

<?php require_once 'includes/footer.php'; ?>
