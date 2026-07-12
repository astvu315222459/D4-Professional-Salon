<?php
/**
 * File: index.php
 * Description: Home page for D4 Professional Unisex Salon.
 */
require_once 'database/connection.php';

$pageTitle  = 'D4 Professional Unisex Salon | Home';
$basePath   = '';
$currentPage = 'home';

require_once 'includes/header.php';
require_once 'includes/navbar.php';

// Fetch first 6 active services for the homepage preview
$serviceQuery = "SELECT * FROM services WHERE status = 'active' ORDER BY service_id ASC LIMIT 6";
$serviceResult = $conn->query($serviceQuery);

// Simple icon map so each service card shows a relevant icon
$iconMap = [
    'Keratin Treatment' => 'fa-solid fa-water',
    'Curly Hair Styling' => 'fa-solid fa-wind',
    'Beard Trim' => 'fa-solid fa-user-tie',
    'Shaving' => 'fa-solid fa-scissors',
    "Children's Cut" => 'fa-solid fa-child',
    'Haircut' => 'fa-solid fa-scissors',
    'Hair Colouring' => 'fa-solid fa-palette',
    'Blow Dry' => 'fa-solid fa-wind',
    'Hair Highlighting' => 'fa-solid fa-highlighter',
    'Hair Treatments' => 'fa-solid fa-spa',
    'Online Hair Salon Booking' => 'fa-solid fa-calendar-check',
    'Fringe Trim' => 'fa-solid fa-scissors',
    'Massage' => 'fa-solid fa-hand-holding-heart',
    'Twist Braids' => 'fa-solid fa-braille',
    'Shampoo & Conditioning' => 'fa-solid fa-pump-soap',
    'Hair Straightening' => 'fa-solid fa-ruler',
    'Hairstyling' => 'fa-solid fa-wand-magic-sparkles',
];
?>

<!-- ===================== HERO BANNER ===================== -->
<section class="hero">
    <div class="hero-content">
        <span class="tag">Premium Unisex Salon</span>
        <h1>Look Sharp. Feel <span>Confident.</span></h1>
        <p>Experience premium hair &amp; grooming services at D4 Professional Unisex Salon - where every visit is tailored to make you look and feel your absolute best.</p>
        <div class="hero-btns">
            <a href="booking.php" class="btn">Book Appointment</a>
            <a href="services.php" class="btn btn-outline">Explore Services</a>
        </div>
    </div>
</section>

<!-- ===================== ABOUT SECTION ===================== -->
<section class="about-section">
    <div class="container about-grid">
        <div class="about-img fade-up">
            <i class="fa-solid fa-scissors"></i>
        </div>
        <div class="about-text fade-up">
            <span class="tag">About Us</span>
            <h2>D4 Professional Unisex Salon</h2>
            <p>D4 Professional Unisex Salon has been a trusted name in premium hair and beauty care. Our team of expert stylists blends modern techniques with a personal touch to deliver an experience beyond an ordinary salon visit.</p>
            <p>From classic haircuts to modern colour transformations, keratin treatments to relaxing massages - we offer a complete range of services for men, women and children in a warm, welcoming atmosphere.</p>
            <div class="about-stats">
                <div>
                    <h3>10+</h3>
                    <p>Years Experience</p>
                </div>
                <div>
                    <h3>15k+</h3>
                    <p>Happy Clients</p>
                </div>
                <div>
                    <h3>17</h3>
                    <p>Services Offered</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== SERVICES PREVIEW ===================== -->
<section class="services-section">
    <div class="container">
        <div class="section-title fade-up">
            <span class="tag">What We Offer</span>
            <h2>Our Popular Services</h2>
            <p>Explore a selection of our premium salon services, crafted to give you the perfect look.</p>
        </div>

        <div class="services-grid">
            <?php while ($service = $serviceResult->fetch_assoc()):
                $icon = $iconMap[$service['service_name']] ?? 'fa-solid fa-scissors';
            ?>
            <div class="service-card fade-up">
                <div class="service-icon"><i class="<?php echo $icon; ?>"></i></div>
                <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                <div class="service-meta">
                    <span><i class="fa-solid fa-indian-rupee-sign"></i><?php echo number_format($service['price'], 0); ?></span>
                    <span><i class="fa-regular fa-clock"></i><?php echo $service['duration_mins']; ?> min</span>
                </div>
                <a href="booking.php?service_id=<?php echo $service['service_id']; ?>" class="btn btn-small">Book Now</a>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="view-all-wrap fade-up">
            <a href="services.php" class="btn btn-outline" style="border-color: var(--color-gold); color: var(--color-black);">View All Services</a>
        </div>
    </div>
</section>

<!-- ===================== WHY CHOOSE US ===================== -->
<section class="why-section">
    <div class="container">
        <div class="section-title fade-up">
            <span class="tag">Why Choose Us</span>
            <h2>The D4 Difference</h2>
        </div>
        <div class="why-grid">
            <div class="why-card fade-up">
                <i class="fa-solid fa-award"></i>
                <h3>Expert Stylists</h3>
                <p>Certified professionals with years of hands-on experience.</p>
            </div>
            <div class="why-card fade-up">
                <i class="fa-solid fa-spa"></i>
                <h3>Premium Products</h3>
                <p>We use only trusted, high quality hair &amp; skin care brands.</p>
            </div>
            <div class="why-card fade-up">
                <i class="fa-solid fa-calendar-check"></i>
                <h3>Easy Online Booking</h3>
                <p>Book your slot in seconds with our simple booking system.</p>
            </div>
            <div class="why-card fade-up">
                <i class="fa-solid fa-face-smile"></i>
                <h3>Client Satisfaction</h3>
                <p>Thousands of happy clients trust us for every occasion.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== OPENING HOURS ===================== -->
<section class="hours-section">
    <div class="container">
        <div class="section-title light fade-up">
            <span class="tag">Working Hours</span>
            <h2>Opening Hours</h2>
        </div>
        <div class="hours-grid">
            <div class="hours-card fade-up">
                <i class="fa-regular fa-clock"></i>
                <h4>Monday - Friday</h4>
                <p>9:00 AM - 8:00 PM</p>
            </div>
            <div class="hours-card fade-up">
                <i class="fa-regular fa-clock"></i>
                <h4>Saturday</h4>
                <p>9:00 AM - 9:00 PM</p>
            </div>
            <div class="hours-card fade-up">
                <i class="fa-regular fa-clock"></i>
                <h4>Sunday</h4>
                <p>10:00 AM - 6:00 PM</p>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CONTACT PREVIEW ===================== -->
<section class="contact-section">
    <div class="container">
        <div class="section-title fade-up">
            <span class="tag">Get In Touch</span>
            <h2>Visit Or Contact Us</h2>
        </div>
        <div class="contact-grid">
            <div class="fade-up">
                <div class="contact-info-card">
                    <i class="fa-solid fa-location-dot"></i>
                    <div>
                        <h4>Our Location</h4>
                        <p>123 MG Road, Bengaluru, Karnataka, India</p>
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
            </div>
            <div class="fade-up" style="display:flex; flex-direction:column; justify-content:center; align-items:center; background:var(--color-black); color:#fff; border-radius:14px; padding:40px; text-align:center;">
                <h3 style="margin-bottom:14px;">Ready for a new look?</h3>
                <p style="color:var(--color-gray); margin-bottom:24px;">Book your appointment now and let our experts take care of the rest.</p>
                <a href="booking.php" class="btn">Book Appointment</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
