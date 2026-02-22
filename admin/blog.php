<?php
$page_title = 'Blog Management';
require_once 'includes/header.php';

$success_message = '';
$error_message = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'delete') {
        $id = intval($_POST['id']);
        $stmt = $pdo->prepare("DELETE FROM blog_posts WHERE id = ?");
        $stmt->execute([$id]);
        log_activity($_SESSION['admin_id'], 'delete_post', 'blog_posts', $id, 'Deleted blog post');
        $success_message = 'Post deleted successfully!';
    }
    
    if ($action === 'update_status') {
        $id = intval($_POST['id']);
        $status = clean_input($_POST['status']);
        $stmt = $pdo->prepare("UPDATE blog_posts SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        $success_message = 'Post status updated!';
    }
}

// Get posts
$stmt = $pdo->query("SELECT * FROM blog_posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>

<?php if ($success_message): ?>
<div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-lg mb-6">
    <i class="fas fa-check-circle mr-2"></i> <?php echo $success_message; ?>
</div>
<?php endif; ?>

<div class="flex justify-between items-center mb-8">
    <div>
        <p class="text-gray-600">Manage your blog posts and articles</p>
    </div>
    <a href="/admin/blog-edit" class="bg-primary hover:bg-accent text-white px-6 py-3 rounded-lg font-semibold transition">
        <i class="fas fa-plus mr-2"></i> New Post
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Title</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Category</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Views</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($posts)): ?>
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-file-alt text-4xl mb-4"></i>
                        <p>No blog posts yet</p>
                        <a href="/admin/blog-edit" class="text-primary hover:text-secondary mt-2 inline-block">Create your first post</a>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($posts as $post): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <?php if ($post['featured_image']): ?>
                            <img src="<?php echo e($post['featured_image']); ?>" alt="" class="w-12 h-12 object-cover rounded mr-4">
                            <?php endif; ?>
                            <div>
                                <p class="font-medium text-gray-800"><?php echo e($post['title']); ?></p>
                                <p class="text-sm text-gray-500">/blog/<?php echo e($post['slug']); ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                            <?php echo e($post['category'] ?? 'Uncategorized'); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                            <select name="status" onchange="this.form.submit()"
                                    class="text-xs px-2 py-1 rounded-full border-0 cursor-pointer
                                    <?php echo $post['status'] === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'; ?>">
                                <option value="draft" <?php echo $post['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                                <option value="published" <?php echo $post['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                            </select>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        <?php echo number_format($post['views'] ?? 0); ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                    </td>
                    <td class="px-6 py-4">
                        <a href="/admin/blog-edit?id=<?php echo $post['id']; ?>" class="text-primary hover:text-secondary mr-3" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="/blog/<?php echo $post['slug']; ?>" target="_blank" class="text-gray-600 hover:text-primary mr-3" title="View">
                            <i class="fas fa-external-link-alt"></i>
                        </a>
                        <form method="POST" class="inline" onsubmit="return confirm('Delete this post?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $post['id']; ?>">
                            <button type="submit" class="text-red-600 hover:text-red-700" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

