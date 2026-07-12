<?php
if (!isset($basePath)) { $basePath = ''; }
?>
    <footer class="site-footer">
        <div class="footer-container">

            <div class="footer-col">
                <h3 class="footer-logo">D4 <span>Professional Unisex Salon</span></h3>
                <p>Where style meets elegance. Premium hair &amp; beauty care delivered by expert professionals.</p>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?php echo $basePath; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $basePath; ?>about.php">About Us</a></li>
                    <li><a href="<?php echo $basePath; ?>services.php">Services</a></li>
                    <li><a href="<?php echo $basePath; ?>booking.php">Book Appointment</a></li>
                    <li><a href="<?php echo $basePath; ?>my-bookings.php">My Bookings</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Opening Hours</h4>
                <ul class="hours-list">
                    <li><span>Mon - Fri</span> 9:00 AM - 8:00 PM</li>
                    <li><span>Saturday</span> 9:00 AM - 9:00 PM</li>
                    <li><span>Sunday</span> 10:00 AM - 6:00 PM</li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Contact Us</h4>
                <ul class="contact-list">
                    <li><i class="fa-solid fa-location-dot"></i> 123 MG Road, Bengaluru, Karnataka</li>
                    <li><i class="fa-solid fa-phone"></i> +91 98765 43210</li>
                    <li><i class="fa-solid fa-envelope"></i> info@d4salon.com</li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> D4 Professional Unisex Salon. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="<?php echo $basePath; ?>js/script.js"></script>
</body>
</html>
