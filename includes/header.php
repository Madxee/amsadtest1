<?php
/**
 * AMSAD Travel Agency - Header Include
 * Usage: include 'includes/header.php';
 */
?>
<header class="header" id="header">
    <div class="container header-inner">
        <a href="index.php" class="logo">
            <div class="logo-icon">A</div>
            <div class="logo-text">
                <h1>AMSAD</h1>
                <span>Travel & Tours</span>
            </div>
        </a>
        
        <nav class="nav" id="mainNav">
            <a href="index.php" class="<?php echo $pageTitle === 'Home' ? 'active' : ''; ?>">Home</a>
            <a href="about.php" class="<?php echo $pageTitle === 'About' ? 'active' : ''; ?>">About</a>
            <a href="local-flight.php" class="<?php echo $pageTitle === 'Local Flights' ? 'active' : ''; ?>">Local Flights</a>
            <a href="international-flight.php" class="<?php echo $pageTitle === 'International Flights' ? 'active' : ''; ?>">International</a>
            <a href="visa.php" class="<?php echo $pageTitle === 'Visa' ? 'active' : ''; ?>">Visa</a>
            <a href="hajj-umrah.php" class="<?php echo $pageTitle === 'Hajj & Umrah' ? 'active' : ''; ?>">Hajj & Umrah</a>
            <a href="contact.php" class="<?php echo $pageTitle === 'Contact' ? 'active' : ''; ?>">Contact</a>
            <a href="local-flight.php" class="nav-cta">Book Now</a>
        </nav>
        
        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
            <i class="fas fa-bars"></i>
        </button>
    </div>
</header>
