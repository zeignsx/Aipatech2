<?php
$page_title = 'Dashboard - AIPATECH Energy Limited';
require_once 'config/database.php';
require_once 'config/auth.php';

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user = $auth->getCurrentUser();

// Get statistics
$stats = [];
$stats['total_projects'] = 15;
$stats['active_clients'] = 12;
$stats['completed_projects'] = 8;

// Get recent messages for admin
$recent_messages = [];
if ($user['role'] == 'admin') {
    $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5";
    $result = mysqli_query($conn, $sql);
    $recent_messages = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-20 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="mb-8" data-aos="fade-up">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900">Dashboard</h1>
            <div class="w-24 h-1 gradient-bg mt-2 mb-4"></div>
            <p class="text-gray-600">Welcome back, <?php echo htmlspecialchars($user['fullname']); ?>!</p>
        </div>
        
        <!-- User Info Card -->
        <div class="gradient-bg text-white rounded-xl p-6 mb-8" data-aos="fade-up">
            <div class="flex items-center justify-between flex-wrap">
                <div>
                    <i class="fas fa-user-circle text-4xl mb-2 block"></i>
                    <h2 class="text-2xl font-bold"><?php echo htmlspecialchars($user['fullname']); ?></h2>
                    <p class="text-gray-200"><?php echo htmlspecialchars($user['email']); ?></p>
                    <p class="text-gray-200">Role: <?php echo ucfirst($user['role']); ?></p>
                    <?php if ($user['company']): ?>
                        <p class="text-gray-200">Company: <?php echo htmlspecialchars($user['company']); ?></p>
                    <?php endif; ?>
                </div>
                <div class="mt-4 sm:mt-0">
                    <a href="profile.php" class="bg-white text-blue-800 px-6 py-2 rounded-lg hover:bg-gray-100 transition">
                        <i class="fas fa-edit mr-2"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Statistics -->
        <div class="grid md:grid-cols-3 gap-6 mb-8" data-aos="fade-up" data-aos-delay="100">
            <div class="bg-gray-50 p-6 rounded-xl text-center">
                <i class="fas fa-project-diagram text-4xl text-blue-800 mb-3"></i>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['total_projects']; ?></h3>
                <p class="text-gray-600">Total Projects</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl text-center">
                <i class="fas fa-building text-4xl text-blue-800 mb-3"></i>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['active_clients']; ?></h3>
                <p class="text-gray-600">Active Clients</p>
            </div>
            <div class="bg-gray-50 p-6 rounded-xl text-center">
                <i class="fas fa-check-circle text-4xl text-blue-800 mb-3"></i>
                <h3 class="text-3xl font-bold text-gray-900"><?php echo $stats['completed_projects']; ?></h3>
                <p class="text-gray-600">Completed Projects</p>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="grid md:grid-cols-2 gap-6 mb-8" data-aos="fade-up" data-aos-delay="200">
            <div class="bg-gray-50 p-6 rounded-xl">
                <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="contact.php" class="flex items-center text-gray-700 hover:text-blue-800">
                        <i class="fas fa-envelope w-8"></i> Contact Support
                    </a>
                    <a href="profile.php" class="flex items-center text-gray-700 hover:text-blue-800">
                        <i class="fas fa-user w-8"></i> Update Profile
                    </a>
                    <a href="change-password.php" class="flex items-center text-gray-700 hover:text-blue-800">
                        <i class="fas fa-key w-8"></i> Change Password
                    </a>
                </div>
            </div>
            
            <?php if ($user['role'] == 'admin' && !empty($recent_messages)): ?>
            <div class="bg-gray-50 p-6 rounded-xl">
                <h3 class="text-xl font-bold mb-4">Recent Messages</h3>
                <div class="space-y-3">
                    <?php foreach($recent_messages as $msg): ?>
                    <div class="border-b pb-2">
                        <p class="font-semibold"><?php echo htmlspecialchars($msg['name']); ?></p>
                        <p class="text-sm text-gray-600"><?php echo htmlspecialchars(substr($msg['message'], 0, 50)); ?>...</p>
                        <span class="text-xs text-gray-400"><?php echo $msg['created_at']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>