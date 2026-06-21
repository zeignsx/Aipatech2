<?php
$page_title = 'Our Projects - AIPATECH Energy Limited | Oil & Gas Project Showcase Nigeria';

// FIXED: Correct path to database.php - projects.php is in the root directory
// So config/database.php is at the same level, not one level up
require_once __DIR__ . '/config/database.php';

// Function to get image from database
function getImage($image_key, $default = 'assets/images/placeholder.jpg') {
    global $conn;
    if (!$conn) return $default;
    
    $result = mysqli_query($conn, "SELECT image_path FROM site_images WHERE image_key = '$image_key' AND status = 'active'");
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['image_path'];
    }
    return $default;
}

// Get all projects from database
$projects = [];
if ($conn) {
    $projects_result = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
    if ($projects_result) {
        while ($row = mysqli_fetch_assoc($projects_result)) {
            $projects[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore AIPATECH Energy's flagship oil and gas projects in Nigeria. See our successful project deliveries for industry leaders.">
    <title><?php echo $page_title; ?></title>
    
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
            line-height: 1.5;
            overflow-x: hidden;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        section {
            padding: 80px 0;
        }

        /* ========== TYPOGRAPHY ========== */
        .section-badge {
            display: inline-block;
            padding: 6px 16px;
            background: rgba(37, 99, 235, 0.1);
            color: #2563EB;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #1E293B;
            margin-bottom: 16px;
        }

        .section-subtitle {
            color: #64748B;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ========== BUTTONS ========== */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            color: white;
            padding: 14px 32px;
            border-radius: 60px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: transparent;
            border: 2px solid #2563EB;
            color: #2563EB;
            padding: 12px 30px;
            border-radius: 60px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background: #2563EB;
            color: white;
            transform: translateY(-3px);
        }

        /* ========== NAVBAR ========== */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            z-index: 1000;
            padding: 16px 0;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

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

        .nav-cta {
            background: linear-gradient(135deg, #2563EB, #7C3AED) !important;
            color: white !important;
        }

        .menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #1E293B;
        }

        /* ========== PAGE HEADER ========== */
        .page-header {
            background: linear-gradient(135deg, #0F172A, #1E293B);
            padding: 140px 0 80px;
            text-align: center;
            color: white;
        }

        .page-header h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .page-header p {
            color: #94A3B8;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ========== PROJECTS FILTER ========== */
        .filter-bar {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }

        .filter-btn {
            padding: 8px 24px;
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #475569;
        }

        .filter-btn:hover, .filter-btn.active {
            background: #2563EB;
            color: white;
            border-color: #2563EB;
        }

        /* ========== PROJECTS GRID ========== */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .project-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #E2E8F0;
            position: relative;
        }

        .project-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px -15px rgba(0, 0, 0, 0.15);
            border-color: transparent;
        }

        .project-img-container {
            position: relative;
            overflow: hidden;
        }

        .project-img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .project-card:hover .project-img {
            transform: scale(1.05);
        }

        .project-status {
            position: absolute;
            top: 16px;
            right: 16px;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            color: white;
            z-index: 10;
        }

        .status-completed { background: #10B981; }
        .status-ongoing { background: #F97316; }
        .status-planning { background: #3B82F6; }

        .project-content {
            padding: 24px;
        }

        .project-client {
            font-size: 0.75rem;
            color: #2563EB;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .project-content h3 {
            font-size: 1.2rem;
            margin-bottom: 12px;
            color: #1E293B;
        }

        .project-content p {
            color: #64748B;
            font-size: 0.85rem;
            line-height: 1.6;
            margin-bottom: 16px;
        }

        .project-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #E2E8F0;
        }

        .project-location {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #94A3B8;
            font-size: 0.75rem;
        }

        .project-date {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #94A3B8;
            font-size: 0.75rem;
        }

        /* ========== STATS SECTION ========== */
        .stats-section {
            background: #F8FAFC;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .stat-card {
            text-align: center;
            padding: 32px 24px;
            background: white;
            border-radius: 24px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: #2563EB;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .stat-card h3 {
            font-size: 2rem;
            font-weight: 800;
            color: #1E293B;
        }

        .stat-card p {
            color: #64748B;
            font-size: 0.85rem;
        }

        /* ========== CTA ========== */
        .cta-card {
            background: linear-gradient(135deg, #0F172A, #1E293B);
            border-radius: 48px;
            padding: 60px 40px;
            text-align: center;
        }

        .cta-card h2 {
            font-size: 2rem;
            font-weight: 800;
            color: white;
            margin-bottom: 16px;
        }

        .cta-card p {
            color: #94A3B8;
            margin-bottom: 32px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        /* ========== FOOTER ========== */
        .footer {
            background: #0F172A;
            color: #94A3B8;
            padding: 60px 0 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .footer-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer-logo-text {
            font-size: 1.2rem;
            font-weight: 800;
            color: white;
        }

        .footer-about {
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-link {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94A3B8;
            transition: all 0.3s;
        }

        .social-link:hover {
            background: #2563EB;
            color: white;
        }

        .footer h4 {
            color: white;
            font-size: 18px;
            margin-bottom: 24px;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #94A3B8;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-contact li {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        .footer-contact i {
            color: #2563EB;
            margin-top: 3px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 14px;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .projects-grid { grid-template-columns: repeat(2, 1fr); }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .menu-btn { display: block; }
            .projects-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            section { padding: 50px 0; }
            .section-title { font-size: 1.8rem; }
            .page-header h1 { font-size: 2rem; }
            .filter-bar { gap: 10px; }
            .filter-btn { padding: 6px 16px; font-size: 0.75rem; }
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
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu.open { right: 0; }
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
            background: rgba(0, 0, 0, 0.5);
            z-index: 1999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }
        .overlay.open {
            opacity: 1;
            visibility: visible;
        }
        .text-center { text-align: center; }
        .mt-12 { margin-top: 48px; }
    </style>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar">
    <div class="container">
        <a href="index.php" class="logo">
            <div class="logo-icon"><i class="fas fa-oil-can"></i></div>
            <div class="logo-text">AIPATECH <span>Energy</span></div>
        </a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="projects.php" class="active">Projects</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="contact.php" class="nav-cta">Get Quote</a></li>
        </ul>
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
    <a href="contact.php" style="background: linear-gradient(135deg, #2563EB, #7C3AED); color: white; text-align: center; border-radius: 50px; margin-top: 20px;">Get Quote</a>
</div>
<div class="overlay" id="overlay"></div>

<!-- ========== PAGE HEADER ========== -->
<section class="page-header">
    <div class="container">
        <h1>Our Flagship Projects</h1>
        <p>Delivering excellence and innovation for industry leaders across Nigeria</p>
    </div>
</section>

<!-- ========== PROJECTS SECTION ========== -->
<section class="projects">
    <div class="container">
        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">All Projects</button>
            <button class="filter-btn" data-filter="Completed">Completed</button>
            <button class="filter-btn" data-filter="Ongoing">Ongoing</button>
            <button class="filter-btn" data-filter="Planning">Planning</button>
        </div>

        <div class="projects-grid" id="projectsGrid">
            <?php 
            // Sample projects data if database is empty
            if (empty($projects)) {
                $projects = [
                    ['client' => 'Shell Nigeria', 'project_name' => 'Bonga Platform Upgrade', 'description' => 'Complete overhaul and upgrade of the Bonga FPSO platform systems.', 'location' => 'Offshore Niger Delta', 'status' => 'Completed', 'date_completed' => '2023-12-15'],
                    ['client' => 'ExxonMobil', 'project_name' => 'Corrosion Control System', 'description' => 'Implementation of advanced corrosion monitoring and control systems.', 'location' => 'Akwa Ibom', 'status' => 'Completed', 'date_completed' => '2023-10-20'],
                    ['client' => 'Chevron Nigeria', 'project_name' => 'Pipeline Integrity Project', 'description' => 'Comprehensive pipeline inspection and maintenance program.', 'location' => 'Delta State', 'status' => 'Ongoing', 'date_completed' => null],
                    ['client' => 'TotalEnergies', 'project_name' => 'Flow Station Rehabilitation', 'description' => 'Major rehabilitation of oil flow station facilities.', 'location' => 'Rivers State', 'status' => 'Completed', 'date_completed' => '2024-01-10'],
                    ['client' => 'NNPC Limited', 'project_name' => 'Gas Processing Facility', 'description' => 'Design and construction of gas processing plant.', 'location' => 'Bayelsa State', 'status' => 'Ongoing', 'date_completed' => null],
                    ['client' => 'Seplat Energy', 'project_name' => 'Wellhead Maintenance', 'description' => 'Preventive maintenance of wellhead equipment.', 'location' => 'Imo State', 'status' => 'Planning', 'date_completed' => null],
                ];
            }
            
            foreach($projects as $project): 
                $statusClass = '';
                if ($project['status'] == 'Completed') $statusClass = 'status-completed';
                else if ($project['status'] == 'Ongoing') $statusClass = 'status-ongoing';
                else $statusClass = 'status-planning';
            ?>
            <div class="project-card" data-status="<?php echo $project['status']; ?>">
                <div class="project-img-container">
                    <img src="<?php echo getImage('project_' . $i ?? 'placeholder'); ?>" class="project-img" alt="<?php echo htmlspecialchars($project['client']); ?>" onerror="this.src='https://placehold.co/600x400/2563EB/white?text=Project'">
                    <span class="project-status <?php echo $statusClass; ?>"><?php echo $project['status']; ?></span>
                </div>
                <div class="project-content">
                    <div class="project-client"><?php echo htmlspecialchars($project['client']); ?></div>
                    <h3><?php echo htmlspecialchars($project['project_name']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($project['description'], 0, 120)); ?>...</p>
                    <div class="project-meta">
                        <div class="project-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($project['location']); ?></div>
                        <?php if (!empty($project['date_completed'])): ?>
                        <div class="project-date"><i class="fas fa-calendar-check"></i> <?php echo date('M Y', strtotime($project['date_completed'])); ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ========== STATS SECTION ========== -->
<section class="stats-section">
    <div class="container">
        <div class="text-center">
            <span class="section-badge">Our Impact</span>
            <h2 class="section-title">Project Excellence by Numbers</h2>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #2563EB, #06B6D4);"><i class="fas fa-check-circle text-white text-2xl"></i></div><h3>45+</h3><p>Completed Projects</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #7C3AED, #EC4899);"><i class="fas fa-building text-white text-2xl"></i></div><h3>15+</h3><p>Major Clients</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #F97316, #FBBF24);"><i class="fas fa-trophy text-white text-2xl"></i></div><h3>8+</h3><p>Awards Received</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #10B981, #14B8A6);"><i class="fas fa-calendar text-white text-2xl"></i></div><h3>100%</h3><p>On-Time Delivery</p></div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <div class="cta-card">
            <h2>Have a Project in Mind?</h2>
            <p>Let's discuss how we can help bring your energy project to life</p>
            <a href="contact.php" class="btn-primary" style="background: linear-gradient(135deg, #F97316, #EC4899);">Start Your Project <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-logo"><div class="footer-logo-icon"><i class="fas fa-oil-can text-white"></i></div><div class="footer-logo-text">AIPATECH Energy</div></div>
                <p class="footer-about">Excellence in oil and gas engineering, delivering world-class solutions across Nigeria.</p>
                <div class="social-links"><a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a><a href="#" class="social-link"><i class="fab fa-twitter"></i></a><a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a><a href="#" class="social-link"><i class="fab fa-instagram"></i></a></div>
            </div>
            <div><h4>Quick Links</h4><ul class="footer-links"><li><a href="index.php">Home</a></li><li><a href="about.php">About Us</a></li><li><a href="services.php">Services</a></li><li><a href="projects.php">Projects</a></li><li><a href="contact.php">Contact</a></li></ul></div>
            <div><h4>Our Services</h4><ul class="footer-links"><li><a href="services.php">Engineering Design</a></li><li><a href="services.php">Project Management</a></li><li><a href="services.php">Pipeline Construction</a></li><li><a href="services.php">Maintenance Services</a></li><li><a href="services.php">Safety Solutions</a></li></ul></div>
            <div><h4>Get In Touch</h4><ul class="footer-links footer-contact"><li><i class="fas fa-map-marker-alt"></i> Plot 123, Victoria Island, Lagos, Nigeria</li><li><i class="fas fa-phone-alt"></i> +234 (0) 123 456 7890</li><li><i class="fas fa-envelope"></i> info@aipatech.com.ng</li></ul></div>
        </div>
        <div class="footer-bottom"><p>&copy; <?php echo date('Y'); ?> AIPATECH Energy Limited. All rights reserved. Proudly Nigerian.</p></div>
    </div>
</footer>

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

    // Project Filter Functionality
    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            const filterValue = button.getAttribute('data-filter');
            
            // Filter projects
            projectCards.forEach(card => {
                if (filterValue === 'all' || card.getAttribute('data-status') === filterValue) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
</script>
</body>
</html>