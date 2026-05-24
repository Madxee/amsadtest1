<?php
require_once 'config.php';

// Handle booking submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_flight'])) {
    $fullname = sanitize($conn, $_POST['fullname'] ?? '');
    $email = sanitize($conn, $_POST['email'] ?? '');
    $phone = sanitize($conn, $_POST['phone'] ?? '');
    $route_id = intval($_POST['route_id'] ?? 0);
    $airline_id = intval($_POST['airline_id'] ?? 0);
    $travel_date = sanitize($conn, $_POST['travel_date'] ?? '');
    $return_date = sanitize($conn, $_POST['return_date'] ?? '');
    $passengers = intval($_POST['passengers'] ?? 1);
    $class_type = sanitize($conn, $_POST['class_type'] ?? 'economy');
    $special_requests = sanitize($conn, $_POST['special_requests'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($fullname)) $errors[] = 'Full name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($phone)) $errors[] = 'Phone is required';
    if (empty($route_id)) $errors[] = 'Please select a route';
    if (empty($airline_id)) $errors[] = 'Please select an airline';
    if (empty($travel_date)) $errors[] = 'Travel date is required';
    
    // Get route price
    $route_price = 0;
    if ($route_id) {
        $priceResult = $conn->query("SELECT price_economy, price_business FROM local_routes WHERE id = $route_id");
        if ($priceResult && $priceRow = $priceResult->fetch_assoc()) {
            $route_price = $class_type === 'business' ? $priceRow['price_business'] : $priceRow['price_economy'];
        }
    }
    
    $total_amount = $route_price * $passengers;
    
    if (empty($errors)) {
        $booking_ref = generateRef('LOC');
        
        $sql = "INSERT INTO local_bookings (booking_ref, fullname, email, phone, route_id, airline_id, travel_date, return_date, passengers, class_type, total_amount, special_requests) 
                VALUES ('$booking_ref', '$fullname', '$email', '$phone', $route_id, $airline_id, '$travel_date', '$return_date', $passengers, '$class_type', $total_amount, '$special_requests')";
        
        if ($conn->query($sql)) {
            redirect('booking-success.php?ref=' . $booking_ref . '&type=local', 'success', 'Your flight has been booked successfully!');
        } else {
            $errors[] = 'Failed to book flight. Please try again.';
        }
    }
}

// Get all routes
$routes = [];
$routesResult = $conn->query("SELECT * FROM local_routes WHERE status = 1 ORDER BY route_code");
if ($routesResult) {
    while ($row = $routesResult->fetch_assoc()) {
        $routes[] = $row;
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

// Pre-select from URL parameters
$preSelectedRoute = $_GET['route'] ?? '';
$preSelectedDate = $_GET['date'] ?? '';
$preSelectedPassengers = $_GET['passengers'] ?? '1';

$pageTitle = 'Local Flights';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Local Flight Booking - <?php echo $APP_NAME; ?></title>
    <meta name="description" content="Book local flights within Nigeria. Routes include Abuja, Lagos, Kano, Sokoto, Kaduna, Yola, Ilorin and more.">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Local Flight Booking</h1>
        <p>Book flights across major cities in Nigeria</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span>Local Flights</span>
        </div>
    </div>
</section>

<!-- Available Routes -->
<section class="routes-section section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Available Routes</h2>
            <p>Fly to major destinations across Nigeria</p>
        </div>
        
        <div class="routes-table-wrapper">
            <table class="routes-table">
                <thead>
                    <tr>
                        <th>Route</th>
                        <th>From</th>
                        <th>To</th>
                        <th>Duration</th>
                        <th>Economy</th>
                        <th>Business</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($routes as $route): ?>
                    <tr>
                        <td><span class="route-code"><?php echo $route['route_code']; ?></span></td>
                        <td><?php echo $route['origin']; ?></td>
                        <td><?php echo $route['destination']; ?></td>
                        <td><i class="fas fa-clock"></i> <?php echo $route['duration']; ?></td>
                        <td class="price"><?php echo formatCurrency($route['price_economy']); ?></td>
                        <td class="price"><?php echo formatCurrency($route['price_business']); ?></td>
                        <td>
                            <a href="#booking" class="btn btn-primary btn-sm" 
                               onclick="selectRoute(<?php echo $route['id']; ?>)">Book</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Airlines Section -->
<section class="airlines-section section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Partner Airlines</h2>
            <p>Choose from leading Nigerian airlines</p>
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

<!-- Booking Form -->
<section class="booking-section" id="booking">
    <div class="container">
        <div class="section-title">
            <h2>Book Your Flight</h2>
            <p>Complete the form below to book your flight</p>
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
                <input type="hidden" name="book_flight" value="1">
                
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
                        <label>Select Route <span style="color: var(--danger);">*</span></label>
                        <select name="route_id" id="routeSelect" required>
                            <option value="">Choose a route</option>
                            <?php foreach ($routes as $route): ?>
                            <option value="<?php echo $route['id']; ?>" 
                                <?php echo ($preSelectedRoute == $route['id'] || ($_POST['route_id'] ?? '') == $route['id']) ? 'selected' : ''; ?>>
                                <?php echo $route['route_code'] . ' - ' . $route['origin'] . ' to ' . $route['destination']; ?> 
                                (From <?php echo formatCurrency($route['price_economy']); ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Preferred Airline <span style="color: var(--danger);">*</span></label>
                        <select name="airline_id" required>
                            <option value="">Select Airline</option>
                            <?php foreach ($airlines as $airline): ?>
                            <option value="<?php echo $airline['id']; ?>" <?php echo ($_POST['airline_id'] ?? '') == $airline['id'] ? 'selected' : ''; ?>>
                                <?php echo $airline['name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Class <span style="color: var(--danger);">*</span></label>
                        <select name="class_type" required>
                            <option value="economy" <?php echo ($_POST['class_type'] ?? '') === 'economy' ? 'selected' : ''; ?>>Economy</option>
                            <option value="business" <?php echo ($_POST['class_type'] ?? '') === 'business' ? 'selected' : ''; ?>>Business</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Travel Date <span style="color: var(--danger);">*</span></label>
                        <input type="date" name="travel_date" min="<?php echo date('Y-m-d'); ?>" required
                               value="<?php echo $preSelectedDate ?: ($_POST['travel_date'] ?? ''); ?>">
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
                            <option value="<?php echo $i; ?>" <?php echo ($preSelectedPassengers == $i || ($_POST['passengers'] ?? '1') == $i) ? 'selected' : ''; ?>>
                                <?php echo $i; ?> Passenger<?php echo $i > 1 ? 's' : ''; ?>
                            </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Special Requests</label>
                    <textarea name="special_requests" placeholder="Any special requirements (wheelchair, meal preferences, etc.)"><?php echo $_POST['special_requests'] ?? ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 18px;">
                    <i class="fas fa-plane"></i> Book Flight
                </button>
                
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

<div class="social-float">
    <a href="<?php echo $SOCIAL['instagram']; ?>" class="instagram" target="_blank"><i class="fab fa-instagram"></i></a>
    <a href="<?php echo $SOCIAL['tiktok']; ?>" class="tiktok" target="_blank"><i class="fab fa-tiktok"></i></a>
    <a href="<?php echo $SOCIAL['facebook']; ?>" class="facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
</div>

<script src="assets/js/main.js"></script>
<script>
function selectRoute(routeId) {
    document.getElementById('routeSelect').value = routeId;
    document.getElementById('routeSelect').focus();
}
</script>
</body>
</html>
