<?php
require_once 'config.php';

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_international'])) {
    $fullname = sanitize($conn, $_POST['fullname'] ?? '');
    $email = sanitize($conn, $_POST['email'] ?? '');
    $phone = sanitize($conn, $_POST['phone'] ?? '');
    $from_city = sanitize($conn, $_POST['from_city'] ?? '');
    $to_city = sanitize($conn, $_POST['to_city'] ?? '');
    $departure_date = sanitize($conn, $_POST['departure_date'] ?? '');
    $return_date = sanitize($conn, $_POST['return_date'] ?? '');
    $passengers = intval($_POST['passengers'] ?? 1);
    $class_type = sanitize($conn, $_POST['class_type'] ?? 'economy');
    $airline_preference = sanitize($conn, $_POST['airline_preference'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($fullname)) $errors[] = 'Full name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($phone)) $errors[] = 'Phone is required';
    if (empty($from_city)) $errors[] = 'Departure city is required';
    if (empty($to_city)) $errors[] = 'Destination city is required';
    if (empty($departure_date)) $errors[] = 'Departure date is required';
    
    if (empty($errors)) {
        $booking_ref = generateRef('INT');
        
        $sql = "INSERT INTO international_bookings (booking_ref, fullname, email, phone, from_city, to_city, departure_date, return_date, passengers, class_type, airline_preference) 
                VALUES ('$booking_ref', '$fullname', '$email', '$phone', '$from_city', '$to_city', '$departure_date', '$return_date', $passengers, '$class_type', '$airline_preference')";
        
        if ($conn->query($sql)) {
            redirect('booking-success.php?ref=' . $booking_ref . '&type=international', 'success', 'Your international flight inquiry has been submitted! Our team will contact you shortly.');
        } else {
            $errors[] = 'Failed to submit booking. Please try again.';
        }
    }
}

// Popular destinations
$destinations = [
    ['city' => 'London', 'country' => 'United Kingdom', 'image' => 'assets/images/dest-london.jpg', 'price_from' => 450000],
    ['city' => 'Dubai', 'country' => 'UAE', 'image' => 'assets/images/dest-dubai.jpg', 'price_from' => 350000],
    ['city' => 'Cairo', 'country' => 'Egypt', 'image' => 'assets/images/dest-egypt.jpg', 'price_from' => 280000],
    ['city' => 'Jeddah', 'country' => 'Saudi Arabia', 'image' => 'assets/images/dest-makkah.jpg', 'price_from' => 380000],
];

$pageTitle = 'International Flights';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>International Flight Booking - <?php echo $APP_NAME; ?></title>
    <meta name="description" content="Book international flights to destinations worldwide. Best rates on flights to London, Dubai, Cairo, Jeddah and more.">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>International Flights</h1>
        <p>Fly to destinations around the world at competitive prices</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span>International Flights</span>
        </div>
    </div>
</section>

<!-- Popular Destinations -->
<section class="destinations section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Popular Destinations</h2>
            <p>Explore our most booked international routes</p>
        </div>
        <div class="destinations-grid">
            <?php foreach ($destinations as $dest): ?>
            <div class="destination-card">
                <img src="<?php echo $dest['image']; ?>" alt="<?php echo $dest['city']; ?>">
                <div class="destination-overlay">
                    <h3><?php echo $dest['city']; ?></h3>
                    <p><?php echo $dest['country']; ?> - From <?php echo formatCurrency($dest['price_from']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- International Booking Form -->
<section class="booking-section" id="booking">
    <div class="container">
        <div class="section-title">
            <h2>Book International Flight</h2>
            <p>Tell us your travel plans and we'll find the best options</p>
        </div>
        
        <div class="booking-form" style="max-width: 900px; margin: 0 auto;">
            
            <?php showFlash(); ?>
            
            <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" data-validate>
                <input type="hidden" name="book_international" value="1">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="fullname" placeholder="Enter your full name" required
                               value="<?php echo $_POST['fullname'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address <span style="color: var(--danger);">*</span></label>
                        <input type="email" name="email" placeholder="Enter your email" required
                               value="<?php echo $_POST['email'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number <span style="color: var(--danger);">*</span></label>
                        <input type="tel" name="phone" placeholder="Enter your phone number" required
                               value="<?php echo $_POST['phone'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Airline Preference</label>
                        <input type="text" name="airline_preference" placeholder="Preferred airline (optional)"
                               value="<?php echo $_POST['airline_preference'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>From (Departure City) <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="from_city" placeholder="e.g. Lagos, Abuja" required
                               value="<?php echo $_POST['from_city'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>To (Destination) <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="to_city" placeholder="e.g. London, Dubai, Cairo" required
                               value="<?php echo $_POST['to_city'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Departure Date <span style="color: var(--danger);">*</span></label>
                        <input type="date" name="departure_date" min="<?php echo date('Y-m-d'); ?>" required
                               value="<?php echo $_POST['departure_date'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Return Date (Optional)</label>
                        <input type="date" name="return_date" min="<?php echo date('Y-m-d'); ?>"
                               value="<?php echo $_POST['return_date'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Passengers <span style="color: var(--danger);">*</span></label>
                        <select name="passengers" required>
                            <?php for ($i = 1; $i <= 10; $i++): ?>
                            <option value="<?php echo $i; ?>" <?php echo ($_POST['passengers'] ?? '1') == $i ? 'selected' : ''; ?>>
                                <?php echo $i; ?> Passenger<?php echo $i > 1 ? 's' : ''; ?>
                            </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Travel Class <span style="color: var(--danger);">*</span></label>
                    <select name="class_type" required>
                        <option value="economy" <?php echo ($_POST['class_type'] ?? '') === 'economy' ? 'selected' : ''; ?>>Economy</option>
                        <option value="business" <?php echo ($_POST['class_type'] ?? '') === 'business' ? 'selected' : ''; ?>>Business</option>
                        <option value="first" <?php echo ($_POST['class_type'] ?? '') === 'first' ? 'selected' : ''; ?>>First Class</option>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 18px;">
                    <i class="fas fa-paper-plane"></i> Submit Flight Inquiry
                </button>
                
                <p style="text-align: center; margin-top: 15px; color: var(--mid-gray); font-size: 0.9rem;">
                    <i class="fas fa-info-circle"></i> Our team will contact you within 24 hours with the best available options.
                </p>
                
            </form>
        </div>
    </div>
</section>

<!-- Why Book International -->
<section class="features section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Why Book International With Us</h2>
            <p>Your global travel partner</p>
        </div>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <h3>Global Network</h3>
                <p>Access to flights from all major airlines to destinations worldwide.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-percent"></i>
                </div>
                <h3>Best Price Guarantee</h3>
                <p>We match any comparable quote to ensure you get the best deal.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-route"></i>
                </div>
                <h3>Complex Itineraries</h3>
                <p>Multi-city, round-the-world, and complex routing expertise.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-life-ring"></i>
                </div>
                <h3>Travel Support</h3>
                <p>24/7 assistance for changes, cancellations, and emergencies.</p>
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
