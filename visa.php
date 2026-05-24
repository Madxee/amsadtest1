<?php
require_once 'config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = sanitize($conn, $_POST['fullname'] ?? '');
    $passport_number = sanitize($conn, $_POST['passport_number'] ?? '');
    $nationality = sanitize($conn, $_POST['nationality'] ?? '');
    $phone = sanitize($conn, $_POST['phone'] ?? '');
    $email = sanitize($conn, $_POST['email'] ?? '');
    $visa_type = sanitize($conn, $_POST['visa_type'] ?? '');
    $travel_date = sanitize($conn, $_POST['travel_date'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($fullname)) $errors[] = 'Full name is required';
    if (empty($passport_number)) $errors[] = 'Passport number is required';
    if (empty($nationality)) $errors[] = 'Nationality is required';
    if (empty($phone)) $errors[] = 'Phone number is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($visa_type)) $errors[] = 'Visa type is required';
    if (empty($travel_date)) $errors[] = 'Travel date is required';
    
    if (empty($errors)) {
        $application_ref = generateRef('VIS');
        
        $sql = "INSERT INTO visa_applications (application_ref, fullname, passport_number, nationality, phone, email, visa_type, travel_date) 
                VALUES ('$application_ref', '$fullname', '$passport_number', '$nationality', '$phone', '$email', '$visa_type', '$travel_date')";
        
        if ($conn->query($sql)) {
            setFlash('success', 'Your visa application has been submitted successfully! Reference: ' . $application_ref);
            header('Location: visa.php');
            exit();
        } else {
            $errors[] = 'Failed to submit application. Please try again.';
        }
    }
}

// Get visa types
$visaTypes = [];
$visaResult = $conn->query("SELECT * FROM visa_types WHERE status = 1 ORDER BY id");
if ($visaResult) {
    while ($row = $visaResult->fetch_assoc()) {
        $visaTypes[] = $row;
    }
}

$pageTitle = 'Visa';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visa Services - <?php echo $APP_NAME; ?></title>
    <meta name="description" content="Professional visa processing services for Dubai, Egypt, Saudi Arabia, China, India, Oman, Qatar and more.">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Visa Services</h1>
        <p>Quick and hassle-free visa processing worldwide</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span>Visa Services</span>
        </div>
    </div>
</section>

<!-- Visa Types Section -->
<section class="visa-types section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Available Visa Types</h2>
            <p>Choose your destination and let us handle the paperwork</p>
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
                <?php if ($visa['requirements']): ?>
                <p style="font-size: 0.85rem; color: var(--mid-gray); margin: 10px 0;">
                    <i class="fas fa-list"></i> <?php echo $visa['requirements']; ?>
                </p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Application Form -->
<section class="section-padding" style="background: var(--white);">
    <div class="container">
        <div class="section-title">
            <h2>Apply for Visa</h2>
            <p>Fill in your details and we'll process your application</p>
        </div>
        
        <div class="booking-form" style="max-width: 800px; margin: 0 auto;">
            
            <?php showFlash(); ?>
            
            <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" data-validate>
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name (as in Passport) <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="fullname" placeholder="Enter your full name" required
                               value="<?php echo $_POST['fullname'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Passport Number <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="passport_number" placeholder="Enter passport number" required
                               value="<?php echo $_POST['passport_number'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Nationality <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="nationality" placeholder="Enter your nationality" required
                               value="<?php echo $_POST['nationality'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Phone Number <span style="color: var(--danger);">*</span></label>
                        <input type="tel" name="phone" placeholder="Enter phone number" required
                               value="<?php echo $_POST['phone'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Email Address <span style="color: var(--danger);">*</span></label>
                        <input type="email" name="email" placeholder="Enter email address" required
                               value="<?php echo $_POST['email'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Visa Type <span style="color: var(--danger);">*</span></label>
                        <select name="visa_type" required>
                            <option value="">Select Visa Type</option>
                            <?php foreach ($visaTypes as $visa): ?>
                            <option value="<?php echo $visa['name']; ?>" <?php echo ($_POST['visa_type'] ?? '') === $visa['name'] ? 'selected' : ''; ?>>
                                <?php echo $visa['name']; ?> - <?php echo formatCurrency($visa['price']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Intended Travel Date <span style="color: var(--danger);">*</span></label>
                    <input type="date" name="travel_date" min="<?php echo date('Y-m-d'); ?>" required
                           value="<?php echo $_POST['travel_date'] ?? ''; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-paper-plane"></i> Submit Visa Application
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="features section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Our Visa Process</h2>
            <p>Simple steps to get your visa approved</p>
        </div>
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">1</div>
                <h3>Submit Application</h3>
                <p>Fill out our online visa application form with your details and travel information.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">2</div>
                <h3>Document Review</h3>
                <p>Our team reviews your application and contacts you for any additional documents needed.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">3</div>
                <h3>Processing</h3>
                <p>We submit your application to the relevant embassy and track the progress.</p>
            </div>
            <div class="feature-item">
                <div class="feature-icon">4</div>
                <h3>Visa Delivery</h3>
                <p>Receive your approved visa via email or collect it from our office.</p>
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
