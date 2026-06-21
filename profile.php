<?php
$page_title = 'My Profile - AIPATECH Energy Limited';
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
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    
    if (empty($fullname)) {
        $error = 'Full name is required';
    } else {
        $sql = "UPDATE users SET fullname = ?, phone = ?, company = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $fullname, $phone, $company, $user['id']);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['user_name'] = $fullname;
            $message = 'Profile updated successfully';
            $user = $auth->getCurrentUser();
        } else {
            $error = 'Update failed. Please try again.';
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<section class="py-20 bg-white">
    <div class="container mx-auto px-4 md:px-6">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-8" data-aos="fade-up">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">My Profile</h1>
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
                        <label class="block text-gray-700 mb-2 font-semibold">Full Name *</label>
                        <input type="text" name="fullname" required 
                               value="<?php echo htmlspecialchars($user['fullname']); ?>"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-800">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2 font-semibold">Email Address</label>
                        <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled
                               class="w-full px-4 py-2 border rounded-lg bg-gray-100">
                        <p class="text-xs text-gray-500 mt-1">Email cannot be changed</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2 font-semibold">Phone Number</label>
                        <input type="tel" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-800">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-2 font-semibold">Company</label>
                        <input type="text" name="company" 
                               value="<?php echo htmlspecialchars($user['company'] ?? ''); ?>"
                               class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-800">
                    </div>
                    
                    <div class="flex gap-4">
                        <button type="submit" class="flex-1 btn-primary text-white py-3 rounded-lg font-semibold">
                            <i class="fas fa-save mr-2"></i> Update Profile
                        </button>
                        <a href="dashboard.php" class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg font-semibold text-center hover:bg-gray-400 transition">
                            Cancel
                        </a>
                    </div>
                </form>
                
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <a href="change-password.php" class="text-blue-800 hover:underline">
                        <i class="fas fa-key mr-2"></i> Change Password
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>