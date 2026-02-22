<?php
$page_title = 'Admin Users';
require_once 'includes/header.php';

$success_message = '';
$error_message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $username = clean_input($_POST['username'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $full_name = clean_input($_POST['full_name'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = clean_input($_POST['role'] ?? 'editor');
        
        if (empty($username) || empty($email) || empty($password)) {
            $error_message = 'Please fill in all required fields.';
        } else {
            // Check if username/email exists
            $stmt = $pdo->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error_message = 'Username or email already exists.';
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO admins (username, email, full_name, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$username, $email, $full_name, $hashed, $role]);
                log_activity($_SESSION['admin_id'], 'create_admin', 'admins', $pdo->lastInsertId(), "Created admin: $username");
                $success_message = 'Admin user created successfully!';
            }
        }
    }
    
    if ($action === 'update_status') {
        $admin_id = intval($_POST['admin_id']);
        $status = clean_input($_POST['status']);
        
        if ($admin_id == $_SESSION['admin_id']) {
            $error_message = 'You cannot change your own status.';
        } else {
            $stmt = $pdo->prepare("UPDATE admins SET status = ? WHERE id = ?");
            $stmt->execute([$status, $admin_id]);
            log_activity($_SESSION['admin_id'], 'update_admin_status', 'admins', $admin_id, "Changed status to $status");
            $success_message = 'Admin status updated!';
        }
    }
    
    if ($action === 'delete') {
        $admin_id = intval($_POST['admin_id']);
        
        if ($admin_id == $_SESSION['admin_id']) {
            $error_message = 'You cannot delete your own account.';
        } else {
            $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
            $stmt->execute([$admin_id]);
            log_activity($_SESSION['admin_id'], 'delete_admin', 'admins', $admin_id, "Deleted admin");
            $success_message = 'Admin deleted successfully!';
        }
    }
}

// Get all admins
$stmt = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC");
$admins = $stmt->fetchAll();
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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Admin List -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800">All Admin Users</h3>
            </div>
            
            <div class="divide-y divide-gray-200">
                <?php foreach ($admins as $admin): ?>
                <div class="p-6 flex items-center justify-between hover:bg-gray-50">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center text-xl font-bold mr-4">
                            <?php echo strtoupper(substr($admin['full_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800"><?php echo e($admin['full_name']); ?></p>
                            <p class="text-sm text-gray-500">@<?php echo e($admin['username']); ?> • <?php echo e($admin['email']); ?></p>
                            <div class="flex items-center mt-1 text-xs">
                                <span class="px-2 py-0.5 rounded-full <?php echo $admin['role'] === 'super_admin' ? 'bg-purple-100 text-purple-700' : ($admin['role'] === 'admin' ? 'bg-blue-100 text-blue-700' : 'bg-gray-100 text-gray-700'); ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $admin['role'])); ?>
                                </span>
                                <span class="mx-2">•</span>
                                <span class="<?php echo $admin['status'] === 'active' ? 'text-green-600' : 'text-red-600'; ?>">
                                    <?php echo ucfirst($admin['status']); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                    <div class="flex items-center space-x-2">
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                            <select name="status" onchange="this.form.submit()" class="text-sm px-3 py-1 border border-gray-300 rounded-lg">
                                <option value="active" <?php echo $admin['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $admin['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </form>
                        
                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this admin?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="admin_id" value="<?php echo $admin['id']; ?>">
                            <button type="submit" class="text-red-600 hover:text-red-700 p-2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                    <?php else: ?>
                    <span class="text-sm text-gray-500 italic">Current user</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <!-- Add New Admin -->
    <div>
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-6">Add New Admin</h3>
            
            <form method="POST">
                <input type="hidden" name="action" value="create">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Full Name *</label>
                        <input type="text" name="full_name" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Username *</label>
                        <input type="text" name="username" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Email *</label>
                        <input type="email" name="email" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Password *</label>
                        <input type="password" name="password" required minlength="8"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Role</label>
                        <select name="role" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary">
                            <option value="editor">Editor</option>
                            <option value="admin">Admin</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                </div>
                
                <button type="submit" class="w-full mt-6 bg-primary hover:bg-accent text-white py-3 rounded-lg font-semibold transition">
                    <i class="fas fa-user-plus mr-2"></i> Create Admin
                </button>
            </form>
        </div>
        
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Role Permissions</h3>
            <div class="space-y-4 text-sm">
                <div>
                    <p class="font-semibold text-purple-700">Super Admin</p>
                    <p class="text-gray-600">Full access to all features and settings</p>
                </div>
                <div>
                    <p class="font-semibold text-blue-700">Admin</p>
                    <p class="text-gray-600">Manage content, bookings, and leads</p>
                </div>
                <div>
                    <p class="font-semibold text-gray-700">Editor</p>
                    <p class="text-gray-600">Manage blog posts and content only</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

