<?php
$page_title = 'Edit Blog Post';
require_once 'includes/header.php';

$post = null;
$post_id = intval($_GET['id'] ?? 0);

if ($post_id) {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$post_id]);
    $post = $stmt->fetch();
    $page_title = $post ? 'Edit: ' . $post['title'] : 'New Post';
} else {
    $page_title = 'New Blog Post';
}

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean_input($_POST['title'] ?? '');
    $slug = clean_input($_POST['slug'] ?? '');
    $content = $_POST['content'] ?? '';
    $excerpt = clean_input($_POST['excerpt'] ?? '');
    $category = clean_input($_POST['category'] ?? '');
    $featured_image = clean_input($_POST['featured_image'] ?? '');
    $meta_title = clean_input($_POST['meta_title'] ?? '');
    $meta_description = clean_input($_POST['meta_description'] ?? '');
    $status = clean_input($_POST['status'] ?? 'draft');
    
    if (empty($title)) {
        $error_message = 'Title is required.';
    } else {
        // Generate slug if empty
        if (empty($slug)) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
        }
        
        try {
            if ($post_id && $post) {
                // Update
                $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, slug = ?, content = ?, excerpt = ?, category = ?, featured_image = ?, meta_title = ?, meta_description = ?, status = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$title, $slug, $content, $excerpt, $category, $featured_image, $meta_title, $meta_description, $status, $post_id]);
                log_activity($_SESSION['admin_id'], 'update_post', 'blog_posts', $post_id, "Updated: $title");
                $success_message = 'Post updated successfully!';
            } else {
                // Create
                $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, content, excerpt, category, featured_image, meta_title, meta_description, status, author_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $content, $excerpt, $category, $featured_image, $meta_title, $meta_description, $status, $_SESSION['admin_id']]);
                $post_id = $pdo->lastInsertId();
                log_activity($_SESSION['admin_id'], 'create_post', 'blog_posts', $post_id, "Created: $title");
                $success_message = 'Post created successfully!';
            }
            
            // Refresh post data
            $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
            $stmt->execute([$post_id]);
            $post = $stmt->fetch();
            
        } catch (Exception $e) {
            error_log("Blog post error: " . $e->getMessage());
            $error_message = 'An error occurred while saving.';
        }
    }
}
?>

<?php if ($success_message): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6">
    <i class="fas fa-check-circle mr-2"></i> <?php echo $success_message; ?>
    <a href="/admin/blog" class="float-right text-green-700 hover:text-green-800">
        <i class="fas fa-arrow-left mr-1"></i> Back to Posts
    </a>
</div>
<?php endif; ?>

<?php if ($error_message): ?>
<div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-lg mb-6">
    <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error_message; ?>
</div>
<?php endif; ?>

<form method="POST">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-lg p-6">
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Title *</label>
                    <input type="text" name="title" value="<?php echo e($post['title'] ?? ''); ?>" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary text-xl"
                           placeholder="Enter post title...">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Slug</label>
                    <div class="flex items-center">
                        <span class="text-gray-500 mr-2">/blog/</span>
                        <input type="text" name="slug" value="<?php echo e($post['slug'] ?? ''); ?>"
                               class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"
                               placeholder="auto-generated-from-title">
                    </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Content</label>
                    <textarea name="content" rows="20"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary resize-none"
                              placeholder="Write your blog post content here..."><?php echo e($post['content'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Excerpt</label>
                    <textarea name="excerpt" rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-primary resize-none"
                              placeholder="Brief summary of the post..."><?php echo e($post['excerpt'] ?? ''); ?></textarea>
                </div>
            </div>
            
            <!-- SEO Settings -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    <i class="fas fa-search mr-2 text-primary"></i> SEO Settings
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Meta Title</label>
                        <input type="text" name="meta_title" value="<?php echo e($post['meta_title'] ?? ''); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary"
                               maxlength="70">
                        <p class="text-xs text-gray-500 mt-1">Recommended: 50-60 characters</p>
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Meta Description</label>
                        <textarea name="meta_description" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary resize-none"
                                  maxlength="160"><?php echo e($post['meta_description'] ?? ''); ?></textarea>
                        <p class="text-xs text-gray-500 mt-1">Recommended: 150-160 characters</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Publish Box -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Publish</h3>
                
                <div class="mb-4">
                    <label class="block text-gray-700 font-medium mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                        <option value="draft" <?php echo ($post['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?php echo ($post['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                    </select>
                </div>
                
                <?php if ($post): ?>
                <div class="text-sm text-gray-500 mb-4">
                    <p>Created: <?php echo date('M d, Y H:i', strtotime($post['created_at'])); ?></p>
                    <?php if ($post['updated_at']): ?>
                    <p>Updated: <?php echo date('M d, Y H:i', strtotime($post['updated_at'])); ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-primary hover:bg-accent text-white py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-save mr-2"></i> <?php echo $post ? 'Update' : 'Publish'; ?>
                    </button>
                    <?php if ($post): ?>
                    <a href="/blog/<?php echo $post['slug']; ?>" target="_blank" class="bg-gray-200 hover:bg-gray-300 px-4 py-3 rounded-lg transition" title="Preview">
                        <i class="fas fa-eye"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Category -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Category</h3>
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                    <option value="">Select category</option>
                    <option value="Travel" <?php echo ($post['category'] ?? '') === 'Travel' ? 'selected' : ''; ?>>Travel</option>
                    <option value="Wine" <?php echo ($post['category'] ?? '') === 'Wine' ? 'selected' : ''; ?>>Wine</option>
                    <option value="Weddings" <?php echo ($post['category'] ?? '') === 'Weddings' ? 'selected' : ''; ?>>Weddings</option>
                    <option value="Lifestyle" <?php echo ($post['category'] ?? '') === 'Lifestyle' ? 'selected' : ''; ?>>Lifestyle</option>
                    <option value="Tips" <?php echo ($post['category'] ?? '') === 'Tips' ? 'selected' : ''; ?>>Tips</option>
                </select>
            </div>
            
            <!-- Featured Image -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Featured Image</h3>
                <input type="text" name="featured_image" value="<?php echo e($post['featured_image'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary mb-2"
                       placeholder="/IMG_4284.jpg">
                <p class="text-xs text-gray-500">Enter image path (e.g., /IMG_4284.jpg)</p>
                
                <?php if (!empty($post['featured_image'])): ?>
                <img src="<?php echo e($post['featured_image']); ?>" alt="Featured" class="mt-4 rounded-lg w-full h-40 object-cover">
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>

