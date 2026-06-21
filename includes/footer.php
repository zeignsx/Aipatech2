<?php
// footer.php - Modern Vibrant Footer for AIPATECH Energy Limited
?>
<style>
    /* ========== PREMIUM FOOTER STYLES ========== */
    .footer-premium {
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
        position: relative;
        overflow: hidden;
    }

    .footer-premium::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #2563EB, #06B6D4, #8B5CF6, #EC4899, #F97316);
    }

    .footer-premium::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
    }

    .footer-logo-text {
        font-size: 1.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, #FFFFFF, #94A3B8);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        letter-spacing: -0.5px;
    }

    .footer-heading {
        color: white;
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
    }

    .footer-heading::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 40px;
        height: 3px;
        background: linear-gradient(90deg, #2563EB, #8B5CF6);
        border-radius: 3px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 0.75rem;
    }

    .footer-links a {
        color: #94A3B8;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
    }

    .footer-links a:hover {
        color: white;
        transform: translateX(5px);
    }

    .footer-links a i {
        font-size: 0.8rem;
        opacity: 0.7;
    }

    .footer-contact-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 1rem;
        color: #94A3B8;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .footer-contact-item:hover {
        color: white;
        transform: translateX(3px);
    }

    .footer-contact-item i {
        width: 20px;
        margin-top: 3px;
        color: #2563EB;
    }

    .social-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        background: rgba(255,255,255,0.08);
        border-radius: 12px;
        color: #94A3B8;
        transition: all 0.3s ease;
        margin-right: 8px;
    }

    .social-icon:hover {
        background: linear-gradient(135deg, #2563EB, #8B5CF6);
        color: white;
        transform: translateY(-3px);
    }

    .newsletter-input {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 60px;
        padding: 12px 20px;
        width: 100%;
        color: white;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .newsletter-input:focus {
        outline: none;
        border-color: #2563EB;
        background: rgba(255,255,255,0.12);
    }

    .newsletter-input::placeholder {
        color: #64748B;
    }

    .newsletter-btn {
        background: linear-gradient(135deg, #2563EB, #8B5CF6);
        border: none;
        border-radius: 60px;
        padding: 12px 24px;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
    }

    .newsletter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(37,99,235,0.4);
    }

    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,0.08);
        padding: 1.5rem 0;
    }

    .footer-bottom-links a {
        color: #64748B;
        text-decoration: none;
        font-size: 0.8rem;
        transition: color 0.3s ease;
    }

    .footer-bottom-links a:hover {
        color: white;
    }

    .scroll-top-btn {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #2563EB, #8B5CF6);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
        box-shadow: 0 4px 15px rgba(37,99,235,0.3);
    }

    .scroll-top-btn.visible {
        opacity: 1;
        visibility: visible;
    }

    .scroll-top-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(37,99,235,0.4);
    }

    @media (max-width: 768px) {
        .footer-logo-text {
            font-size: 1.5rem;
        }
        .footer-heading {
            margin-top: 1rem;
        }
        .scroll-top-btn {
            width: 40px;
            height: 40px;
            bottom: 20px;
            right: 20px;
        }
    }
</style>

<footer class="footer-premium">
    <div class="container mx-auto px-4 md:px-8 pt-16 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Company Info -->
            <div class="reveal-footer">
                <div class="flex items-center gap-2 mb-4">
                    <i class="fas fa-oil-can text-3xl text-blue-500"></i>
                    <span class="footer-logo-text">AIPATECH</span>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed mb-4">
                    Excellence in oil and gas engineering, delivering world-class solutions for onshore and offshore operations across Nigeria.
                </p>
                <div class="flex gap-2 mt-4">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="reveal-footer" style="animation-delay: 0.1s;">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="index.php"><i class="fas fa-chevron-right"></i> Home</a></li>
                    <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                    <li><a href="services.php"><i class="fas fa-chevron-right"></i> Our Services</a></li>
                    <li><a href="projects.php"><i class="fas fa-chevron-right"></i> Projects</a></li>
                    <li><a href="contact.php"><i class="fas fa-chevron-right"></i> Contact Us</a></li>
                </ul>
            </div>

            <!-- Services Links -->
            <div class="reveal-footer" style="animation-delay: 0.2s;">
                <h4 class="footer-heading">Our Services</h4>
                <ul class="footer-links">
                    <li><a href="services.php"><i class="fas fa-chevron-right"></i> Engineering Design</a></li>
                    <li><a href="services.php"><i class="fas fa-chevron-right"></i> Project Management</a></li>
                    <li><a href="services.php"><i class="fas fa-chevron-right"></i> Pipeline Construction</a></li>
                    <li><a href="services.php"><i class="fas fa-chevron-right"></i> Maintenance Services</a></li>
                    <li><a href="services.php"><i class="fas fa-chevron-right"></i> Safety Solutions</a></li>
                </ul>
            </div>

            <!-- Contact & Newsletter -->
            <div class="reveal-footer" style="animation-delay: 0.3s;">
                <h4 class="footer-heading">Get In Touch</h4>
                <div class="footer-contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Plot 123, Victoria Island, Lagos, Nigeria</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <span>+234 (0) 123 456 7890</span>
                </div>
                <div class="footer-contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>info@aipatech.com.ng</span>
                </div>
                
                <!-- Newsletter -->
                <div class="mt-6">
                    <h4 class="footer-heading" style="margin-bottom: 1rem;">Newsletter</h4>
                    <form id="newsletterForm" class="flex flex-col gap-3">
                        <input type="email" class="newsletter-input" placeholder="Your email address" required>
                        <button type="submit" class="newsletter-btn">
                            <i class="fas fa-paper-plane mr-2"></i> Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom mt-12">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 text-sm">
                    &copy; <?php echo date('Y'); ?> AIPATECH Energy Limited. All rights reserved.
                </p>
                <div class="footer-bottom-links flex gap-6">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                    <a href="#">Cookie Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scroll to Top Button -->
<div class="scroll-top-btn" id="scrollTopBtn">
    <i class="fas fa-arrow-up"></i>
</div>

<script>
// Scroll to Top functionality
const scrollTopBtn = document.getElementById('scrollTopBtn');

window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
        scrollTopBtn.classList.add('visible');
    } else {
        scrollTopBtn.classList.remove('visible');
    }
});

scrollTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Newsletter Form Submission
document.getElementById('newsletterForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const email = this.querySelector('input').value;
    
    // Show success message (you can replace with actual AJAX call)
    alert('Thank you for subscribing to our newsletter!');
    this.reset();
});

// Footer Reveal Animation
const footerObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
            footerObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.reveal-footer').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'all 0.6s ease';
    footerObserver.observe(el);
});

// Add active class style
const style = document.createElement('style');
style.textContent = `
    .reveal-footer.active {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }
`;
document.head.appendChild(style);
</script>

<?php
// Close any open database connections if needed
if (isset($conn) && $conn) {
    mysqli_close($conn);
}
?>