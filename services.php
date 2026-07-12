<?php
/**
 * File: services.php
 * Description: Displays all active services in attractive cards,
 *              each with a "Book Now" button linking to booking.php.
 */
require_once 'database/connection.php';

$pageTitle  = 'Our Services | D4 Professional Unisex Salon';
$basePath   = '';
$currentPage = 'services';

require_once 'includes/header.php';
require_once 'includes/navbar.php';

$serviceQuery  = "SELECT * FROM services WHERE status = 'active' ORDER BY service_id ASC";
$serviceResult = $conn->query($serviceQuery);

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

<section class="page-banner">
    <h1>Our Services</h1>
    <p>Home / Services</p>
</section>

<section class="services-section">
    <div class="container">
        <div class="section-title fade-up">
            <span class="tag">Premium Care</span>
            <h2>Complete Service Menu</h2>
            <p>Choose from our full range of professional hair, beard, and beauty services.</p>
        </div>

        <div class="services-grid">
            <?php if ($serviceResult && $serviceResult->num_rows > 0): ?>
                <?php while ($service = $serviceResult->fetch_assoc()):
                    $icon = $iconMap[$service['service_name']] ?? 'fa-solid fa-scissors';
                ?>
                <div class="service-card fade-up">
                    <div class="service-icon"><i class="<?php echo $icon; ?>"></i></div>
                    <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                    <?php if (!empty($service['description'])): ?>
                        <p style="color:#777; font-size:13px; margin-bottom:10px;"><?php echo htmlspecialchars($service['description']); ?></p>
                    <?php endif; ?>
                    <div class="service-meta">
                        <span><i class="fa-solid fa-indian-rupee-sign"></i><?php echo number_format($service['price'], 0); ?></span>
                        <span><i class="fa-regular fa-clock"></i><?php echo $service['duration_mins']; ?> min</span>
                    </div>
                    <a href="booking.php?service_id=<?php echo $service['service_id']; ?>" class="btn btn-small">Book Now</a>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No services available at the moment. Please check back later.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
