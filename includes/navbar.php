<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? '';
?>
<nav class="glass fixed top-0 w-full z-50 transition-all duration-300" id="mainNav">
    <div class="container mx-auto px-4 md:px-8 py-4">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <div class="flex items-center gap-3 group cursor-pointer">
                <div class="relative">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center shadow-lg group-hover:scale-110 transition duration-300">
                        <i class="fas fa-oil-can text-white text-xl"></i>
                    </div>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-black tracking-tight" style="color: var(--primary);">
                        AIPATECH <span style="color: var(--accent);">Energy</span>
                    </h1>
                    <p class="text-xs text-gray-500 font-medium">Limited (AEL) • Since 2019</p>
                </div>
            </div>
            
            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-8">
                <?php
                $nav_items = [
                    'index.php' => 'Home',
                    'about.php' => 'About',
                    'services.php' => 'Services',
                    'projects.php' => 'Projects',
                    'contact.php' => 'Contact'
                ];
                foreach($nav_items as $file => $label):
                    $active = $current_page == $file;
                ?>
                <a href="<?php echo $file; ?>" class="relative font-semibold transition-all duration-300 <?php echo $active ? 'text-primary' : 'text-gray-700 hover:text-primary'; ?> group">
                    <?php echo $label; ?>
                    <?php if($active): ?>
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-gradient-to-r from-primary to-accent rounded-full"></span>
                    <?php else: ?>
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-primary to-accent rounded-full transition-all duration-300 group-hover:w-full"></span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
                
                <?php if ($is_logged_in): ?>
                <div class="relative group">
                    <button class="btn-premium py-2 px-5 text-sm flex items-center gap-2">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo htmlspecialchars($user_name); ?></span>
                        <i class="fas fa-chevron-down text-xs transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-100">
                        <div class="p-2">
                            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-primary rounded-xl transition">
                                <i class="fas fa-tachometer-alt w-5"></i> Dashboard
                            </a>
                            <a href="profile.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-primary rounded-xl transition">
                                <i class="fas fa-user-edit w-5"></i> My Profile
                            </a>
                            <hr class="my-2 border-gray-100">
                            <a href="logout.php" class="flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl transition">
                                <i class="fas fa-sign-out-alt w-5"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="flex gap-3">
                    <a href="login.php" class="px-5 py-2.5 rounded-full font-semibold text-primary border-2 border-primary hover:bg-primary hover:text-white transition-all duration-300">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                    </a>
                    <a href="register.php" class="btn-premium py-2.5 px-5 text-sm">
                        <i class="fas fa-user-plus mr-2"></i> Sign Up
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobileMenuBtn" class="lg:hidden w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center hover:bg-primary hover:text-white transition">
                <i class="fas fa-bars text-gray-700 text-xl"></i>
            </button>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden mt-4 pb-4 space-y-3">
            <?php foreach($nav_items as $file => $label): ?>
            <a href="<?php echo $file; ?>" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 hover:text-primary rounded-xl transition">
                <?php echo $label; ?>
            </a>
            <?php endforeach; ?>
            
            <?php if ($is_logged_in): ?>
                <a href="dashboard.php" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-xl">Dashboard</a>
                <a href="profile.php" class="block px-4 py-3 text-gray-700 hover:bg-gray-50 rounded-xl">Profile</a>
                <a href="logout.php" class="block px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl">Logout</a>
            <?php else: ?>
                <a href="login.php" class="block px-4 py-3 text-primary font-semibold">Login</a>
                <a href="register.php" class="block px-4 py-3 btn-premium text-center">Sign Up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
    // Sticky nav shadow
    window.addEventListener('scroll', function() {
        const nav = document.getElementById('mainNav');
        if (window.scrollY > 50) {
            nav.classList.add('shadow-xl');
        } else {
            nav.classList.remove('shadow-xl');
        }
    });
    
    // Mobile menu toggle
    const mobileBtn = document.getElementById('mobileMenuBtn');
    if (mobileBtn) {
        mobileBtn.addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });
    }
</script>