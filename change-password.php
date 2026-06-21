<?php
$page_title = 'Change Password - AIPATECH Energy Limited';
require_once 'config/database.php';
require_once 'config/auth.php';

if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user = $auth->getCurrentUser();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } else {
        $result = $auth->changePassword($user['id'], $current_password, $new_password);
        if ($result['success']) {
            $message = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-20 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="max-w-md mx-auto">
            <div class="text-center mb-8" data-aos="fade-up">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Change Password</h1>
                <div class="w-24 h-1 gradient-bg mx-auto mb-6"></div>
            </div>
            
            <div class="bg-white shadow-xl rounded-xl p-8" data-aos="fade-up">
                <?php if ($message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2 font-semibold">Current Password</label>
                        <input type="password" name="current_password" required 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-800">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2 font-semibold">New Password</label>
                        <input type="password" name="new_password" required 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-800">
                        <p class="text-xs text-gray-500 mt-1">Minimum 6 characters</p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2 font-semibold">Confirm New Password</label>
                        <input type="password" name="confirm_password" required 
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-800">
                    </div>
                    
                    <button type="submit" class="w-full btn-primary text-white py-3 rounded-lg font-semibold">
                        <i class="fas fa-key mr-2"></i> Change Password
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <a href="dashboard.php" class="text-gray-600 hover:text-blue-800">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>