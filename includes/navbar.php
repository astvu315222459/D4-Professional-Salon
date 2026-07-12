<?php
/**
 * File: includes/navbar.php
 * Description: Responsive navigation bar shown on every public page.
 * Requires: $basePath and $currentPage to be set by the including page
 *           so the correct links + active states are used.
 */
if (!isset($basePath))    { $basePath = ''; }
if (!isset($currentPage)) { $currentPage = ''; }
?>
<header class="site-header">
    <nav class="navbar">
        <a href="<?php echo $basePath; ?>index.php" class="nav-logo">
            D4 <span>Professional Unisex Salon</span>
        </a>

        <ul class="nav-links" id="navLinks">
            <li><a href="<?php echo $basePath; ?>index.php" class="<?php echo $currentPage === 'home' ? 'active' : ''; ?>">Home</a></li>
            <li><a href="<?php echo $basePath; ?>about.php" class="<?php echo $currentPage === 'about' ? 'active' : ''; ?>">About</a></li>
            <li><a href="<?php echo $basePath; ?>services.php" class="<?php echo $currentPage === 'services' ? 'active' : ''; ?>">Services</a></li>
            <li><a href="<?php echo $basePath; ?>booking.php" class="<?php echo $currentPage === 'booking' ? 'active' : ''; ?>">Book Appointment</a></li>
            <li><a href="<?php echo $basePath; ?>my-bookings.php" class="<?php echo $currentPage === 'my-bookings' ? 'active' : ''; ?>">My Bookings</a></li>
            <li><a href="<?php echo $basePath; ?>contact.php" class="<?php echo $currentPage === 'contact' ? 'active' : ''; ?>">Contact</a></li>
            <li><a href="<?php echo $basePath; ?>admin/login.php" class="nav-admin-btn">Admin</a></li>
        </ul>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </nav>
</header>
