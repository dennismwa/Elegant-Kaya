<?php
$page_title = 'Villa Packages';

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
            $name = clean_input($_POST['name']);
            $slug = !empty($_POST['slug']) ? clean_input($_POST['slug']) : generate_slug($name);
            
            // Handle image upload
            $images = '';
            if (!empty($_FILES['images']['name']) && $_FILES['images']['error'] === UPLOAD_ERR_OK) {
                $uploaded = upload_file($_FILES['images'], 'villas');
                if ($uploaded) {
                    $images = $uploaded;
                }
            } elseif (!empty($_POST['existing_images'])) {
                $images = $_POST['existing_images'];
            }
            
            if ($_POST['action'] === 'add') {
                $stmt = $pdo->prepare("INSERT INTO villas (name, slug, season_type, description, features, bedrooms, bathrooms, max_guests, price_per_night, deposit_percentage, amenities, images, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $name,
                    $slug,
                    clean_input($_POST['season_type'] ?? 'low'),
                    clean_input($_POST['description'] ?? ''),
                    clean_input($_POST['features'] ?? ''),
                    intval($_POST['bedrooms'] ?? 3),
                    intval($_POST['bathrooms'] ?? 3),
                    intval($_POST['max_guests'] ?? 6),
                    floatval($_POST['price_per_night'] ?? 0),
                    floatval($_POST['deposit_percentage'] ?? 30),
                    clean_input($_POST['amenities'] ?? ''),
                    $images,
                    isset($_POST['status']) ? 'active' : 'inactive',
                    intval($_POST['sort_order'] ?? 0)
                ]);
                log_activity($_SESSION['admin_id'], 'create', 'villa', $pdo->lastInsertId(), "Created villa package: {$name}");
                $_SESSION['success_message'] = "Villa package added successfully!";
            } else {
                $id = intval($_POST['id']);
                $stmt = $pdo->prepare("UPDATE villas SET name = ?, slug = ?, season_type = ?, description = ?, features = ?, bedrooms = ?, bathrooms = ?, max_guests = ?, price_per_night = ?, deposit_percentage = ?, amenities = ?, images = ?, status = ?, sort_order = ? WHERE id = ?");
                $stmt->execute([
                    $name,
                    $slug,
                    clean_input($_POST['season_type'] ?? 'low'),
                    clean_input($_POST['description'] ?? ''),
                    clean_input($_POST['features'] ?? ''),
                    intval($_POST['bedrooms'] ?? 3),
                    intval($_POST['bathrooms'] ?? 3),
                    intval($_POST['max_guests'] ?? 6),
                    floatval($_POST['price_per_night'] ?? 0),
                    floatval($_POST['deposit_percentage'] ?? 30),
                    clean_input($_POST['amenities'] ?? ''),
                    $images,
                    isset($_POST['status']) ? 'active' : 'inactive',
                    intval($_POST['sort_order'] ?? 0),
                    $id
                ]);
                log_activity($_SESSION['admin_id'], 'update', 'villa', $id, "Updated villa package: {$name}");
                $_SESSION['success_message'] = "Villa package updated successfully!";
            }
            header("Location: /admin/villas");
            exit;
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM villas WHERE id = ?");
            $stmt->execute([$id]);
            log_activity($_SESSION['admin_id'], 'delete', 'villa', $id, "Deleted villa package");
            $_SESSION['success_message'] = "Villa package deleted successfully!";
            header("Location: /admin/villas");
            exit;
        } elseif ($_POST['action'] === 'toggle_status') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("UPDATE villas SET status = IF(status = 'active', 'inactive', 'active') WHERE id = ?");
            $stmt->execute([$id]);
            $_SESSION['success_message'] = "Villa status updated!";
            header("Location: /admin/villas");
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

// Get villas
$villas = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM villas ORDER BY sort_order ASC, created_at DESC");
        $villas = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Villas fetch error: " . $e->getMessage());
    }
}

// Edit mode
$edit_villa = null;
if (isset($_GET['edit']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM villas WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_villa = $stmt->fetch();
}

// Show add form
$show_form = isset($_GET['add']) || $edit_villa;
?>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Villa Packages</h1>
        <p class="text-gray-500 mt-1">Manage your seasonal villa packages and pricing</p>
    </div>
    <?php if (!$show_form): ?>
    <a href="/admin/villas?add=1" class="inline-flex items-center gap-2 bg-secondary hover:bg-primary text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-lg shadow-secondary/30">
        <i class="fas fa-plus"></i>
        <span>Add Villa Package</span>
    </a>
    <?php endif; ?>
</div>

<?php if (isset($success)): ?>
<div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center justify-between">
    <span class="flex items-center gap-2"><i class="fas fa-check-circle"></i><?php echo $success; ?></span>
    <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900 text-xl">&times;</button>
</div>
<?php endif; ?>

<?php if (isset($error)): ?>
<div class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6 flex items-center justify-between">
    <span class="flex items-center gap-2"><i class="fas fa-exclamation-circle"></i><?php echo $error; ?></span>
    <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900 text-xl">&times;</button>
</div>
<?php endif; ?>

<?php if ($show_form): ?>
<!-- Add/Edit Form -->
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 mb-8">
    <div class="flex items-center justify-between mb-8">
        <h3 class="text-xl font-bold text-gray-800">
            <i class="fas fa-<?php echo $edit_villa ? 'edit' : 'plus-circle'; ?> mr-2 text-secondary"></i>
            <?php echo $edit_villa ? 'Edit Villa Package' : 'Add New Villa Package'; ?>
        </h3>
        <a href="/admin/villas" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-times text-xl"></i>
        </a>
    </div>
    
    <form method="POST" enctype="multipart/form-data" class="space-y-6">
        <input type="hidden" name="action" value="<?php echo $edit_villa ? 'edit' : 'add'; ?>">
        <?php if ($edit_villa): ?>
        <input type="hidden" name="id" value="<?php echo $edit_villa['id']; ?>">
        <input type="hidden" name="existing_images" value="<?php echo e($edit_villa['images'] ?? ''); ?>">
        <?php endif; ?>
        
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Package Name *</label>
                    <input type="text" name="name" required value="<?php echo e($edit_villa['name'] ?? ''); ?>"
                           placeholder="e.g., High Season Package"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Season Type *</label>
                    <select name="season_type" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                        <option value="low" <?php echo ($edit_villa['season_type'] ?? '') === 'low' ? 'selected' : ''; ?>>Low Season (April - June, November)</option>
                        <option value="high" <?php echo ($edit_villa['season_type'] ?? '') === 'high' ? 'selected' : ''; ?>>High Season (July - October, Dec - March)</option>
                        <option value="peak" <?php echo ($edit_villa['season_type'] ?? '') === 'peak' ? 'selected' : ''; ?>>Peak Season (Dec 20 - Jan 5)</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Features/Tagline</label>
                    <input type="text" name="features" value="<?php echo e($edit_villa['features'] ?? ''); ?>"
                           placeholder="Brief tagline for the package"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Description</label>
                    <textarea name="description" rows="4" placeholder="Detailed description of the package"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition"><?php echo e($edit_villa['description'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Amenities</label>
                    <textarea name="amenities" rows="3" placeholder="One amenity per line (e.g., Private Pool, WiFi, etc.)"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition"><?php echo e($edit_villa['amenities'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <!-- Right Column -->
            <div class="space-y-6">
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Bedrooms</label>
                        <input type="number" name="bedrooms" min="1" value="<?php echo e($edit_villa['bedrooms'] ?? 3); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Bathrooms</label>
                        <input type="number" name="bathrooms" min="1" value="<?php echo e($edit_villa['bathrooms'] ?? 3); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Max Guests</label>
                        <input type="number" name="max_guests" min="1" value="<?php echo e($edit_villa['max_guests'] ?? 6); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Price/Night (USD) *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">$</span>
                            <input type="number" name="price_per_night" step="0.01" required value="<?php echo e($edit_villa['price_per_night'] ?? ''); ?>"
                                   class="w-full pl-8 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deposit %</label>
                        <div class="relative">
                            <input type="number" name="deposit_percentage" step="0.01" value="<?php echo e($edit_villa['deposit_percentage'] ?? 30); ?>"
                                   class="w-full pr-8 pl-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">%</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Sort Order</label>
                    <input type="number" name="sort_order" value="<?php echo e($edit_villa['sort_order'] ?? 0); ?>"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition">
                    <p class="text-xs text-gray-500 mt-1">Lower numbers appear first</p>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Package Image</label>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-secondary transition cursor-pointer" onclick="document.getElementById('images').click()">
                        <input type="file" name="images" id="images" accept="image/*" class="hidden" onchange="previewImage(this)">
                        <div id="image-preview" class="<?php echo !empty($edit_villa['images']) ? '' : 'hidden'; ?>">
                            <?php if (!empty($edit_villa['images'])): ?>
                            <img src="/<?php echo e($edit_villa['images']); ?>" alt="" class="w-32 h-32 object-cover rounded-lg mx-auto mb-2">
                            <?php endif; ?>
                        </div>
                        <div id="image-placeholder" class="<?php echo !empty($edit_villa['images']) ? 'hidden' : ''; ?>">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-300 mb-2"></i>
                            <p class="text-sm text-gray-500">Click to upload image</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-4 pt-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="status" value="1" 
                               <?php echo ($edit_villa['status'] ?? 'active') === 'active' ? 'checked' : ''; ?>
                               class="w-5 h-5 text-secondary rounded focus:ring-secondary">
                        <span class="text-gray-700 font-medium">Active (visible on website)</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="flex gap-4 pt-6 border-t border-gray-100">
            <button type="submit" class="flex-1 sm:flex-none bg-secondary hover:bg-primary text-white px-8 py-3 rounded-xl font-semibold transition-all shadow-lg">
                <i class="fas fa-save mr-2"></i><?php echo $edit_villa ? 'Update Package' : 'Add Package'; ?>
            </button>
            <a href="/admin/villas" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('image-placeholder');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" alt="" class="w-32 h-32 object-cover rounded-lg mx-auto mb-2">';
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php endif; ?>

<!-- Villas List -->
<div class="space-y-6">
    <?php if (!empty($villas)): ?>
        <!-- Stats Bar -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-xl p-4 border border-gray-100">
                <div class="text-2xl font-bold text-primary"><?php echo count($villas); ?></div>
                <div class="text-sm text-gray-500">Total Packages</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100">
                <div class="text-2xl font-bold text-green-600"><?php echo count(array_filter($villas, fn($v) => $v['status'] === 'active')); ?></div>
                <div class="text-sm text-gray-500">Active</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100">
                <div class="text-2xl font-bold text-secondary"><?php 
                    $prices = array_column($villas, 'price_per_night');
                    echo '$' . number_format(min($prices ?: [0])); 
                ?></div>
                <div class="text-sm text-gray-500">Lowest Price</div>
            </div>
            <div class="bg-white rounded-xl p-4 border border-gray-100">
                <div class="text-2xl font-bold text-secondary"><?php 
                    echo '$' . number_format(max($prices ?: [0])); 
                ?></div>
                <div class="text-sm text-gray-500">Highest Price</div>
            </div>
        </div>
        
        <!-- Villa Cards -->
        <?php foreach ($villas as $villa): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow">
            <div class="flex flex-col lg:flex-row">
                <!-- Image -->
                <div class="relative lg:w-72 h-56 lg:h-auto flex-shrink-0">
                    <?php if (!empty($villa['images'])): ?>
                    <img src="/<?php echo e($villa['images']); ?>" alt="<?php echo e($villa['name']); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-primary/10 to-secondary/10 flex items-center justify-center">
                        <i class="fas fa-home text-primary/30 text-5xl"></i>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Season Badge -->
                    <div class="absolute top-4 left-4">
                        <?php 
                        $season_colors = [
                            'low' => 'bg-green-500',
                            'high' => 'bg-secondary',
                            'peak' => 'bg-primary'
                        ];
                        $season_labels = [
                            'low' => 'Low Season',
                            'high' => 'High Season',
                            'peak' => 'Peak Season'
                        ];
                        ?>
                        <span class="<?php echo $season_colors[$villa['season_type']] ?? 'bg-gray-500'; ?> text-white px-3 py-1.5 rounded-full text-xs font-semibold shadow-lg">
                            <?php echo $season_labels[$villa['season_type']] ?? 'Unknown'; ?>
                        </span>
                    </div>
                    
                    <!-- Status Badge -->
                    <div class="absolute top-4 right-4">
                        <span class="<?php echo $villa['status'] === 'active' ? 'bg-green-500' : 'bg-gray-400'; ?> text-white w-3 h-3 rounded-full inline-block"></span>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="flex-1 p-6 lg:p-8">
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-1"><?php echo e($villa['name']); ?></h3>
                            <?php if (!empty($villa['features'])): ?>
                            <p class="text-gray-500"><?php echo e($villa['features']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold text-primary"><?php echo format_price($villa['price_per_night']); ?></div>
                            <div class="text-sm text-gray-500">per night</div>
                        </div>
                    </div>
                    
                    <!-- Details Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                        <div class="flex items-center gap-3 text-gray-600">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="fas fa-bed text-primary"></i>
                            </div>
                            <div>
                                <div class="font-semibold"><?php echo $villa['bedrooms']; ?></div>
                                <div class="text-xs text-gray-400">Bedrooms</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-gray-600">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="fas fa-bath text-primary"></i>
                            </div>
                            <div>
                                <div class="font-semibold"><?php echo $villa['bathrooms']; ?></div>
                                <div class="text-xs text-gray-400">Bathrooms</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-gray-600">
                            <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-primary"></i>
                            </div>
                            <div>
                                <div class="font-semibold"><?php echo $villa['max_guests']; ?></div>
                                <div class="text-xs text-gray-400">Max Guests</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-gray-600">
                            <div class="w-10 h-10 bg-secondary/10 rounded-lg flex items-center justify-center">
                                <i class="fas fa-percentage text-secondary"></i>
                            </div>
                            <div>
                                <div class="font-semibold"><?php echo $villa['deposit_percentage']; ?>%</div>
                                <div class="text-xs text-gray-400">Deposit</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <?php if (!empty($villa['description'])): ?>
                    <p class="text-gray-600 text-sm mb-6 line-clamp-2"><?php echo e($villa['description']); ?></p>
                    <?php endif; ?>
                    
                    <!-- Actions -->
                    <div class="flex flex-wrap items-center gap-3 pt-4 border-t border-gray-100">
                        <a href="/admin/villas?edit=<?php echo $villa['id']; ?>" 
                           class="inline-flex items-center gap-2 px-4 py-2 bg-primary/10 text-primary rounded-lg hover:bg-primary hover:text-white transition font-medium">
                            <i class="fas fa-edit"></i>
                            <span>Edit</span>
                        </a>
                        
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="toggle_status">
                            <input type="hidden" name="id" value="<?php echo $villa['id']; ?>">
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 <?php echo $villa['status'] === 'active' ? 'bg-yellow-50 text-yellow-700 hover:bg-yellow-100' : 'bg-green-50 text-green-700 hover:bg-green-100'; ?> rounded-lg transition font-medium">
                                <i class="fas fa-<?php echo $villa['status'] === 'active' ? 'eye-slash' : 'eye'; ?>"></i>
                                <span><?php echo $villa['status'] === 'active' ? 'Deactivate' : 'Activate'; ?></span>
                            </button>
                        </form>
                        
                        <a href="/checkout?package=<?php echo e($villa['slug']); ?>" target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                            <i class="fas fa-external-link-alt"></i>
                            <span>Preview</span>
                        </a>
                        
                        <form method="POST" class="inline ml-auto" onsubmit="return confirm('Are you sure you want to delete this villa package? This action cannot be undone.');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $villa['id']; ?>">
                            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-medium">
                                <i class="fas fa-trash"></i>
                                <span>Delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
            <div class="w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-home text-primary text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">No Villa Packages Yet</h3>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">Get started by adding your first villa package. You can create different packages for low, high, and peak seasons.</p>
            <a href="/admin/villas?add=1" class="inline-flex items-center gap-2 bg-secondary hover:bg-primary text-white px-8 py-4 rounded-xl font-semibold transition-all shadow-lg shadow-secondary/30">
                <i class="fas fa-plus"></i>
                <span>Add Your First Villa Package</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
