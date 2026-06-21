<?php
$page_title = 'Our Services - AIPATECH Energy Limited | Oil & Gas Engineering Nigeria';

// Fix: Correct path to database.php
// Since services.php is in the root directory, config/database.php is at the same level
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

// Get all services from database
$services = [];
if ($conn) {
    $services_result = mysqli_query($conn, "SELECT * FROM services ORDER BY id ASC");
    if ($services_result) {
        while ($row = mysqli_fetch_assoc($services_result)) {
            $services[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AIPATECH Energy Limited offers premium oil and gas services including Engineering Design, Project Management, Pipeline Construction, Maintenance, and Safety Solutions in Nigeria.">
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

        /* ========== SERVICES GRID ========== */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .service-card {
            background: white;
            border: 1px solid #E2E8F0;
            border-radius: 24px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 40px -15px rgba(0, 0, 0, 0.15);
            border-color: transparent;
        }

        .service-content {
            padding: 28px;
        }

        .service-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 12px;
            color: #1E293B;
        }

        .service-card p {
            color: #64748B;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .service-features {
            list-style: none;
            margin-top: 16px;
        }

        .service-features li {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 0.85rem;
            color: #475569;
        }

        .service-features li i {
            color: #10B981;
            font-size: 0.8rem;
        }

        .service-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        /* ========== WHY CHOOSE US ========== */
        .why-choose-us {
            background: #F8FAFC;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 48px;
        }

        .feature-card {
            text-align: center;
            padding: 32px 24px;
            background: white;
            border-radius: 24px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: #2563EB;
            box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .feature-card h3 {
            font-size: 1.2rem;
            margin-bottom: 12px;
            color: #1E293B;
        }

        .feature-card p {
            color: #64748B;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        /* ========== PROCESS SECTION ========== */
        .process-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 48px;
        }

        .step {
            text-align: center;
            position: relative;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            color: white;
            font-size: 1.5rem;
            font-weight: 800;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .step h4 {
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: #1E293B;
        }

        .step p {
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
            .services-grid { grid-template-columns: repeat(2, 1fr); }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
            .process-steps { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .menu-btn { display: block; }
            .services-grid { grid-template-columns: 1fr; }
            .features-grid { grid-template-columns: 1fr; }
            .process-steps { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            section { padding: 50px 0; }
            .section-title { font-size: 1.8rem; }
            .page-header h1 { font-size: 2rem; }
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
            <li><a href="services.php" class="active">Services</a></li>
            <li><a href="projects.php">Projects</a></li>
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
        <h1>Our Premium Services</h1>
        <p>Comprehensive oil and gas engineering solutions tailored for Nigeria's energy industry</p>
    </div>
</section>

<!-- ========== SERVICES SECTION ========== -->
<section class="services">
    <div class="container">
        <div class="services-grid">
            <?php 
            $colors = [['#2563EB','#06B6D4'], ['#7C3AED','#EC4899'], ['#F97316','#FBBF24'], ['#10B981','#14B8A6'], ['#EF4444','#F97316'], ['#6366F1','#8B5CF6']];
            $i = 0; 
            if (empty($services)) {
                // Fallback services if database is empty
                $services = [
                    ['icon' => 'fa-drafting-compass', 'service_name' => 'Engineering Design', 'description' => 'Comprehensive engineering design services for oil and gas facilities'],
                    ['icon' => 'fa-chart-line', 'service_name' => 'Project Management', 'description' => 'End-to-end project management with industry best practices'],
                    ['icon' => 'fa-road', 'service_name' => 'Pipeline Construction', 'description' => 'Safe and efficient pipeline construction and installation'],
                    ['icon' => 'fa-wrench', 'service_name' => 'Maintenance Services', 'description' => 'Preventive and corrective maintenance for all equipment'],
                    ['icon' => 'fa-shield-alt', 'service_name' => 'Safety Solutions', 'description' => 'Comprehensive HSE solutions and safety training'],
                    ['icon' => 'fa-charging-station', 'service_name' => 'Energy Consulting', 'description' => 'Strategic consulting for energy sector optimization']
                ];
            }
            foreach($services as $service): 
            ?>
            <div class="service-card">
                <div class="service-content">
                    <div class="service-icon" style="background: linear-gradient(135deg, <?php echo $colors[$i % 6][0]; ?>, <?php echo $colors[$i % 6][1]; ?>);">
                        <i class="fas <?php echo $service['icon']; ?> text-white text-2xl"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                    <p><?php echo htmlspecialchars($service['description']); ?></p>
                    <ul class="service-features">
                        <li><i class="fas fa-check-circle"></i> Expert Team</li>
                        <li><i class="fas fa-check-circle"></i> 24/7 Support</li>
                        <li><i class="fas fa-check-circle"></i> Industry Certified</li>
                    </ul>
                </div>
                <img src="<?php echo getImage('service_' . ($i+1)); ?>" class="service-img" alt="<?php echo htmlspecialchars($service['service_name']); ?>" onerror="this.src='https://placehold.co/600x400/2563EB/white?text=Service'">
            </div>
            <?php $i++; endforeach; ?>
        </div>
    </div>
</section>

<!-- ========== WHY CHOOSE US ========== -->
<section class="why-choose-us">
    <div class="container">
        <div class="text-center">
            <span class="section-badge">Why Choose Us</span>
            <h2 class="section-title">Why AIPATECH Energy?</h2>
            <p class="section-subtitle">We deliver excellence through innovation, safety, and commitment</p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #2563EB, #06B6D4);"><i class="fas fa-medal text-white text-2xl"></i></div>
                <h3>Industry Expertise</h3>
                <p>Over 5 years of experience in Nigeria's oil and gas sector with proven track record</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #7C3AED, #EC4899);"><i class="fas fa-shield-alt text-white text-2xl"></i></div>
                <h3>Safety First</h3>
                <p>Zero harm policy with over 2.5 million safety hours achieved</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #F97316, #FBBF24);"><i class="fas fa-users text-white text-2xl"></i></div>
                <h3>Local Content</h3>
                <p>100% Nigerian workforce with international standards training</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background: linear-gradient(135deg, #10B981, #14B8A6);"><i class="fas fa-clock text-white text-2xl"></i></div>
                <h3>24/7 Support</h3>
                <p>Round-the-clock technical support and emergency response</p>
            </div>
        </div>
    </div>
</section>

<!-- ========== OUR PROCESS ========== -->
<section class="process">
    <div class="container">
        <div class="text-center">
            <span class="section-badge">Our Process</span>
            <h2 class="section-title">How We Work</h2>
            <p class="section-subtitle">A streamlined approach to deliver excellence</p>
        </div>
        <div class="process-steps">
            <div class="step"><div class="step-number">1</div><h4>Consultation</h4><p>Understanding your unique requirements</p></div>
            <div class="step"><div class="step-number">2</div><h4>Planning</h4><p>Strategic project roadmap development</p></div>
            <div class="step"><div class="step-number">3</div><h4>Execution</h4><p>Flawless implementation with safety focus</p></div>
            <div class="step"><div class="step-number">4</div><h4>Delivery</h4><p>Timely completion with quality assurance</p></div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <div class="cta-card">
            <h2>Ready to Start Your Project?</h2>
            <p>Contact us today for a free consultation and quote</p>
            <a href="contact.php" class="btn-primary" style="background: linear-gradient(135deg, #F97316, #EC4899);">Request a Quote <i class="fas fa-arrow-right"></i></a>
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
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenuBtn = document.getElementById('closeMenuBtn');
    const overlay = document.getElementById('overlay');

    function openMenu() { mobileMenu.classList.add('open'); overlay.classList.add('open'); document.body.style.overflow = 'hidden'; }
    function closeMenu() { mobileMenu.classList.remove('open'); overlay.classList.remove('open'); document.body.style.overflow = ''; }

    menuBtn.addEventListener('click', openMenu);
    closeMenuBtn.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);

    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) navbar.style.boxShadow = '0 4px 6px -1px rgba(0,0,0,0.1)';
        else navbar.style.boxShadow = '0 1px 3px rgba(0,0,0,0.05)';
    });
</script>
</body>
</html>