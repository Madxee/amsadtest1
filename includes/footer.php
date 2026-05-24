<?php
/**
 * AMSAD Travel Agency - Footer Include
 * Usage: include 'includes/footer.php';
 */
?>
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="logo">
                    <div class="logo-icon">A</div>
                    <div class="logo-text">
                        <h1>AMSAD</h1>
                        <span>Travel & Tours</span>
                    </div>
                </div>
                <p>Your trusted partner for Hajj & Umrah services, visa processing, flight bookings, and international travel. We make your dream journey a reality.</p>
                <div class="social-links">
                    <a href="<?php echo $SOCIAL['facebook']; ?>" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo $SOCIAL['instagram']; ?>" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo $SOCIAL['tiktok']; ?>" target="_blank" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="<?php echo $SOCIAL['whatsapp']; ?>" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="local-flight.php">Local Flights</a></li>
                    <li><a href="international-flight.php">International Flights</a></li>
                    <li><a href="visa.php">Visa Services</a></li>
                    <li><a href="hajj-umrah.php">Hajj & Umrah</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Services</h4>
                <ul>
                    <li><a href="hajj-umrah.php">Hajj Packages</a></li>
                    <li><a href="hajj-umrah.php">Umrah Packages</a></li>
                    <li><a href="visa.php">Visa Processing</a></li>
                    <li><a href="local-flight.php">Flight Booking</a></li>
                    <li><a href="contact.php">Hotel Reservation</a></li>
                    <li><a href="contact.php">Travel Insurance</a></li>
                </ul>
            </div>
            
            <div class="footer-links footer-contact">
                <h4>Contact Us</h4>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo $APP_ADDRESS; ?></p>
                <p><i class="fas fa-phone"></i> <?php echo $APP_PHONE; ?></p>
                <p><i class="fas fa-envelope"></i> <?php echo $APP_EMAIL; ?></p>
                <p><i class="fas fa-clock"></i> Mon - Sat: 8:00 AM - 6:00 PM</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $APP_NAME; ?>. All rights reserved.</p>
            <p>Designed with <i class="fas fa-heart" style="color: var(--gold);"></i> for exceptional travel experiences</p>
        </div>
    </div>
</footer>
