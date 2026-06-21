<?php
$page_title = 'Manage Users - Admin Panel';
require_once '../config/database.php';
requireAdmin();

// Handle user actions
$message = '';
$error = '';

// Delete user
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id != $_SESSION['user_id']) {
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $message = "User deleted successfully";
        } else {
            $error = "Failed to delete user";
        }
    } else {
        $error = "Cannot delete your own account";
    }
}

// Update user role
if (isset($_POST['update_role'])) {
    $id = intval($_POST['user_id']);
    $role = $_POST['role'];
    $stmt = mysqli_prepare($conn, "UPDATE users SET role = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $role, $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "User role updated successfully";
    }
}

// Get all users
$result = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

include '../includes/header.php';
include '../includes/navbar.php';
?>

<div class="flex">
    <div class="sidebar w-64 min-h-screen text-white fixed">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-8">
                <i class="fas fa-shield-alt text-2xl"></i>
                <span class="text-xl font-bold">Admin Panel</span>
            </div>
            <nav class="space-y-2">
                <a href="dashboard.php" class="sidebar-link block py-3 px-4 rounded-lg">
                    <i class="fas fa-tachometer-alt w-6"></i> Dashboard
                </a>
                <a href="users.php" class="sidebar-link active block py-3 px-4 rounded-lg">
                    <i class="fas fa-users w-6"></i> Users
                </a>
                <a href="projects.php" class="sidebar-link block py-3 px-4 rounded-lg">
                    <i class="fas fa-project-diagram w-6"></i> Projects
                </a>
                <a href="services.php" class="sidebar-link block py-3 px-4 rounded-lg">
                    <i class="fas fa-cogs w-6"></i> Services
                </a>
                <a href="messages.php" class="sidebar-link block py-3 px-4 rounded-lg">
                    <i class="fas fa-envelope w-6"></i> Messages
                </a>
                <hr class="border-white/20 my-4">
                <a href="../logout.php" class="sidebar-link block py-3 px-4 rounded-lg text-red-300">
                    <i class="fas fa-sign-out-alt w-6"></i> Logout
                </a>
                <a href="image_manager.php" class="sidebar-link">
    <i class="fas fa-images w-5"></i>
    <span>Image Manager</span>
</a>
            </nav>
        </div>
    </div>

    <div class="flex-1 ml-64 p-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Manage Users</h1>
            <p class="text-gray-600">View and manage all registered users</p>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <table class="w-full">
                <thead class="gradient-bg text-white">
                    <tr>
                        <th class="px-6 py-3 text-left">ID</th>
                        <th class="px-6 py-3 text-left">Full Name</th>
                        <th class="px-6 py-3 text-left">Email</th>
                        <th class="px-6 py-3 text-left">Phone</th>
                        <th class="px-6 py-3 text-left">Role</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Joined</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach($users as $user): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><?php echo $user['id']; ?></td>
                        <td class="px-6 py-4 font-semibold"><?php echo htmlspecialchars($user['fullname']); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($user['email']); ?></td>
                        <td class="px-6 py-4"><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                        <td class="px-6 py-4">
                            <form method="POST" class="inline">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <select name="role" onchange="this.form.submit()" class="text-sm border rounded px-2 py-1">
                                    <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                                <input type="hidden" name="update_role" value="1">
                            </form>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs <?php echo $user['status'] == 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td class="px-6 py-4">
                            <?php if($user['id'] != $_SESSION['user_id']): ?>
                            <a href="?delete=<?php echo $user['id']; ?>" onclick="return confirm('Delete this user?')" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php else: ?>
                            <span class="text-gray-400"><i class="fas fa-lock"></i></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>