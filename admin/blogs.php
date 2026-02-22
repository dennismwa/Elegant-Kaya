<?php
$page_title = 'Blog Posts';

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
            $featured_image = '';
            if (!empty($_FILES['featured_image']['name']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                $uploaded = upload_file($_FILES['featured_image'], 'blog');
                if ($uploaded) {
                    $featured_image = $uploaded;
                }
            } elseif (!empty($_POST['existing_image'])) {
                $featured_image = $_POST['existing_image'];
            }
            
            if ($_POST['action'] === 'add') {
                $stmt = $pdo->prepare("INSERT INTO blog_posts (title, slug, excerpt, content, category, tags, meta_title, meta_description, status, author_id, featured_image, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $title,
                    $slug,
                    clean_input($_POST['excerpt'] ?? ''),
                    $_POST['content'] ?? '', // Allow HTML
                    clean_input($_POST['category'] ?? ''),
                    clean_input($_POST['tags'] ?? ''),
                    clean_input($_POST['meta_title'] ?? ''),
                    clean_input($_POST['meta_description'] ?? ''),
                    clean_input($_POST['status'] ?? 'draft'),
                    $_SESSION['admin_id'],
                    $featured_image,
                    !empty($_POST['published_at']) ? $_POST['published_at'] : date('Y-m-d H:i:s')
                ]);
                log_activity($_SESSION['admin_id'], 'create', 'blog_post', $pdo->lastInsertId(), "Created blog post: {$title}");
                $_SESSION['success_message'] = "Blog post added successfully!";
            } else {
                $id = intval($_POST['id']);
                $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, slug = ?, excerpt = ?, content = ?, category = ?, tags = ?, meta_title = ?, meta_description = ?, status = ?, featured_image = ?, published_at = ? WHERE id = ?");
                $stmt->execute([
                    $title,
                    $slug,
                    clean_input($_POST['excerpt'] ?? ''),
                    $_POST['content'] ?? '',
                    clean_input($_POST['category'] ?? ''),
                    clean_input($_POST['tags'] ?? ''),
                    clean_input($_POST['meta_title'] ?? ''),
                    clean_input($_POST['meta_description'] ?? ''),
                    clean_input($_POST['status'] ?? 'draft'),
                    $featured_image,
                    !empty($_POST['published_at']) ? $_POST['published_at'] : date('Y-m-d H:i:s'),
                    $id
                ]);
                log_activity($_SESSION['admin_id'], 'update', 'blog_post', $id, "Updated blog post: {$title}");
                $_SESSION['success_message'] = "Blog post updated successfully!";
            }
            header("Location: /admin/blogs");
            exit;
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
            $stmt->execute([$id]);
            log_activity($_SESSION['admin_id'], 'delete', 'blog_post', $id, "Deleted blog post");
            $_SESSION['success_message'] = "Blog post deleted successfully!";
            header("Location: /admin/blogs");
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

// Get posts
$posts = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT bp.*, a.full_name as author_name FROM blog_posts bp LEFT JOIN admins a ON bp.author_id = a.id ORDER BY bp.created_at DESC");
        $posts = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Posts fetch error: " . $e->getMessage());
    }
}

// Edit mode
$edit_post = null;
if (isset($_GET['edit']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_post = $stmt->fetch();
}

$show_form = isset($_GET['new']) || $edit_post;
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

<?php if ($show_form): ?>
<!-- Blog Post Form -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-800">
            <i class="fas fa-<?php echo $edit_post ? 'edit' : 'plus'; ?> mr-2 text-secondary"></i>
            <?php echo $edit_post ? 'Edit Blog Post' : 'Create New Post'; ?>
        </h3>
        <a href="/admin/blogs" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-times"></i>
        </a>
    </div>
    
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="<?php echo $edit_post ? 'edit' : 'add'; ?>">
        <?php if ($edit_post): ?>
        <input type="hidden" name="id" value="<?php echo $edit_post['id']; ?>">
        <input type="hidden" name="existing_image" value="<?php echo e($edit_post['featured_image'] ?? ''); ?>">
        <?php endif; ?>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                    <input type="text" name="title" required value="<?php echo e($edit_post['title'] ?? ''); ?>"
                           class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary text-lg">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
                    <textarea name="excerpt" rows="2"
                              class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary"><?php echo e($edit_post['excerpt'] ?? ''); ?></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                    <textarea name="content" rows="15" id="content"
                              class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary font-mono text-sm"><?php echo e($edit_post['content'] ?? ''); ?></textarea>
                    <p class="text-xs text-gray-500 mt-1">HTML is allowed for formatting.</p>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Meta Title</label>
                        <input type="text" name="meta_title" value="<?php echo e($edit_post['meta_title'] ?? ''); ?>"
                               class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Meta Description</label>
                        <input type="text" name="meta_description" value="<?php echo e($edit_post['meta_description'] ?? ''); ?>"
                               class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    </div>
                </div>
            </div>
            
            <div class="space-y-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-700 mb-4">Publish Settings</h4>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                                <option value="draft" <?php echo ($edit_post['status'] ?? 'draft') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo ($edit_post['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Publish Date</label>
                            <input type="datetime-local" name="published_at" 
                                   value="<?php echo $edit_post['published_at'] ?? date('Y-m-d\TH:i'); ?>"
                                   class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <input type="text" name="category" value="<?php echo e($edit_post['category'] ?? ''); ?>"
                           placeholder="e.g., Travel, Wine, Lifestyle"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tags</label>
                    <input type="text" name="tags" value="<?php echo e($edit_post['tags'] ?? ''); ?>"
                           placeholder="Comma separated"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                    <input type="file" name="featured_image" accept="image/*"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                    <?php if (!empty($edit_post['featured_image'])): ?>
                    <img src="/<?php echo e($edit_post['featured_image']); ?>" alt="" class="mt-2 w-full h-32 object-cover rounded-lg">
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="w-full bg-secondary text-white py-3 rounded-lg font-medium hover:bg-primary transition">
                    <i class="fas fa-save mr-2"></i><?php echo $edit_post ? 'Update Post' : 'Publish Post'; ?>
                </button>
            </div>
        </div>
    </form>
</div>
<?php else: ?>
<!-- Posts List Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-gray-500"><?php echo count($posts); ?> posts total</p>
    </div>
    <a href="/admin/blogs?new=1" class="bg-secondary text-white px-6 py-2 rounded-lg font-medium hover:bg-primary transition">
        <i class="fas fa-plus mr-2"></i>New Post
    </a>
</div>
<?php endif; ?>

<!-- Posts Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Post</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Author</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Views</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <?php if (!empty($post['featured_image'])): ?>
                                <img src="/<?php echo e($post['featured_image']); ?>" alt="" class="w-12 h-12 object-cover rounded-lg">
                                <?php else: ?>
                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <p class="font-medium text-gray-800 line-clamp-1"><?php echo e($post['title']); ?></p>
                                    <p class="text-xs text-gray-500">/blog/<?php echo e($post['slug']); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-gray-100 text-gray-700 text-xs rounded-full"><?php echo e($post['category'] ?: 'Uncategorized'); ?></span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?php echo e($post['author_name'] ?? 'Unknown'); ?></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full font-medium <?php echo $post['status'] === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                                <?php echo ucfirst($post['status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?php echo number_format($post['views'] ?? 0); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-600"><?php echo date('M d, Y', strtotime($post['created_at'])); ?></td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="/blog/<?php echo e($post['slug']); ?>" target="_blank" class="p-2 text-gray-500 hover:text-primary transition" title="View">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                                <a href="/admin/blogs?edit=<?php echo $post['id']; ?>" class="p-2 text-gray-500 hover:text-secondary transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this post?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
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
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-newspaper text-4xl mb-4 text-gray-300"></i>
                            <p>No blog posts yet.</p>
                            <a href="/admin/blogs?new=1" class="text-secondary hover:underline mt-2 inline-block">Create your first post</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

