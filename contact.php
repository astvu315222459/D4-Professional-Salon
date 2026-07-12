<?php
/**
 * File: contact.php
 * Description: Contact page with salon details and a simple contact
 *              form (message sending can be wired to email/DB later).
 */
$pageTitle   = 'Contact Us | D4 Professional Unisex Salon';
$basePath    = '';
$currentPage = 'contact';

$formSubmitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // NOTE: This is a simple front-end confirmation only.
    // To actually send emails, integrate PHP's mail() or PHPMailer here.
    $formSubmitted = true;
}

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<section class="page-banner">
    <h1>Contact Us</h1>
    <p>Home / Contact</p>
</section>

<section class="contact-section">
    <div class="container">
        <div class="contact-grid">

            <div class="fade-up">
                <div class="contact-info-card">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <h4>Our Location</h4>
                        <p>123 MG Road, Bengaluru, Karnataka, India - 560001</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <h4>Call Us</h4>
                        <p>+91 98765 43210</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <h4>Email Us</h4>
                        <p>info@d4salon.com</p>
                    </div>
                </div>
                <div class="contact-info-card">
                    <i class="fa-regular fa-clock"></i>
                    <div>
                        <h4>Working Hours</h4>
                        <p>Mon-Fri: 9AM-8PM | Sat: 9AM-9PM | Sun: 10AM-6PM</p>
                    </div>
                </div>

                <div class="map-frame fade-up">
                    <iframe src="https://maps.google.com/maps?q=Bengaluru&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <div class="contact-form-box fade-up">
                <h3 style="margin-bottom:8px;">Send Us A Message</h3>
                <p style="color:#666; margin-bottom:25px;">Have a question? Fill out the form and we'll get back to you.</p>

                <?php if ($formSubmitted): ?>
                    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> Thank you! Your message has been received. We'll contact you soon.</div>
                <?php endif; ?>

                <form method="POST" action="contact.php">
                    <div class="form-group">
                        <label for="name">Your Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" placeholder="Enter your name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" placeholder="Subject">
                    </div>
                    <div class="form-group">
                        <label for="message">Message <span class="required">*</span></label>
                        <textarea id="message" name="message" placeholder="Write your message..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-block">Send Message</button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
