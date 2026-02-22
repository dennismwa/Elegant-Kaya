<?php
$page_title = 'Admin Users';
require_once 'includes/header.php';

// Check if current user is super admin
$is_super_admin = ($_SESSION['admin_role'] ?? '') === 'super_admin';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $pdo && $is_super_admin) {
    try {
        if ($_POST['action'] === 'add') {
            $data = [
                'username' => clean_input($_POST['username']),
                'email' => clean_input($_POST['email']),
                'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
                'full_name' => clean_input($_POST['full_name']),
                'role' => clean_input($_POST['role']),
                'permissions' => json_encode($_POST['permissions'] ?? []),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            
            $fields = implode(', ', array_keys($data));
            $placeholders = ':' . implode(', :', array_keys($data));
            $stmt = $pdo->prepare("INSERT INTO admins ($fields) VALUES ($placeholders)");
            $stmt->execute($data);
            log_activity($_SESSION['admin_id'], 'create', 'admin', $pdo->lastInsertId(), "Created admin user: {$data['username']}");
            $success = "Admin user created successfully!";
            
        } elseif ($_POST['action'] === 'edit') {
            $id = intval($_POST['id']);
            $data = [
                'username' => clean_input($_POST['username']),
                'email' => clean_input($_POST['email']),
                'full_name' => clean_input($_POST['full_name']),
                'role' => clean_input($_POST['role']),
                'permissions' => json_encode($_POST['permissions'] ?? []),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ];
            
            // Update password only if provided
            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
            
            $set = implode(' = ?, ', array_keys($data)) . ' = ?';
            $values = array_values($data);
            $values[] = $id;
            $stmt = $pdo->prepare("UPDATE admins SET $set WHERE id = ?");
            $stmt->execute($values);
            log_activity($_SESSION['admin_id'], 'update', 'admin', $id, "Updated admin user: {$data['username']}");
            $success = "Admin user updated successfully!";
            
        } elseif ($_POST['action'] === 'delete') {
            $id = intval($_POST['id']);
            if ($id !== $_SESSION['admin_id']) {
                $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
                $stmt->execute([$id]);
                log_activity($_SESSION['admin_id'], 'delete', 'admin', $id, "Deleted admin user");
                $success = "Admin user deleted successfully!";
            } else {
                $error = "You cannot delete your own account!";
            }
        } elseif ($_POST['action'] === 'toggle') {
            $id = intval($_POST['id']);
            if ($id !== $_SESSION['admin_id']) {
                $stmt = $pdo->prepare("UPDATE admins SET is_active = NOT is_active WHERE id = ?");
                $stmt->execute([$id]);
            }
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Get all admins
$admins = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT * FROM admins ORDER BY created_at DESC");
        $admins = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Admins fetch error: " . $e->getMessage());
    }
}

// Edit mode
$edit_admin = null;
if (isset($_GET['edit']) && $pdo && $is_super_admin) {
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([intval($_GET['edit'])]);
    $edit_admin = $stmt->fetch();
}

// Available permissions
$available_permissions = [
    'bookings' => 'Manage Bookings',
    'villas' => 'Manage Villas',
    'tours' => 'Manage Wine Tours',
    'dinners' => 'Manage Wine Dinners',
    'blog' => 'Manage Blog Posts',
    'leads' => 'Manage Leads',
    'settings' => 'Website Settings',
    'seo' => 'SEO Settings',
    'payments' => 'Payment Settings',
    'analytics' => 'View Analytics',
    'reports' => 'View Reports',
    'users' => 'Manage Users'
];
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

<?php if (!$is_super_admin): ?>
<div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg mb-6">
    <i class="fas fa-lock mr-2"></i>Only super administrators can manage users.
</div>
<?php endif; ?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- User Form -->
    <?php if ($is_super_admin): ?>
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">
                <i class="fas fa-<?php echo $edit_admin ? 'edit' : 'user-plus'; ?> mr-2 text-secondary"></i>
                <?php echo $edit_admin ? 'Edit Admin User' : 'Add New Admin'; ?>
            </h3>
            
            <form method="POST" class="space-y-4">
                <input type="hidden" name="action" value="<?php echo $edit_admin ? 'edit' : 'add'; ?>">
                <?php if ($edit_admin): ?>
                <input type="hidden" name="id" value="<?php echo $edit_admin['id']; ?>">
                <?php endif; ?>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" name="full_name" required value="<?php echo e($edit_admin['full_name'] ?? ''); ?>"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Username *</label>
                    <input type="text" name="username" required value="<?php echo e($edit_admin['username'] ?? ''); ?>"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" required value="<?php echo e($edit_admin['email'] ?? ''); ?>"
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Password <?php echo $edit_admin ? '(leave blank to keep current)' : '*'; ?>
                    </label>
                    <input type="password" name="password" <?php echo !$edit_admin ? 'required' : ''; ?>
                           class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                    <select name="role" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-secondary">
                        <option value="admin" <?php echo ($edit_admin['role'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="editor" <?php echo ($edit_admin['role'] ?? '') === 'editor' ? 'selected' : ''; ?>>Editor</option>
                        <option value="super_admin" <?php echo ($edit_admin['role'] ?? '') === 'super_admin' ? 'selected' : ''; ?>>Super Admin</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Permissions</label>
                    <div class="grid grid-cols-2 gap-2 max-h-48 overflow-y-auto border border-gray-200 rounded-lg p-3">
                        <?php 
                        $current_permissions = json_decode($edit_admin['permissions'] ?? '[]', true) ?: [];
                        foreach ($available_permissions as $key => $label): 
                        ?>
                        <label class="flex items-center gap-2 cursor-pointer text-sm">
                            <input type="checkbox" name="permissions[]" value="<?php echo $key; ?>"
                                   <?php echo in_array($key, $current_permissions) ? 'checked' : ''; ?>
                                   class="w-4 h-4 text-secondary rounded focus:ring-secondary">
                            <?php echo $label; ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" 
                           <?php echo ($edit_admin['is_active'] ?? 1) ? 'checked' : ''; ?>
                           class="w-4 h-4 text-secondary rounded focus:ring-secondary">
                    <span class="text-sm text-gray-700">Active</span>
                </label>
                
                <div class="flex gap-2 pt-4">
                    <button type="submit" class="flex-1 bg-secondary text-white py-2 rounded-lg font-medium hover:bg-primary transition">
                        <i class="fas fa-save mr-2"></i><?php echo $edit_admin ? 'Update' : 'Create User'; ?>
                    </button>
                    <?php if ($edit_admin): ?>
                    <a href="/admin/users" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Cancel
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Users List -->
    <div class="<?php echo $is_super_admin ? 'lg:col-span-2' : 'lg:col-span-3'; ?>">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800">All Admin Users (<?php echo count($admins); ?>)</h3>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">User</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Last Login</th>
                            <?php if ($is_super_admin): ?>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($admins as $admin): ?>
                        <tr class="hover:bg-gray-50 transition <?php echo $admin['id'] === $_SESSION['admin_id'] ? 'bg-secondary/5' : ''; ?>">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                                        <span class="text-primary font-semibold"><?php echo strtoupper(substr($admin['full_name'], 0, 1)); ?></span>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">
                                            <?php echo e($admin['full_name']); ?>
                                            <?php if ($admin['id'] === $_SESSION['admin_id']): ?>
                                            <span class="text-xs text-secondary">(You)</span>
                                            <?php endif; ?>
                                        </p>
                                        <p class="text-sm text-gray-500"><?php echo e($admin['email']); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-medium
                                    <?php echo match($admin['role']) {
                                        'super_admin' => 'bg-purple-100 text-purple-700',
                                        'admin' => 'bg-blue-100 text-blue-700',
                                        'editor' => 'bg-gray-100 text-gray-700',
                                        default => 'bg-gray-100 text-gray-700'
                                    }; ?>">
                                    <?php echo ucfirst(str_replace('_', ' ', $admin['role'])); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-xs font-medium <?php echo ($admin['is_active'] ?? 0) ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                    <?php echo ($admin['is_active'] ?? 0) ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <?php echo $admin['last_login'] ? time_ago($admin['last_login']) : 'Never'; ?>
                            </td>
                            <?php if ($is_super_admin): ?>
                            <td class="px-6 py-4">
                                <?php if ($admin['id'] !== $_SESSION['admin_id']): ?>
                                <div class="flex items-center gap-2">
                                    <a href="/admin/users?edit=<?php echo $admin['id']; ?>" 
                                       class="p-2 text-gray-500 hover:text-secondary transition" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Delete this admin user?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $admin['id']; ?>">
                                        <button type="submit" class="p-2 text-gray-500 hover:text-red-600 transition" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php else: ?>
                                <span class="text-gray-400 text-sm">-</span>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

