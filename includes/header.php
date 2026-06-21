<?php
// header.php - Modern Vibrant Header for AIPATECH Energy Limited
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']) && isset($_SESSION['user_name']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_role = $is_logged_in ? ($_SESSION['user_role'] ?? 'user') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'AIPATECH Energy Limited'; ?></title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #FFFFFF;
            color: #1E293B;
        }

        /* ========== NAVBAR ========== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            padding: 16px 0;
            border-bottom: 1px solid #E2E8F0;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon i {
            font-size: 22px;
            color: white;
        }

        .logo-text {
            font-size: 1.3rem;
            font-weight: 800;
            color: #0F172A;
        }

        .logo-text span {
            color: #2563EB;
        }

        /* Navigation Links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }

        .nav-links a {
            padding: 8px 20px;
            color: #475569;
            text-decoration: none;
            font-weight: 500;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .nav-links a:hover {
            background: #F1F5F9;
            color: #2563EB;
        }

        .nav-links a.active {
            background: #2563EB;
            color: white;
        }

        /* Auth Buttons - ALWAYS VISIBLE */
        .auth-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            padding: 8px 20px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #2563EB;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            border: 1px solid #2563EB;
            background: transparent;
        }

        .btn-login:hover {
            background: #2563EB;
            color: white;
            transform: translateY(-2px);
        }

        .btn-register {
            padding: 8px 20px;
            font-weight: 600;
            font-size: 0.9rem;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-cta {
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
        }

        /* User Dropdown */
        .user-dropdown {
            position: relative;
        }

        .user-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px 5px 5px;
            background: #F1F5F9;
            border-radius: 50px;
            cursor: pointer;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1E293B;
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            min-width: 200px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 8px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s;
            border: 1px solid #E2E8F0;
            z-index: 100;
        }

        .user-dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            color: #475569;
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .dropdown-menu a:hover {
            background: #F8FAFC;
            color: #2563EB;
        }

        .dropdown-menu hr {
            margin: 8px 0;
            border: none;
            border-top: 1px solid #E2E8F0;
        }

        .logout-link {
            color: #EF4444 !important;
        }

        /* Mobile Menu Button */
        .menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #1E293B;
        }

        /* Mobile Menu */
        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 80%;
            max-width: 320px;
            height: 100%;
            background: white;
            z-index: 2000;
            padding: 80px 24px 24px;
            transition: right 0.3s ease;
            box-shadow: -5px 0 20px rgba(0,0,0,0.1);
        }

        .mobile-menu.open {
            right: 0;
        }

        .mobile-menu a {
            display: block;
            padding: 15px 0;
            color: #1E293B;
            text-decoration: none;
            font-weight: 600;
            border-bottom: 1px solid #E2E8F0;
        }

        .mobile-menu .close-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }

        .overlay.open {
            opacity: 1;
            visibility: visible;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .nav-links {
                display: none;
            }
            .menu-btn {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .auth-buttons {
                display: none !important;
            }
            .mobile-auth-buttons {
                display: flex;
                flex-direction: column;
                gap: 10px;
                margin-top: 20px;
                padding-top: 20px;
                border-top: 1px solid #E2E8F0;
            }
            .mobile-auth-buttons a {
                display: block;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container">
        <a href="index.php" class="logo">
            <div class="logo-icon"><i class="fas fa-oil-can"></i></div>
            <div class="logo-text">AIPATECH <span>Energy</span></div>
        </a>
        
        <ul class="nav-links">
            <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="about.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">About</a></li>
            <li><a href="services.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">Services</a></li>
            <li><a href="projects.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : ''; ?>">Projects</a></li>
            <li><a href="contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
            <li><a href="contact.php" class="btn-cta">Get Quote</a></li>
        </ul>
        
        <!-- AUTH BUTTONS - VISIBLE ON DESKTOP -->
        <div class="auth-buttons">
            <?php if ($is_logged_in): ?>
                <div class="user-dropdown">
                    <div class="user-btn">
                        <div class="user-avatar"><?php echo strtoupper(substr($user_name, 0, 1)); ?></div>
                        <span class="user-name"><?php echo htmlspecialchars($user_name); ?></span>
                        <i class="fas fa-chevron-down" style="font-size: 12px;"></i>
                    </div>
                    <div class="dropdown-menu">
                        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                        <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
                        <?php if ($user_role === 'admin'): ?>
                            <a href="admin/dashboard.php"><i class="fas fa-shield-alt"></i> Admin Panel</a>
                        <?php endif; ?>
                        <hr>
                        <a href="logout.php" class="logout-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="register.php" class="btn-register"><i class="fas fa-user-plus"></i> Register</a>
            <?php endif; ?>
        </div>
        
        <button class="menu-btn" id="menuBtn"><i class="fas fa-bars"></i></button>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <button class="close-btn" id="closeMenuBtn"><i class="fas fa-times"></i></button>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="services.php">Services</a>
    <a href="projects.php">Projects</a>
    <a href="contact.php">Contact</a>
    <a href="contact.php" style="background: linear-gradient(135deg, #2563EB, #7C3AED); color: white; text-align: center; border-radius: 50px;">Get Quote</a>
    
    <!-- Mobile Auth Buttons -->
    <?php if ($is_logged_in): ?>
        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #E2E8F0;">
            <div style="display: flex; align-items: center; gap: 12px; padding: 10px 0;">
                <div class="user-avatar" style="width: 40px; height: 40px;"><?php echo strtoupper(substr($user_name, 0, 1)); ?></div>
                <span style="font-weight: 600;"><?php echo htmlspecialchars($user_name); ?></span>
            </div>
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
            <?php if ($user_role === 'admin'): ?>
                <a href="admin/dashboard.php"><i class="fas fa-shield-alt"></i> Admin Panel</a>
            <?php endif; ?>
            <a href="logout.php" style="color: #EF4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    <?php else: ?>
        <div class="mobile-auth-buttons">
            <a href="login.php" class="btn-login" style="display: block; text-align: center; margin-bottom: 10px;">Login</a>
            <a href="register.php" class="btn-register" style="display: block; text-align: center;">Register</a>
        </div>
    <?php endif; ?>
</div>
<div class="overlay" id="overlay"></div>

<script>
    // Mobile Menu
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenuBtn = document.getElementById('closeMenuBtn');
    const overlay = document.getElementById('overlay');

    function openMenu() { mobileMenu.classList.add('open'); overlay.classList.add('open'); document.body.style.overflow = 'hidden'; }
    function closeMenu() { mobileMenu.classList.remove('open'); overlay.classList.remove('open'); document.body.style.overflow = ''; }

    menuBtn.addEventListener('click', openMenu);
    closeMenuBtn.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1)';
        } else {
            navbar.style.boxShadow = '0 1px 3px rgba(0,0,0,0.05)';
        }
    });
</script>

<main style="padding-top: 80px;">