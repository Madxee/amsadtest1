<?php
require_once 'config.php';

// Get counts for stats
$destinationsCount = 20;
$routesCount = getCount($conn, 'local_routes');
$airlinesCount = getCount($conn, 'airlines');
$happyClients = 5000;

// Get visa types
$visaTypes = [];
$visaResult = $conn->query("SELECT * FROM visa_types WHERE status = 1 ORDER BY id");
if ($visaResult) {
    while ($row = $visaResult->fetch_assoc()) {
        $visaTypes[] = $row;
    }
}

// Get airlines
$airlines = [];
$airlinesResult = $conn->query("SELECT * FROM airlines WHERE status = 1 ORDER BY name");
if ($airlinesResult) {
    while ($row = $airlinesResult->fetch_assoc()) {
        $airlines[] = $row;
    }
}

// Get routes for dropdown
$routes = [];
$routesResult = $conn->query("SELECT * FROM local_routes WHERE status = 1 ORDER BY route_code");
if ($routesResult) {
    while ($row = $routesResult->fetch_assoc()) {
        $routes[] = $row;
    }
}

// Get destinations for display
$destinations = [
    ['name' => 'Dubai', 'country' => 'United Arab Emirates', 'image' => 'assets/images/dest-dubai.jpg'],
    ['name' => 'Cairo', 'country' => 'Egypt', 'image' => 'assets/images/dest-egypt.jpg'],
    ['name' => 'Makkah', 'country' => 'Saudi Arabia', 'image' => 'assets/images/dest-makkah.jpg'],
    ['name' => 'Lagos', 'country' => 'Nigeria', 'image' => 'assets/images/dest-lagos.jpg'],
    ['name' => 'London', 'country' => 'United Kingdom', 'image' => 'assets/images/dest-london.jpg'],
    ['name' => 'Abuja', 'country' => 'Nigeria', 'image' => 'assets/images/dest-lagos.jpg'],
];

// Get packages for display
$packages = [
    ['name' => 'Hajj Package', 'price' => 3500000, 'features' => ['Return Flight Tickets', '5 Star Hotel Accommodation', 'VIP Transport Service', 'Guided Tours', 'Meals Included', 'Travel Insurance'], 'featured' => true],
    ['name' => 'Umrah Package', 'price' => 1500000, 'features' => ['Return Flight Tickets', '4 Star Hotel Near Haram', 'Airport Transfers', 'Guided Ziyarah', 'Breakfast Included', 'Visa Processing'], 'featured' => false],
    ['name' => 'Ramadan Package', 'price' => 1800000, 'features' => ['Return Flight Tickets', 'Iftar & Suhoor Meals', 'Hotel Accommodation', 'Daily Transport', 'Religious Guidance', 'Visa Processing'], 'featured' => false],
];

$pageTitle = 'Home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $APP_NAME; ?> - <?php echo $APP_TAGLINE; ?></title>
    <meta name="description" content="AMSAD Travel Agency And Tours Ltd - Your trusted partner for Hajj & Umrah, Visa Services, Flight Booking, and International Travel.">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container hero-content">
        <div class="hero-text">
            <h1>Your Journey Begins <span>Here</span></h1>
            <p>Experience seamless travel with AMSAD - your trusted partner for Hajj & Umrah, visa processing, flight bookings, and unforgettable journeys worldwide.</p>
            <div class="hero-btns">
                <a href="local-flight.php" class="btn btn-gold">Book a Flight</a>
                <a href="hajj-umrah.php" class="btn btn-outline" style="color: white; border-color: white;">Hajj & Umrah</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="assets/images/hero-bg.jpg" alt="AMSAD Travel - Global Journeys">
        </div>
    </div>
    <div class="container">
        <div class="hero-stats">
            <div class="stat-item">
                <h3><?php echo $destinationsCount; ?>+</h3>
                <p>Destinations</p>
            </div>
            <div class="stat-item">
                <h3><?php echo $routesCount; ?>+</h3>
                <p>Flight Routes</p>
            </div>
            <div class="stat-item">
                <h3><?php echo $airlinesCount; ?>+</h3>
                <p>Airlines</p>
            </div>
            <div class="stat-item">
                <h3><?php echo number_format($happyClients); ?>+</h3>
                <p>Happy Clients</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>Comprehensive travel solutions tailored to your needs</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-plane"></i>
                </div>
                <h3>Flight Booking</h3>
                <p>Book domestic and international flights at competitive prices with top airlines worldwide.</p>
                <a href="local-flight.php" class="service-link">Book Now <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-mosque"></i>
                </div>
                <h3>Hajj & Umrah</h3>
                <p>Complete pilgrimage packages including visa, flights, accommodation, and guided tours.</p>
                <a href="hajj-umrah.php" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-passport"></i>
                </div>
                <h3>Visa Services</h3>
                <p>Professional visa processing for Dubai, Egypt, Saudi Arabia, China, India and more.</p>
                <a href="visa.php" class="service-link">Apply Now <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <h3>International Tours</h3>
                <p>Curated tour packages to exotic destinations across the globe with expert guides.</p>
                <a href="international-flight.php" class="service-link">Explore <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-hotel"></i>
                </div>
                <h3>Hotel Booking</h3>
                <p>Find and book the best hotels worldwide at unbeatable rates for your comfort.</p>
                <a href="contact.php" class="service-link">Inquire <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Travel Insurance</h3>
                <p>Comprehensive travel insurance coverage for peace of mind during your journeys.</p>
                <a href="contact.php" class="service-link">Get Covered <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Destinations Section -->
<section class="destinations section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Popular Destinations</h2>
            <p>Explore the world's most sought-after travel locations</p>
        </div>
        <div class="destinations-grid">
            <?php foreach (array_slice($destinations, 0, 4) as $dest): ?>
            <div class="destination-card">
                <img src="<?php echo $dest['image']; ?>" alt="<?php echo $dest['name']; ?>">
                <div class="destination-overlay">
                    <h3><?php echo $dest['name']; ?></h3>
                    <p><?php echo $dest['country']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="features section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose AMSAD</h2>
            <p>We go above and beyond to make your travel experience exceptional</p>
        </div>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Licensed & Certified</h3>
                <p>Fully licensed travel agency with all required certifications for Hajj, Umrah, and international travel operations.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Our dedicated support team is available round the clock to assist you with any travel needs or emergencies.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-tag"></i>
                </div>
                <h3>Best Price Guarantee</h3>
                <p>We offer competitive prices and match any comparable quote to ensure you get the best value for your money.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Expert Guidance</h3>
                <p>Our experienced travel consultants provide personalized recommendations and seamless travel planning.</p>
            </div>
        </div>
    </div>
</section>

<!-- Visa Types Section -->
<section class="visa-types section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Visa Services</h2>
            <p>Quick and hassle-free visa processing for your desired destinations</p>
        </div>
        <div class="visa-grid">
            <?php foreach ($visaTypes as $visa): ?>
            <div class="visa-card">
                <div class="visa-icon">
                    <i class="fas fa-passport"></i>
                </div>
                <h3><?php echo $visa['name']; ?></h3>
                <p class="price"><?php echo formatCurrency($visa['price']); ?></p>
                <p class="processing"><i class="fas fa-clock"></i> <?php echo $visa['processing_time']; ?></p>
                <a href="visa.php" class="btn btn-primary btn-sm">Apply Now</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Hajj & Umrah Packages -->
<section class="hajj-packages section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Hajj & Umrah Packages</h2>
            <p>Spiritual journeys crafted with care and devotion</p>
        </div>
        <div class="packages-grid">
            <?php foreach ($packages as $pkg): ?>
            <div class="package-card">
                <div class="package-header <?php echo $pkg['featured'] ? 'featured' : ''; ?>">
                    <?php if ($pkg['featured']): ?>
                    <span class="package-badge">Most Popular</span>
                    <?php endif; ?>
                    <h3><?php echo $pkg['name']; ?></h3>
                    <div class="price"><?php echo formatCurrency($pkg['price']); ?><span>/person</span></div>
                </div>
                <div class="package-body">
                    <ul>
                        <?php foreach ($pkg['features'] as $feature): ?>
                        <li><i class="fas fa-check"></i> <?php echo $feature; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="package-footer">
                    <a href="hajj-umrah.php" class="btn btn-primary">Book Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Airlines Section -->
<section class="airlines-section section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Partner Airlines</h2>
            <p>We work with leading airlines to bring you the best flight options</p>
        </div>
        <div class="airlines-grid">
            <?php foreach ($airlines as $airline): ?>
            <div class="airline-card">
                <div class="airline-logo">
                    <?php echo strtoupper(substr($airline['name'], 0, 2)); ?>
                </div>
                <h4><?php echo $airline['name']; ?></h4>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Local Flight Booking Preview -->
<section class="booking-section">
    <div class="container">
        <div class="section-title">
            <h2>Book Your Flight</h2>
            <p>Quick and easy flight booking for local routes</p>
        </div>
        <div class="booking-form">
            <form action="local-flight.php#booking" method="GET">
                <div class="form-row">
                    <div class="form-group">
                        <label>From</label>
                        <select name="route" required>
                            <option value="">Select Route</option>
                            <?php foreach ($routes as $route): ?>
                            <option value="<?php echo $route['id']; ?>"><?php echo $route['origin'] . ' - ' . $route['destination']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Travel Date</label>
                        <input type="date" name="date" min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Passengers</label>
                        <select name="passengers">
                            <option value="1">1 Passenger</option>
                            <option value="2">2 Passengers</option>
                            <option value="3">3 Passengers</option>
                            <option value="4">4 Passengers</option>
                            <option value="5">5+ Passengers</option>
                        </select>
                    </div>
                    <div class="form-group" style="display: flex; align-items: flex-end;">
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Search Flights</button>
                    </div>
                </div>
            </form>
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

<!-- Social Float -->
<div class="social-float">
    <a href="<?php echo $SOCIAL['instagram']; ?>" class="instagram" target="_blank" title="Instagram">
        <i class="fab fa-instagram"></i>
    </a>
    <a href="<?php echo $SOCIAL['tiktok']; ?>" class="tiktok" target="_blank" title="TikTok">
        <i class="fab fa-tiktok"></i>
    </a>
    <a href="<?php echo $SOCIAL['facebook']; ?>" class="facebook" target="_blank" title="Facebook">
        <i class="fab fa-facebook-f"></i>
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
