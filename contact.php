<?php
$page_title = 'Contact Us - AIPATECH Energy Limited | Oil & Gas Engineering Nigeria';

// Fix: Correct path to database.php
require_once __DIR__ . '/config/database.php';

// Initialize variables for form submission
$success_message = '';
$error_message = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_contact'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    if (!empty($name) && !empty($email) && !empty($message)) {
        // Insert into database
        $sql = "INSERT INTO contacts (name, email, phone, service, message, created_at) 
                VALUES ('$name', '$email', '$phone', '$service', '$message', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $success_message = "Thank you for contacting us! We will get back to you within 24 hours.";
            
            // Send email notification (optional - configure with your SMTP settings)
            $to = "info@aipatech.com.ng";
            $subject = "New Contact Form Submission from $name";
            $email_body = "Name: $name\nEmail: $email\nPhone: $phone\nService: $service\n\nMessage:\n$message";
            $headers = "From: $email\r\nReply-To: $email";
            mail($to, $subject, $email_body, $headers);
        } else {
            $error_message = "Something went wrong. Please try again later.";
        }
    } else {
        $error_message = "Please fill in all required fields.";
    }
}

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contact AIPATECH Energy Limited for oil and gas engineering solutions in Nigeria. Get a free quote or consultation today.">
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
            border: none;
            cursor: pointer;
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

        /* ========== CONTACT SECTION ========== */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
        }

        /* Contact Info Cards */
        .contact-info {
            background: #F8FAFC;
            border-radius: 32px;
            padding: 32px;
        }

        .info-card {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 20px 0;
            border-bottom: 1px solid #E2E8F0;
        }

        .info-card:last-child {
            border-bottom: none;
        }

        .info-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .info-icon i {
            font-size: 1.3rem;
            color: white;
        }

        .info-content h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #1E293B;
        }

        .info-content p {
            color: #64748B;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .info-content a {
            color: #2563EB;
            text-decoration: none;
        }

        .info-content a:hover {
            text-decoration: underline;
        }

        /* Social Links */
        .social-section {
            margin-top: 24px;
            padding-top: 24px;
        }

        .social-section h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: #1E293B;
        }

        .social-links {
            display: flex;
            gap: 12px;
        }

        .social-link {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2563EB;
            transition: all 0.3s ease;
            text-decoration: none;
            border: 1px solid #E2E8F0;
        }

        .social-link:hover {
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            color: white;
            transform: translateY(-3px);
        }

        /* Map */
        .map-container {
            margin-top: 24px;
            border-radius: 20px;
            overflow: hidden;
        }

        .map-container iframe {
            width: 100%;
            height: 250px;
            border: none;
        }

        /* Contact Form */
        .contact-form {
            background: white;
            border-radius: 32px;
            padding: 32px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 20px 35px -10px rgba(0, 0, 0, 0.05);
        }

        .form-header {
            margin-bottom: 28px;
        }

        .form-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1E293B;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #64748B;
            font-size: 0.85rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            color: #1E293B;
        }

        .form-group label .required {
            color: #EF4444;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        /* Message Alerts */
        .message-success {
            background: #D1FAE5;
            color: #065F46;
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #10B981;
        }

        .message-error {
            background: #FEE2E2;
            color: #991B1B;
            padding: 16px 20px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #EF4444;
        }

        /* FAQ Section */
        .faq-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-top: 48px;
        }

        .faq-card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .faq-card:hover {
            transform: translateY(-3px);
            border-color: #2563EB;
        }

        .faq-card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #1E293B;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .faq-card h3 i {
            color: #2563EB;
        }

        .faq-card p {
            color: #64748B;
            font-size: 0.85rem;
            line-height: 1.6;
        }

        /* Office Hours */
        .hours-card {
            background: white;
            border-radius: 20px;
            padding: 24px;
            margin-top: 24px;
            border: 1px solid #E2E8F0;
        }

        .hours-card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: #1E293B;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hours-list {
            list-style: none;
        }

        .hours-list li {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #F1F5F9;
        }

        .hours-list li:last-child {
            border-bottom: none;
        }

        .hours-day {
            font-weight: 600;
            color: #1E293B;
        }

        .hours-time {
            color: #64748B;
        }

        /* CTA Section */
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

        /* Footer */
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

        /* Responsive */
        @media (max-width: 1024px) {
            .contact-grid { grid-template-columns: 1fr; gap: 32px; }
            .faq-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .menu-btn { display: block; }
            .page-header h1 { font-size: 2rem; }
            .section-title { font-size: 1.8rem; }
            .faq-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            .cta-card { padding: 40px 24px; }
            .cta-card h2 { font-size: 1.5rem; }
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
            <li><a href="projects.php">Projects</a></li>
            <li><a href="contact.php" class="active">Contact</a></li>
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
        <h1>Get In Touch</h1>
        <p>Reach out to us for inquiries, quotes, or partnership opportunities</p>
    </div>
</section>

<!-- ========== CONTACT SECTION ========== -->
<section class="contact">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Information -->
            <div class="contact-info">
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-content">
                        <h3>Visit Our Office</h3>
                        <p>Plot 123, Victoria Island,<br>Lagos, Nigeria</p>
                    </div>
                </div>
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="info-content">
                        <h3>Call Us</h3>
                        <p><a href="tel:+2341234567890">+234 (0) 123 456 7890</a><br><a href="tel:+2341234567891">+234 (0) 123 456 7891</a></p>
                    </div>
                </div>
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-content">
                        <h3>Email Us</h3>
                        <p><a href="mailto:info@aipatech.com.ng">info@aipatech.com.ng</a><br><a href="mailto:sales@aipatech.com.ng">sales@aipatech.com.ng</a></p>
                    </div>
                </div>
                
                <div class="social-section">
                    <h3>Connect With Us</h3>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Office Hours -->
                <div class="hours-card">
                    <h3><i class="fas fa-clock"></i> Office Hours</h3>
                    <ul class="hours-list">
                        <li><span class="hours-day">Monday - Friday</span><span class="hours-time">8:00 AM - 6:00 PM</span></li>
                        <li><span class="hours-day">Saturday</span><span class="hours-time">9:00 AM - 2:00 PM</span></li>
                        <li><span class="hours-day">Sunday</span><span class="hours-time">Closed</span></li>
                    </ul>
                </div>

                <!-- Map -->
                <div class="map-container">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.621523131481!2d3.420428!3d6.445634!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103bf5c3e6e5b5b5%3A0x7c6b5b5b5b5b5b5b!2sVictoria%20Island%2C%20Lagos!5e0!3m2!1sen!2sng!4v1700000000000!5m2!1sen!2sng" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="contact-form">
                <div class="form-header">
                    <h2>Send Us a Message</h2>
                    <p>Fill out the form below and we'll get back to you as soon as possible</p>
                </div>

                <?php if ($success_message): ?>
                <div class="message-success">
                    <i class="fas fa-check-circle fa-lg"></i>
                    <span><?php echo $success_message; ?></span>
                </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                <div class="message-error">
                    <i class="fas fa-exclamation-circle fa-lg"></i>
                    <span><?php echo $error_message; ?></span>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Your Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-input" required placeholder="John Doe">
                    </div>

                    <div class="form-group">
                        <label>Email Address <span class="required">*</span></label>
                        <input type="email" name="email" class="form-input" required placeholder="john@example.com">
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" class="form-input" placeholder="+234 123 456 7890">
                    </div>

                    <div class="form-group">
                        <label>Service Interested In</label>
                        <select name="service" class="form-select">
                            <option value="">Select a service</option>
                            <option value="Engineering Design">Engineering Design</option>
                            <option value="Project Management">Project Management</option>
                            <option value="Pipeline Construction">Pipeline Construction</option>
                            <option value="Maintenance Services">Maintenance Services</option>
                            <option value="Safety Solutions">Safety Solutions</option>
                            <option value="General Inquiry">General Inquiry</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Your Message <span class="required">*</span></label>
                        <textarea name="message" class="form-textarea" required placeholder="Tell us about your project or inquiry..."></textarea>
                    </div>

                    <button type="submit" name="submit_contact" class="btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ========== FAQ SECTION ========== -->
<section class="faq">
    <div class="container">
        <div class="text-center">
            <span class="section-badge">FAQ</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Got questions? We've got answers</p>
        </div>
        <div class="faq-grid">
            <div class="faq-card">
                <h3><i class="fas fa-clock"></i> What are your response times?</h3>
                <p>We typically respond to all inquiries within 24 business hours. For urgent matters, please call our office directly.</p>
            </div>
            <div class="faq-card">
                <h3><i class="fas fa-handshake"></i> Do you offer free consultations?</h3>
                <p>Yes, we offer free initial consultations to understand your project needs and provide preliminary recommendations.</p>
            </div>
            <div class="faq-card">
                <h3><i class="fas fa-globe"></i> Where do you operate?</h3>
                <p>We operate across Nigeria, with a focus on the Niger Delta region, Lagos, and major oil-producing states.</p>
            </div>
            <div class="faq-card">
                <h3><i class="fas fa-certificate"></i> Are you certified?</h3>
                <p>Yes, we are fully certified with ISO standards and comply with all NCDMB local content requirements.</p>
            </div>
        </div>
    </div>
</section>

<!-- ========== CTA SECTION ========== -->
<section class="cta">
    <div class="container">
        <div class="cta-card">
            <h2>Ready to Partner With Us?</h2>
            <p>Let's discuss how we can help with your next energy project</p>
            <a href="#top" class="btn-primary" style="background: linear-gradient(135deg, #F97316, #EC4899);">Request a Quote <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="footer-logo">
                    <div class="footer-logo-icon"><i class="fas fa-oil-can text-white"></i></div>
                    <div class="footer-logo-text">AIPATECH Energy</div>
                </div>
                <p class="footer-about">Excellence in oil and gas engineering, delivering world-class solutions across Nigeria.</p>
            </div>
            <div>
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="projects.php">Projects</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Our Services</h4>
                <ul class="footer-links">
                    <li><a href="services.php">Engineering Design</a></li>
                    <li><a href="services.php">Project Management</a></li>
                    <li><a href="services.php">Pipeline Construction</a></li>
                    <li><a href="services.php">Maintenance Services</a></li>
                    <li><a href="services.php">Safety Solutions</a></li>
                </ul>
            </div>
            <div>
                <h4>Get In Touch</h4>
                <ul class="footer-links footer-contact">
                    <li><i class="fas fa-map-marker-alt"></i> Plot 123, Victoria Island, Lagos, Nigeria</li>
                    <li><i class="fas fa-phone-alt"></i> +234 (0) 123 456 7890</li>
                    <li><i class="fas fa-envelope"></i> info@aipatech.com.ng</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> AIPATECH Energy Limited. All rights reserved. Proudly Nigerian.</p>
        </div>
    </div>
</footer>

<script>
    // Mobile Menu
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const closeMenuBtn = document.getElementById('closeMenuBtn');
    const overlay = document.getElementById('overlay');

    function openMenu() { 
        mobileMenu.classList.add('open'); 
        overlay.classList.add('open'); 
        document.body.style.overflow = 'hidden'; 
    }

    function closeMenu() { 
        mobileMenu.classList.remove('open'); 
        overlay.classList.remove('open'); 
        document.body.style.overflow = ''; 
    }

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
</body>
</html>