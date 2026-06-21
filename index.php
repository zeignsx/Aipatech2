<?php
$page_title = 'AIPATECH Energy Limited - Excellence in Oil & Gas Engineering | Nigeria';
require_once 'config/database.php';

// Function to get image from database
function getImage($image_key, $default = 'assets/images/placeholder.jpg') {
    global $conn;
    $result = mysqli_query($conn, "SELECT image_path FROM site_images WHERE image_key = '$image_key' AND status = 'active'");
    if ($row = mysqli_fetch_assoc($result)) {
        return $row['image_path'];
    }
    return $default;
}

// Get services from database
$services_result = mysqli_query($conn, "SELECT * FROM services ORDER BY id ASC");
$services = [];
while ($row = mysqli_fetch_assoc($services_result)) {
    $services[] = $row;
}

// Get projects from database
$projects_result = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC LIMIT 4");
$projects = [];
while ($row = mysqli_fetch_assoc($projects_result)) {
    $projects[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AIPATECH Energy Limited - Excellence in Oil & Gas Engineering | Nigeria</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* ========== RESET & BASE ========== */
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

        .nav-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #1E293B;
        }

        /* ========== HERO SECTION ========== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #F8FAFC 0%, #EFF6FF 50%, #F0FDF4 100%);
            padding-top: 80px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(37, 99, 235, 0.1);
            padding: 6px 16px;
            border-radius: 50px;
            margin-bottom: 24px;
        }

        .hero-badge span {
            width: 8px;
            height: 8px;
            background: #2563EB;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .hero h1 {
            font-size: 56px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 24px;
        }

        .gradient-text {
            background: linear-gradient(135deg, #2563EB, #7C3AED, #EC4899);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero p {
            font-size: 18px;
            color: #64748B;
            margin-bottom: 32px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 48px;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            padding-top: 32px;
            border-top: 1px solid #E2E8F0;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 800;
            color: #1E293B;
        }

        .stat-label {
            font-size: 14px;
            color: #64748B;
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            width: 100%;
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .floating-card {
            position: absolute;
            background: white;
            border-radius: 20px;
            padding: 16px 20px;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .floating-card-1 {
            bottom: -20px;
            left: -20px;
        }

        .floating-card-2 {
            top: -20px;
            right: -20px;
        }

        .card-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-icon.blue { background: linear-gradient(135deg, #2563EB, #06B6D4); }
        .card-icon.orange { background: linear-gradient(135deg, #F97316, #EC4899); }

        /* ========== STATS SECTION ========== */
        .stats {
            background: white;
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
            transform: translateY(-8px);
            border-color: #2563EB;
            box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .stat-card h3 {
            font-size: 36px;
            font-weight: 800;
            color: #1E293B;
            margin-bottom: 8px;
        }

        .stat-card p {
            color: #64748B;
            font-weight: 500;
        }

        /* ========== MISSION SECTION ========== */
        .mission {
            background: #F8FAFC;
        }

        .mission-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 32px;
            max-width: 900px;
            margin: 48px auto 0;
        }

        .mission-card {
            background: white;
            padding: 32px;
            border-radius: 28px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .mission-card:hover {
            transform: translateY(-5px);
            border-color: #2563EB;
            box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.1);
        }

        .mission-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
        }

        .mission-card h3 {
            font-size: 24px;
            margin-bottom: 16px;
            color: #1E293B;
        }

        .mission-card p {
            color: #64748B;
            line-height: 1.6;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 60px;
        }

        .value-card {
            text-align: center;
            padding: 24px;
            background: white;
            border-radius: 20px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .value-card:hover {
            transform: translateY(-5px);
            border-color: #2563EB;
        }

        .value-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .value-card h4 {
            font-size: 18px;
            font-weight: 700;
            color: #1E293B;
        }

        /* ========== SERVICES SECTION ========== */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 48px;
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
            width: 65px;
            height: 65px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .service-card h3 {
            font-size: 20px;
            margin-bottom: 12px;
            color: #1E293B;
        }

        .service-card p {
            color: #64748B;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .service-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        /* ========== PROJECTS SECTION ========== */
        .projects {
            background: #F8FAFC;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-top: 48px;
        }

        .project-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            border: 1px solid #E2E8F0;
            position: relative;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.1);
        }

        .project-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .project-status {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
            color: white;
        }

        .status-completed { background: #10B981; }
        .status-ongoing { background: #F97316; }
        .status-planning { background: #3B82F6; }

        .project-content {
            padding: 20px;
        }

        .project-content h3 {
            font-size: 18px;
            margin-bottom: 6px;
            color: #1E293B;
        }

        .project-content p {
            color: #64748B;
            font-size: 13px;
        }

        .project-location {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            color: #94A3B8;
            font-size: 12px;
        }

        /* ========== TESTIMONIALS ========== */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 48px;
        }

        .testimonial-card {
            background: white;
            padding: 28px;
            border-radius: 24px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 30px -15px rgba(0, 0, 0, 0.1);
        }

        .stars {
            color: #FBBF24;
            margin-bottom: 20px;
        }

        .testimonial-card p {
            color: #475569;
            font-style: italic;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
        }

        .author-name {
            font-weight: 700;
            color: #1E293B;
        }

        .author-title {
            font-size: 13px;
            color: #64748B;
        }

        /* ========== CLIENTS ========== */
        .clients {
            background: #F8FAFC;
        }

        .clients-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
            margin-top: 48px;
        }

        .client-logo {
            background: white;
            padding: 20px 30px;
            border-radius: 16px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .client-logo:hover {
            transform: translateY(-3px);
            border-color: #2563EB;
        }

        .client-logo img {
            max-height: 40px;
            opacity: 0.6;
            transition: opacity 0.3s;
        }

        .client-logo:hover img {
            opacity: 1;
        }

        /* ========== CTA ========== */
        .cta-card {
            background: linear-gradient(135deg, #0F172A, #1E293B);
            border-radius: 48px;
            padding: 60px 40px;
            text-align: center;
        }

        .cta-card h2 {
            font-size: 36px;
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

        .cta-buttons {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-cta {
            background: linear-gradient(135deg, #F97316, #EC4899);
            color: white;
        }

        .btn-cta-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
        }

        .btn-cta-outline:hover {
            background: white;
            color: #0F172A;
            border-color: white;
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
            .hero h1 { font-size: 44px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .services-grid { grid-template-columns: repeat(2, 1fr); }
            .projects-grid { grid-template-columns: repeat(2, 1fr); }
            .testimonials-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .menu-btn { display: block; }
            .hero-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 36px; }
            .mission-grid { grid-template-columns: 1fr; }
            .values-grid { grid-template-columns: repeat(2, 1fr); }
            .services-grid { grid-template-columns: 1fr; }
            .projects-grid { grid-template-columns: 1fr; }
            .testimonials-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            .floating-card { display: none; }
            section { padding: 50px 0; }
            .section-title { font-size: 1.8rem; }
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
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="services.php">Services</a></li>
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

<!-- ========== HERO SECTION ========== -->
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div>
                <div class="hero-badge"><span></span> 🇳🇬 Indigenous Excellence Since 2019</div>
                <h1>Powering Nigeria's <span class="gradient-text">Energy Future</span></h1>
                <p>AIPATECH Energy Limited delivers world-class engineering solutions for onshore and offshore operations across Nigeria.</p>
                <div class="hero-buttons">
                    <a href="#services" class="btn-primary"><i class="fas fa-rocket"></i> Explore Services</a>
                    <a href="contact.php" class="btn-outline"><i class="fas fa-headset"></i> Talk to Team</a>
                </div>
                <div class="hero-stats">
                    <div><div class="stat-number">150+</div><div class="stat-label">Projects</div></div>
                    <div><div class="stat-number">250+</div><div class="stat-label">Experts</div></div>
                    <div><div class="stat-number">25+</div><div class="stat-label">Communities</div></div>
                </div>
            </div>
            <div class="hero-image">
                <img src="<?php echo getImage('hero_main'); ?>" alt="Oil Rig" onerror="this.src='https://images.pexels.com/photos/2963646/pexels-photo-2963646.jpeg?w=600&h=600&fit=crop'">
                <div class="floating-card floating-card-1">
                    <div class="card-icon blue"><i class="fas fa-chart-line text-white"></i></div>
                    <div><small style="color:#64748B">Local Content</small><br><strong>+245%</strong></div>
                </div>
                <div class="floating-card floating-card-2">
                    <div class="card-icon orange"><i class="fas fa-trophy text-white"></i></div>
                    <div><small style="color:#64748B">Awards</small><br><strong>8+</strong></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== STATISTICS SECTION ========== -->
<section class="stats">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #2563EB, #06B6D4);"><i class="fas fa-oil-can text-white text-2xl"></i></div><h3>500K+</h3><p>Barrels/Day</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #7C3AED, #EC4899);"><i class="fas fa-shield-alt text-white text-2xl"></i></div><h3>2.5M+</h3><p>Safety Hours</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #F97316, #FBBF24);"><i class="fas fa-smile text-white text-2xl"></i></div><h3>98%</h3><p>Satisfaction</p></div>
            <div class="stat-card"><div class="stat-icon" style="background: linear-gradient(135deg, #10B981, #14B8A6);"><i class="fas fa-globe-africa text-white text-2xl"></i></div><h3>15+</h3><p>Locations</p></div>
        </div>
    </div>
</section>

<!-- ========== MISSION & VISION ========== -->
<section class="mission">
    <div class="container">
        <div class="text-center"><span class="section-badge">Our Ethos</span><h2 class="section-title">Mission & Vision</h2><p class="section-subtitle">Driving indigenous excellence in Nigeria's oil and gas sector</p></div>
        <div class="mission-grid">
            <div class="mission-card"><div class="mission-icon" style="background: linear-gradient(135deg, #2563EB, #7C3AED);"><i class="fas fa-bullseye text-white text-2xl"></i></div><h3>Our Mission</h3><p>To create sustainable value for Nigerian partners through technical excellence, operational safety, and unwavering commitment to local content development.</p></div>
            <div class="mission-card"><div class="mission-icon" style="background: linear-gradient(135deg, #F97316, #EC4899);"><i class="fas fa-eye text-white text-2xl"></i></div><h3>Our Vision</h3><p>To become Nigeria's most trusted indigenous oil & gas service provider, setting benchmarks for excellence and innovation across Africa.</p></div>
        </div>
        <div class="values-grid">
            <div class="value-card"><div class="value-icon" style="background: linear-gradient(135deg, #2563EB, #06B6D4);"><i class="fas fa-star text-white"></i></div><h4>Excellence</h4></div>
            <div class="value-card"><div class="value-icon" style="background: linear-gradient(135deg, #7C3AED, #EC4899);"><i class="fas fa-handshake text-white"></i></div><h4>Integrity</h4></div>
            <div class="value-card"><div class="value-icon" style="background: linear-gradient(135deg, #F97316, #FBBF24);"><i class="fas fa-lightbulb text-white"></i></div><h4>Innovation</h4></div>
            <div class="value-card"><div class="value-icon" style="background: linear-gradient(135deg, #10B981, #14B8A6);"><i class="fas fa-users text-white"></i></div><h4>Teamwork</h4></div>
        </div>
    </div>
</section>

<!-- ========== SERVICES SECTION ========== -->
<section id="services" class="services">
    <div class="container">
        <div class="text-center"><span class="section-badge">What We Do</span><h2 class="section-title">Our Premium Services</h2><p class="section-subtitle">Comprehensive solutions for Nigeria's energy industry</p></div>
        <div class="services-grid">
            <?php $colors = [['#2563EB','#06B6D4'], ['#7C3AED','#EC4899'], ['#F97316','#FBBF24'], ['#10B981','#14B8A6'], ['#EF4444','#F97316'], ['#6366F1','#8B5CF6']]; $i = 0; foreach($services as $service): ?>
            <div class="service-card"><div class="service-content"><div class="service-icon" style="background: linear-gradient(135deg, <?php echo $colors[$i % 6][0]; ?>, <?php echo $colors[$i % 6][1]; ?>);"><i class="fas <?php echo $service['icon']; ?> text-white text-2xl"></i></div><h3><?php echo htmlspecialchars($service['service_name']); ?></h3><p><?php echo htmlspecialchars(substr($service['description'], 0, 100)); ?>...</p></div><img src="<?php echo getImage('service_' . ($i+1)); ?>" class="service-img" alt="<?php echo htmlspecialchars($service['service_name']); ?>"></div>
            <?php $i++; endforeach; ?>
        </div>
        <div class="text-center mt-12"><a href="services.php" class="btn-outline">View All Services <i class="fas fa-arrow-right"></i></a></div>
    </div>
</section>

<!-- ========== PROJECTS SECTION ========== -->
<section class="projects">
    <div class="container">
        <div class="text-center"><span class="section-badge">Our Portfolio</span><h2 class="section-title">Flagship Projects</h2><p class="section-subtitle">Delivering excellence for industry leaders</p></div>
        <div class="projects-grid">
            <?php $j = 1; foreach($projects as $project): ?>
            <div class="project-card"><img src="<?php echo getImage('project_' . $j); ?>" class="project-img" alt="<?php echo htmlspecialchars($project['client']); ?>"><span class="project-status <?php echo $project['status'] == 'Completed' ? 'status-completed' : ($project['status'] == 'Ongoing' ? 'status-ongoing' : 'status-planning'); ?>"><?php echo $project['status']; ?></span><div class="project-content"><h3><?php echo htmlspecialchars($project['client']); ?></h3><p><?php echo htmlspecialchars($project['project_name']); ?></p><div class="project-location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($project['location']); ?></div></div></div>
            <?php $j++; endforeach; ?>
        </div>
        <div class="text-center mt-12"><a href="projects.php" class="btn-primary">View All Projects <i class="fas fa-arrow-right"></i></a></div>
    </div>
</section>

<!-- ========== TESTIMONIALS ========== -->
<section class="testimonials">
    <div class="container">
        <div class="text-center"><span class="section-badge">Testimonials</span><h2 class="section-title">What Our Clients Say</h2><p class="section-subtitle">Trusted by Nigeria's energy industry leaders</p></div>
        <div class="testimonials-grid">
            <div class="testimonial-card"><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p>"AIPATECH delivered exceptional results on our Bonga platform project. Their technical expertise and commitment to safety are unmatched."</p><div class="testimonial-author"><div class="author-avatar">JD</div><div><div class="author-name">John Duru</div><div class="author-title">Shell Nigeria</div></div></div></div>
            <div class="testimonial-card"><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p>"Their corrosion control solutions have significantly extended our equipment lifespan. AIPATECH is now our preferred partner."</p><div class="testimonial-author"><div class="author-avatar">MO</div><div><div class="author-name">Mary Okonkwo</div><div class="author-title">ExxonMobil</div></div></div></div>
            <div class="testimonial-card"><div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div><p>"AIPATECH's dedication to Nigerian content development and safety standards sets them apart. A truly world-class indigenous company."</p><div class="testimonial-author"><div class="author-avatar">RA</div><div><div class="author-name">Rasheed Adebayo</div><div class="author-title">Chevron Nigeria</div></div></div></div>
        </div>
    </div>
</section>

<!-- ========== CLIENTS ========== -->
<section class="clients">
    <div class="container">
        <div class="text-center"><span class="section-badge">Our Partners</span><h2 class="section-title">Trusted By Industry Leaders</h2></div>
        <div class="clients-grid">
            <?php for($k = 1; $k <= 6; $k++): ?>
            <div class="client-logo"><img src="<?php echo getImage('client_' . $k); ?>" alt="Client Logo"></div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ========== CTA ========== -->
<section class="cta">
    <div class="container">
        <div class="cta-card"><h2>Ready to Transform Your Operations?</h2><p>Partner with AIPATECH Energy Limited for world-class engineering solutions in Nigeria's oil & gas industry.</p><div class="cta-buttons"><a href="contact.php" class="btn-primary btn-cta"><i class="fas fa-envelope"></i> Contact Our Team</a><a href="services.php" class="btn-outline btn-cta-outline"><i class="fas fa-download"></i> Download Brochure</a></div></div>
    </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div><div class="footer-logo"><div class="footer-logo-icon"><i class="fas fa-oil-can text-white"></i></div><div class="footer-logo-text">AIPATECH Energy</div></div><p class="footer-about">Excellence in oil and gas engineering, delivering world-class solutions across Nigeria.</p><div class="social-links"><a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a><a href="#" class="social-link"><i class="fab fa-twitter"></i></a><a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a><a href="#" class="social-link"><i class="fab fa-instagram"></i></a></div></div>
            <div><h4>Quick Links</h4><ul class="footer-links"><li><a href="index.php">Home</a></li><li><a href="about.php">About Us</a></li><li><a href="services.php">Services</a></li><li><a href="projects.php">Projects</a></li><li><a href="contact.php">Contact</a></li></ul></div>
            <div><h4>Our Services</h4><ul class="footer-links"><li><a href="services.php">Engineering Design</a></li><li><a href="services.php">Project Management</a></li><li><a href="services.php">Pipeline Construction</a></li><li><a href="services.php">Maintenance</a></li><li><a href="services.php">Safety Solutions</a></li></ul></div>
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

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) target.scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>
</body>
</html>