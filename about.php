<?php
$page_title = 'About Us - AIPATECH Energy Limited | Indigenous Oil & Gas Company Nigeria';

// Fix: Correct path to database.php
require_once __DIR__ . '/config/database.php';

function getImage($image_key, $default = 'assets/images/placeholder.jpg') {
    global $conn;
    if (!$conn) return $default;
    
    $result = mysqli_query($conn, "SELECT image_path FROM site_images WHERE image_key = '$image_key' AND status = 'active'");
    if ($result && $row = mysqli_fetch_assoc($result)) {
        return $row['image_path'];
    }
    return $default;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AIPATECH Energy Limited is a leading indigenous Nigerian oil and gas engineering company delivering world-class solutions since 2019.">
    <title><?php echo $page_title; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #FFFFFF; color: #1E293B; line-height: 1.5; overflow-x: hidden; }
        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
        section { padding: 80px 0; }
        
        .section-badge { display: inline-block; padding: 6px 16px; background: rgba(37,99,235,0.1); color: #2563EB; border-radius: 50px; font-size: 0.8rem; font-weight: 600; margin-bottom: 16px; }
        .section-title { font-size: 2.5rem; font-weight: 800; color: #1E293B; margin-bottom: 16px; }
        .section-subtitle { color: #64748B; max-width: 600px; margin: 0 auto; }
        
        .btn-primary { display: inline-flex; align-items: center; gap: 10px; background: linear-gradient(135deg, #2563EB, #7C3AED); color: white; padding: 14px 32px; border-radius: 60px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(37,99,235,0.3); }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(37,99,235,0.4); }
        .btn-outline { display: inline-flex; align-items: center; gap: 10px; background: transparent; border: 2px solid #2563EB; color: #2563EB; padding: 12px 30px; border-radius: 60px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; }
        .btn-outline:hover { background: #2563EB; color: white; transform: translateY(-3px); }
        
        .navbar { position: fixed; top: 0; left: 0; right: 0; background: rgba(255,255,255,0.98); backdrop-filter: blur(10px); box-shadow: 0 1px 3px rgba(0,0,0,0.05); z-index: 1000; padding: 16px 0; }
        .navbar .container { display: flex; justify-content: space-between; align-items: center; }
        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .logo-icon { width: 45px; height: 45px; background: linear-gradient(135deg, #2563EB, #7C3AED); border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .logo-icon i { font-size: 22px; color: white; }
        .logo-text { font-size: 1.3rem; font-weight: 800; color: #0F172A; }
        .logo-text span { color: #2563EB; }
        .nav-links { display: flex; align-items: center; gap: 8px; list-style: none; }
        .nav-links a { padding: 8px 20px; color: #475569; text-decoration: none; font-weight: 500; border-radius: 50px; transition: all 0.3s ease; }
        .nav-links a:hover { background: #F1F5F9; color: #2563EB; }
        .nav-links a.active { background: #2563EB; color: white; }
        .nav-cta { background: linear-gradient(135deg, #2563EB, #7C3AED) !important; color: white !important; }
        .menu-btn { display: none; background: none; border: none; font-size: 24px; cursor: pointer; color: #1E293B; }
        
        .page-header { background: linear-gradient(135deg, #0F172A, #1E293B); padding: 140px 0 80px; text-align: center; color: white; }
        .page-header h1 { font-size: 3rem; font-weight: 800; margin-bottom: 16px; }
        .page-header p { color: #94A3B8; font-size: 1.1rem; max-width: 600px; margin: 0 auto; }
        
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
        .about-content h2 { font-size: 2rem; margin-bottom: 20px; color: #1E293B; }
        .about-content p { color: #64748B; margin-bottom: 20px; line-height: 1.7; }
        .about-image img { width: 100%; border-radius: 32px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
        
        .mission-vision { background: #F8FAFC; }
        .mv-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 32px; max-width: 900px; margin: 48px auto 0; }
        .mv-card { background: white; padding: 32px; border-radius: 28px; border: 1px solid #E2E8F0; transition: all 0.3s ease; text-align: center; }
        .mv-card:hover { transform: translateY(-5px); border-color: #2563EB; box-shadow: 0 20px 30px -15px rgba(0,0,0,0.1); }
        .mv-icon { width: 70px; height: 70px; border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .mv-card h3 { font-size: 1.5rem; margin-bottom: 16px; color: #1E293B; }
        .mv-card p { color: #64748B; line-height: 1.6; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-top: 48px; }
        .stat-card { text-align: center; padding: 32px 24px; background: white; border-radius: 24px; border: 1px solid #E2E8F0; transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-8px); border-color: #2563EB; box-shadow: 0 20px 30px -15px rgba(0,0,0,0.1); }
        .stat-icon { width: 65px; height: 65px; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .stat-card h3 { font-size: 2.2rem; font-weight: 800; color: #1E293B; margin-bottom: 8px; }
        .stat-card p { color: #64748B; font-weight: 500; }
        
        .values-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; margin-top: 48px; }
        .value-card { text-align: center; padding: 32px 24px; background: white; border-radius: 24px; border: 1px solid #E2E8F0; transition: all 0.3s ease; }
        .value-card:hover { transform: translateY(-5px); border-color: #2563EB; }
        .value-icon { width: 65px; height: 65px; border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }
        .value-card h4 { font-size: 1.2rem; font-weight: 700; margin-bottom: 12px; color: #1E293B; }
        .value-card p { color: #64748B; font-size: 0.85rem; }
        
        .leadership-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px; margin-top: 48px; }
        .leader-card { text-align: center; background: white; border-radius: 24px; overflow: hidden; border: 1px solid #E2E8F0; transition: all 0.3s ease; }
        .leader-card:hover { transform: translateY(-5px); box-shadow: 0 20px 30px -15px rgba(0,0,0,0.1); }
        .leader-img { width: 100%; height: 280px; object-fit: cover; background: linear-gradient(135deg, #2563EB, #7C3AED); display: flex; align-items: center; justify-content: center; }
        .leader-img i { font-size: 4rem; color: white; }
        .leader-card h3 { font-size: 1.2rem; margin-top: 20px; margin-bottom: 4px; color: #1E293B; }
        .leader-card p { color: #64748B; font-size: 0.85rem; margin-bottom: 20px; }
        
        .cta-card { background: linear-gradient(135deg, #0F172A, #1E293B); border-radius: 48px; padding: 60px 40px; text-align: center; }
        .cta-card h2 { font-size: 2rem; font-weight: 800; color: white; margin-bottom: 16px; }
        .cta-card p { color: #94A3B8; margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto; }
        
        .footer { background: #0F172A; color: #94A3B8; padding: 60px 0 30px; }
        .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; margin-bottom: 40px; }
        .footer-logo { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        .footer-logo-icon { width: 40px; height: 40px; background: linear-gradient(135deg, #2563EB, #7C3AED); border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .footer-logo-text { font-size: 1.2rem; font-weight: 800; color: white; }
        .footer-about { font-size: 14px; line-height: 1.6; margin-bottom: 20px; }
        .social-links { display: flex; gap: 12px; }
        .social-link { width: 36px; height: 36px; background: rgba(255,255,255,0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #94A3B8; transition: all 0.3s; }
        .social-link:hover { background: #2563EB; color: white; }
        .footer h4 { color: white; font-size: 18px; margin-bottom: 24px; }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 12px; }
        .footer-links a { color: #94A3B8; text-decoration: none; font-size: 14px; transition: color 0.3s; }
        .footer-links a:hover { color: white; }
        .footer-contact li { display: flex; gap: 12px; margin-bottom: 16px; font-size: 14px; }
        .footer-contact i { color: #2563EB; margin-top: 3px; }
        .footer-bottom { text-align: center; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 14px; }
        
        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .values-grid { grid-template-columns: repeat(2, 1fr); }
            .leadership-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .menu-btn { display: block; }
            .about-grid { grid-template-columns: 1fr; }
            .mv-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr; }
            .values-grid { grid-template-columns: 1fr; }
            .leadership-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            section { padding: 50px 0; }
            .section-title { font-size: 1.8rem; }
            .page-header h1 { font-size: 2rem; }
        }
        
        .mobile-menu { position: fixed; top: 0; right: -100%; width: 80%; max-width: 320px; height: 100%; background: white; z-index: 2000; padding: 80px 24px 24px; transition: right 0.3s ease; box-shadow: -5px 0 20px rgba(0,0,0,0.1); }
        .mobile-menu.open { right: 0; }
        .mobile-menu a { display: block; padding: 15px 0; color: #1E293B; text-decoration: none; font-weight: 600; border-bottom: 1px solid #E2E8F0; }
        .mobile-menu .close-btn { position: absolute; top: 20px; right: 20px; background: none; border: none; font-size: 24px; cursor: pointer; }
        .overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1999; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .overlay.open { opacity: 1; visibility: visible; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a href="index.php" class="logo"><div class="logo-icon"><i class="fas fa-oil-can"></i></div><div class="logo-text">AIPATECH <span>Energy</span></div></a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php" class="active">About</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="projects.php">Projects</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="contact.php" class="nav-cta">Get Quote</a></li>
        </ul>
        <button class="menu-btn" id="menuBtn"><i class="fas fa-bars"></i></button>
    </div>
</nav>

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

<section class="page-header">
    <div class="container">
        <h1>About AIPATECH Energy</h1>
        <p>Leading Nigeria's energy sector with indigenous excellence and innovation</p>
    </div>
</section>

<section class="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-content">
                <span class="section-badge">Our Story</span>
                <h2>Powering Nigeria's Energy Future Since 2019</h2>
                <p>AIPATECH Energy Limited (AEL) is a leading indigenous Nigerian oil and gas engineering company, delivering world-class solutions for onshore and offshore operations across the Niger Delta and beyond.</p>
                <p>With a team of over 250 dedicated professionals, we combine local expertise with international standards to provide innovative, safe, and sustainable energy solutions that drive Nigeria's economic growth.</p>
                <p>Our commitment to Nigerian content development, environmental responsibility, and operational excellence has made us a trusted partner for major industry players including Shell, ExxonMobil, and Chevron.</p>
                <a href="contact.php" class="btn-primary" style="margin-top: 16px;">Partner With Us <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="about-image">
                <img src="<?php echo getImage('about_main'); ?>" alt="AIPATECH Energy Operations" onerror="this.src='https://images.pexels.com/photos/2963646/pexels-photo-2963646.jpeg?w=600&h=400&fit=crop'">
            </div>
        </div>
    </div>
</section>

<section class="mission-vision">
    <div class="container">
        <div class="text-center">
            <span class="section-badge">Our Ethos</span>
            <h2 class="section-title">Mission & Vision</h2>
        </div>
        <div class="mv-grid">
            <div class="mv-card"><div class="mv-icon" style="background: linear-gradient(135deg, #2563EB, #7C3AED);"><i class="fas fa-bullseye text-white text-2xl"></i></div><h3>Our Mission</h3><p>To create sustainable value for Nigerian partners through technical excellence, operational safety, and unwavering commitment to local content development.</p></div>
            <div class="mv-card"><div class="mv-icon" style="background: linear-gradient(135deg, #F97316, #EC4899);"><i class="fas fa-eye text-white text-2xl"></i></div><h3>Our Vision</h3><p>To become Nigeria's most trusted indigenous oil & gas service provider, setting benchmarks for excellence and innovation across Africa.</p></div>
        </div>
    </div>
</section>

<section class="stats">
    <div class="container">
        <div class="text-center">
            <span class="section-badge">By The Numbers</span>
            <h2 class="section-title">AIPATECH in Numbers</h2>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #2563EB, #06B6D4);"><i class="fas fa-briefcase text-white text-2xl"></i></div><h3>150+</h3><p>Projects Completed</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #7C3AED, #EC4899);"><i class="fas fa-users text-white text-2xl"></i></div><h3>250+</h3><p>Expert Team Members</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #F97316, #FBBF24);"><i class="fas fa-trophy text-white text-2xl"></i></div><h3>8+</h3><p>Industry Awards</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #10B981, #14B8A6);"><i class="fas fa-heart text-white text-2xl"></i></div><h3>25+</h3><p>Communities Impacted</p></div>
        </div>
    </div>
</section>

<section class="values">
    <div class="container">
        <div class="text-center">
            <span class="section-badge">Our Core Values</span>
            <h2 class="section-title">What We Stand For</h2>
        </div>
        <div class="values-grid">
            <div class="value-card"><div class="value-icon" style="background: linear-gradient(135deg, #2563EB, #06B6D4);"><i class="fas fa-star text-white text-2xl"></i></div><h4>Excellence</h4><p>Striving for the highest standards in everything we do</p></div>
            <div class="value-card"><div class="value-icon" style="background: linear-gradient(135deg, #7C3AED, #EC4899);"><i class="fas fa-handshake text-white text-2xl"></i></div><h4>Integrity</h4><p>Operating with honesty and transparency always</p></div>
            <div class="value-card"><div class="value-icon" style="background: linear-gradient(135deg, #F97316, #FBBF24);"><i class="fas fa-lightbulb text-white text-2xl"></i></div><h4>Innovation</h4><p>Embracing new technologies and solutions</p></div>
            <div class="value-card"><div class="value-icon" style="background: linear-gradient(135deg, #10B981, #14B8A6);"><i class="fas fa-users text-white text-2xl"></i></div><h4>Teamwork</h4><p>Collaborating for greater impact and success</p></div>
        </div>
    </div>
</section>

<section class="leadership">
    <div class="container">
        <div class="text-center">
            <span class="section-badge">Leadership</span>
            <h2 class="section-title">Our Leadership Team</h2>
            <p class="section-subtitle">Experienced professionals driving excellence</p>
        </div>
        <div class="leadership-grid">
            <div class="leader-card"><div class="leader-img"><i class="fas fa-user-tie"></i></div><h3>Engr. Michael Adebayo</h3><p>Chief Executive Officer</p></div>
            <div class="leader-card"><div class="leader-img"><i class="fas fa-user-tie"></i></div><h3>Mrs. Fatima Aliyu</h3><p>Director of Operations</p></div>
            <div class="leader-card"><div class="leader-img"><i class="fas fa-user-tie"></i></div><h3>Dr. Chukwuma Okafor</h3><p>Technical Director</p></div>
        </div>
    </div>
</section>

<section class="cta">
    <div class="container">
        <div class="cta-card">
            <h2>Ready to Work With Us?</h2>
            <p>Join our growing list of satisfied clients and partners</p>
            <a href="contact.php" class="btn-primary" style="background: linear-gradient(135deg, #F97316, #EC4899);">Contact Us Today <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div><div class="footer-logo"><div class="footer-logo-icon"><i class="fas fa-oil-can text-white"></i></div><div class="footer-logo-text">AIPATECH Energy</div></div><p class="footer-about">Excellence in oil and gas engineering, delivering world-class solutions across Nigeria.</p><div class="social-links"><a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a><a href="#" class="social-link"><i class="fab fa-twitter"></i></a><a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a><a href="#" class="social-link"><i class="fab fa-instagram"></i></a></div></div>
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