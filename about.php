<?php
/**
 * File: about.php
 * Description: About Us page for D4 Professional Unisex Salon.
 */
$pageTitle  = 'About Us | D4 Professional Unisex Salon';
$basePath   = '';
$currentPage = 'about';

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>

<section class="page-banner">
    <h1>About Us</h1>
    <p>Home / About</p>
</section>

<section class="about-section">
    <div class="container about-grid">
        <div class="about-img fade-up">
            <i class="fa-solid fa-scissors"></i>
        </div>
        <div class="about-text fade-up">
            <span class="tag">Our Story</span>
            <h2>Crafting Confidence Since Day One</h2>
            <p>D4 Professional Unisex Salon was founded with a simple vision: to provide every client - man, woman or child - with a premium grooming experience in a warm, professional environment.</p>
            <p>Our team of certified stylists, colourists and grooming experts are continually trained on the latest techniques and trends, ensuring you always leave looking your absolute best.</p>
            <p>From a quick beard trim to a full keratin transformation, every service at D4 is delivered with precision, care, and a passion for style.</p>
            <div class="about-stats">
                <div><h3>10+</h3><p>Years Experience</p></div>
                <div><h3>15k+</h3><p>Happy Clients</p></div>
                <div><h3>5</h3><p>Expert Stylists</p></div>
            </div>
        </div>
    </div>
</section>

<section class="why-section">
    <div class="container">
        <div class="section-title fade-up">
            <span class="tag">Our Mission</span>
            <h2>What Drives Us</h2>
        </div>
        <div class="why-grid">
            <div class="why-card fade-up">
                <i class="fa-solid fa-heart"></i>
                <h3>Passion For Style</h3>
                <p>We treat every haircut and style as a form of art.</p>
            </div>
            <div class="why-card fade-up">
                <i class="fa-solid fa-shield-halved"></i>
                <h3>Hygiene First</h3>
                <p>Sterilised tools and clean workstations for every client.</p>
            </div>
            <div class="why-card fade-up">
                <i class="fa-solid fa-users"></i>
                <h3>For Everyone</h3>
                <p>Unisex services designed for men, women, and children alike.</p>
            </div>
            <div class="why-card fade-up">
                <i class="fa-solid fa-star"></i>
                <h3>Consistent Quality</h3>
                <p>The same premium experience, every single visit.</p>
            </div>
        </div>
    </div>
</section>

<section class="contact-section" style="padding-top:0;">
    <div class="container" style="text-align:center;">
        <a href="booking.php" class="btn">Book Your Appointment Today</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
