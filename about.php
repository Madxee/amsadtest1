<?php
require_once 'config.php';

$pageTitle = 'About';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo $APP_NAME; ?></title>
    <meta name="description" content="Learn about AMSAD Travel Agency And Tours Ltd - your trusted partner for Hajj, Umrah, visa services and international travel since 2010.">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>About AMSAD</h1>
        <p>Your trusted travel partner with over a decade of excellence</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span>About Us</span>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="section-padding">
    <div class="container">
        <div class="about-content">
            <div class="about-image">
                <img src="assets/images/about-office.jpg" alt="AMSAD Travel Office">
            </div>
            <div class="about-text">
                <h2>Leading Travel Agency in Nigeria</h2>
                <p>AMSAD Travel Agency And Tours Ltd is a premier travel management company based in Abuja, Nigeria. Since our establishment, we have been dedicated to providing exceptional travel services that combine quality, affordability, and reliability.</p>
                <p>We specialize in Hajj and Umrah services, visa processing, flight bookings, and international tour packages. Our team of experienced travel consultants works tirelessly to ensure every journey is seamless and memorable.</p>
                <p>With strong partnerships with leading airlines, hotels, and service providers worldwide, we offer comprehensive travel solutions tailored to meet the unique needs of each client.</p>
                
                <div class="values-grid">
                    <div class="value-item">
                        <i class="fas fa-bullseye"></i>
                        <div>
                            <h4>Our Mission</h4>
                            <p>To provide world-class travel services that exceed expectations and create lasting memories.</p>
                        </div>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-eye"></i>
                        <div>
                            <h4>Our Vision</h4>
                            <p>To be the most trusted and preferred travel agency in Africa and beyond.</p>
                        </div>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-handshake"></i>
                        <div>
                            <h4>Integrity</h4>
                            <p>We operate with honesty and transparency in all our dealings.</p>
                        </div>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-star"></i>
                        <div>
                            <h4>Excellence</h4>
                            <p>We strive for excellence in every service we provide.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="features section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Why Travel With Us</h2>
            <p>Experience the AMSAD difference on every journey</p>
        </div>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>Licensed & Accredited</h3>
                <p>Fully licensed by NAHCON and NCAA with all required certifications for Hajj, Umrah, and air travel operations.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3>Expert Team</h3>
                <p>Our travel consultants have decades of combined experience in the travel and tourism industry.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3>Competitive Pricing</h3>
                <p>We negotiate the best rates with our partners to ensure you get maximum value for your budget.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our dedicated support team is always available to assist you before, during, and after your trip.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section-padding" style="background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Meet Our Team</h2>
            <p>Dedicated professionals committed to your travel success</p>
        </div>
        <div class="about-content" style="margin-top: 40px;">
            <div class="about-text">
                <h2>Experienced Travel Experts</h2>
                <p>Our team comprises seasoned travel professionals who are passionate about creating unforgettable travel experiences. From our travel consultants to our customer service representatives, every team member is dedicated to ensuring your journey is smooth and enjoyable.</p>
                <p>We continuously train our staff on the latest travel trends, destination knowledge, and customer service best practices to maintain our high standards of service delivery.</p>
                <p>Whether you need assistance with visa applications, flight bookings, or planning a pilgrimage, our team is here to guide you every step of the way.</p>
                <a href="contact.php" class="btn btn-primary mt-20">Get in Touch</a>
            </div>
            <div class="about-image">
                <img src="assets/images/about-team.jpg" alt="AMSAD Travel Team">
            </div>
        </div>
    </div>
</section>

<!-- Certifications -->
<section class="section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Our Certifications</h2>
            <p>Accredited and recognized by leading industry bodies</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h3>NAHCON Licensed</h3>
                <p>Licensed by the National Hajj Commission of Nigeria for Hajj and Umrah operations.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-plane-departure"></i>
                </div>
                <h3>NCAA Accredited</h3>
                <p>Accredited by the Nigerian Civil Aviation Authority for air travel operations.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-globe-africa"></i>
                </div>
                <h3>IATA Member</h3>
                <p>Proud member of the International Air Transport Association for global standards.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>NTDC Registered</h3>
                <p>Registered with the Nigerian Tourism Development Corporation for tour operations.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<!-- WhatsApp Float -->
<div class="whatsapp-float">
    <a href="<?php echo $SOCIAL['whatsapp']; ?>" target="_blank" title="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
</div>

<div class="social-float">
    <a href="<?php echo $SOCIAL['instagram']; ?>" class="instagram" target="_blank"><i class="fab fa-instagram"></i></a>
    <a href="<?php echo $SOCIAL['tiktok']; ?>" class="tiktok" target="_blank"><i class="fab fa-tiktok"></i></a>
    <a href="<?php echo $SOCIAL['facebook']; ?>" class="facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>
