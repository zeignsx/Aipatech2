<?php
$page_title = 'Manage Messages - Admin Panel';
require_once '../config/database.php';
requireAdmin();

// Handle message actions
$message = '';

// Mark as read
if (isset($_GET['read'])) {
    $id = intval($_GET['read']);
    $stmt = mysqli_prepare($conn, "UPDATE contact_messages SET status = 'read' WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $message = "Message marked as read";
}

// Delete message
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = mysqli_prepare($conn, "DELETE FROM contact_messages WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt)) {
        $message = "Message deleted successfully";
    }
}

// Get all messages
$result = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
$messages = mysqli_fetch_all($result, MYSQLI_ASSOC);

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
                <a href="users.php" class="sidebar-link block py-3 px-4 rounded-lg">
                    <i class="fas fa-users w-6"></i> Users
                </a>
                <a href="projects.php" class="sidebar-link block py-3 px-4 rounded-lg">
                    <i class="fas fa-project-diagram w-6"></i> Projects
                </a>
                <a href="services.php" class="sidebar-link block py-3 px-4 rounded-lg">
                    <i class="fas fa-cogs w-6"></i> Services
                </a>
                <a href="messages.php" class="sidebar-link active block py-3 px-4 rounded-lg">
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
            <h1 class="text-3xl font-bold text-gray-900">Contact Messages</h1>
            <p class="text-gray-600">View and manage customer inquiries</p>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="space-y-4">
            <?php foreach($messages as $msg): ?>
            <div class="bg-white rounded-xl shadow-md p-6 <?php echo $msg['status'] == 'unread' ? 'border-l-4 border-blue-600' : ''; ?>">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-lg font-bold"><?php echo htmlspecialchars($msg['name']); ?></h3>
                        <p class="text-sm text-gray-500"><?php echo htmlspecialchars($msg['email']); ?></p>
                        <?php if($msg['phone']): ?>
                            <p class="text-sm text-gray-500">Phone: <?php echo htmlspecialchars($msg['phone']); ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500"><?php echo date('F d, Y h:i A', strtotime($msg['created_at'])); ?></p>
                        <?php if($msg['status'] == 'unread'): ?>
                            <span class="inline-block mt-1 px-2 py-1 bg-red-100 text-red-700 text-xs rounded-full">New</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <p class="text-gray-700"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                </div>
                <div class="flex gap-3">
                    <?php if($msg['status'] == 'unread'): ?>
                        <a href="?read=<?php echo $msg['id']; ?>" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-check-circle mr-1"></i> Mark as Read
                        </a>
                    <?php endif; ?>
                    <a href="mailto:<?php echo $msg['email']; ?>" class="text-green-600 hover:text-green-800">
                        <i class="fas fa-reply mr-1"></i> Reply
                    </a>
                    <a href="?delete=<?php echo $msg['id']; ?>" onclick="return confirm('Delete this message?')" class="text-red-600 hover:text-red-800">
                        <i class="fas fa-trash mr-1"></i> Delete
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if(empty($messages)): ?>
                <div class="bg-white rounded-xl shadow-md p-12 text-center">
                    <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500">No messages yet</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>