<?php
require_once 'config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $surname = sanitize($conn, $_POST['surname'] ?? '');
    $firstname = sanitize($conn, $_POST['firstname'] ?? '');
    $othername = sanitize($conn, $_POST['othername'] ?? '');
    $gender = sanitize($conn, $_POST['gender'] ?? '');
    $state_of_origin = sanitize($conn, $_POST['state_of_origin'] ?? '');
    $departure_state = sanitize($conn, $_POST['departure_state'] ?? '');
    $passport_number = sanitize($conn, $_POST['passport_number'] ?? '');
    $nin_number = sanitize($conn, $_POST['nin_number'] ?? '');
    $phone = sanitize($conn, $_POST['phone'] ?? '');
    $email = sanitize($conn, $_POST['email'] ?? '');
    $address = sanitize($conn, $_POST['address'] ?? '');
    $package_type = sanitize($conn, $_POST['package_type'] ?? '');
    $departure_date = sanitize($conn, $_POST['departure_date'] ?? '');
    $return_date = sanitize($conn, $_POST['return_date'] ?? '');
    $airline = sanitize($conn, $_POST['airline'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($surname)) $errors[] = 'Surname is required';
    if (empty($firstname)) $errors[] = 'First name is required';
    if (empty($gender)) $errors[] = 'Gender is required';
    if (empty($state_of_origin)) $errors[] = 'State of origin is required';
    if (empty($passport_number)) $errors[] = 'Passport number is required';
    if (empty($nin_number)) $errors[] = 'NIN number is required';
    if (empty($phone)) $errors[] = 'Phone number is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($address)) $errors[] = 'Address is required';
    if (empty($package_type)) $errors[] = 'Package type is required';
    if (empty($departure_date)) $errors[] = 'Departure date is required';
    if (empty($return_date)) $errors[] = 'Return date is required';
    
    // Handle file uploads
    $passport_photo = '';
    $passport_id_file = '';
    $nin_slip = '';
    
    // Upload Passport Photo
    if (isset($_FILES['passport_photo']) && $_FILES['passport_photo']['error'] === UPLOAD_ERR_OK) {
        $result = uploadFile($_FILES['passport_photo'], ['jpg', 'jpeg', 'png'], 2097152);
        if ($result['success']) {
            $passport_photo = $result['filename'];
        } else {
            $errors[] = 'Passport photo: ' . $result['message'];
        }
    }
    
    // Upload Passport ID
    if (isset($_FILES['passport_id']) && $_FILES['passport_id']['error'] === UPLOAD_ERR_OK) {
        $result = uploadFile($_FILES['passport_id'], ['jpg', 'jpeg', 'png', 'pdf'], 5242880);
        if ($result['success']) {
            $passport_id_file = $result['filename'];
        } else {
            $errors[] = 'Passport ID: ' . $result['message'];
        }
    }
    
    // Upload NIN Slip
    if (isset($_FILES['nin_slip']) && $_FILES['nin_slip']['error'] === UPLOAD_ERR_OK) {
        $result = uploadFile($_FILES['nin_slip'], ['jpg', 'jpeg', 'png', 'pdf'], 5242880);
        if ($result['success']) {
            $nin_slip = $result['filename'];
        } else {
            $errors[] = 'NIN Slip: ' . $result['message'];
        }
    }
    
    if (empty($errors)) {
        $application_ref = generateRef('HAJ');
        
        $sql = "INSERT INTO hajj_umrah_applications 
                (application_ref, surname, firstname, othername, gender, state_of_origin, departure_state, 
                 passport_number, nin_number, phone, email, address, package_type, departure_date, return_date, airline,
                 passport_photo, passport_id, nin_slip) 
                VALUES 
                ('$application_ref', '$surname', '$firstname', '$othername', '$gender', '$state_of_origin', '$departure_state',
                 '$passport_number', '$nin_number', '$phone', '$email', '$address', '$package_type', '$departure_date', '$return_date', '$airline',
                 '$passport_photo', '$passport_id_file', '$nin_slip')";
        
        if ($conn->query($sql)) {
            redirect('booking-success.php?ref=' . $application_ref . '&type=hajj', 'success', 'Your application has been submitted successfully!');
        } else {
            $errors[] = 'Failed to submit application. Please try again.';
        }
    }
}

// Get airlines for dropdown
$airlines = [];
$airlinesResult = $conn->query("SELECT * FROM airlines WHERE status = 1 ORDER BY name");
if ($airlinesResult) {
    while ($row = $airlinesResult->fetch_assoc()) {
        $airlines[] = $row;
    }
}

// Packages
$packages = [
    ['name' => 'Hajj Package', 'price' => 3500000, 'features' => ['Return Flight Tickets', '5 Star Hotel in Makkah', '5 Star Hotel in Madinah', 'VIP Transport Service', 'Guided Tawaf & Sai', 'Meals Included', 'Travel Insurance', '24/7 Support'], 'featured' => true],
    ['name' => 'Umrah Package', 'price' => 1500000, 'features' => ['Return Flight Tickets', '4 Star Hotel Near Haram', 'Airport Transfers', 'Guided Ziyarah Tours', 'Breakfast & Dinner', 'Visa Processing', 'Ihram Provided', 'Group Leader'], 'featured' => false],
    ['name' => 'Ramadan Package', 'price' => 1800000, 'features' => ['Return Flight Tickets', 'Hotel with Iftar & Suhoor', 'Daily Transport to Haram', 'Taraweeh Arrangements', 'Religious Guidance', 'Visa Processing', 'Umrah Performed', 'Community Events'], 'featured' => false],
];

$pageTitle = 'Hajj & Umrah';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hajj & Umrah Packages - <?php echo $APP_NAME; ?></title>
    <meta name="description" content="Complete Hajj and Umrah packages with visa processing, flights, hotels, and guided tours. Book your spiritual journey with AMSAD Travel.">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Hajj & Umrah Services</h1>
        <p>Spiritual journeys crafted with care and devotion</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span>Hajj & Umrah</span>
        </div>
    </div>
</section>

<!-- Packages Section -->
<section class="hajj-packages section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Our Packages</h2>
            <p>Choose the package that suits your spiritual needs</p>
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
                    <a href="#apply" class="btn btn-primary">Apply Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Hero Image -->
<section style="padding: 0;">
    <div style="height: 400px; background: url('assets/images/hajj-package.jpg') center/cover; position: relative;">
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(26, 58, 92, 0.6); display: flex; align-items: center; justify-content: center;">
            <div style="text-align: center; color: white; padding: 20px;">
                <h2 style="font-size: 2.5rem; margin-bottom: 15px;">Begin Your Sacred Journey</h2>
                <p style="font-size: 1.2rem; opacity: 0.9;">Let us handle the logistics while you focus on your spiritual experience</p>
            </div>
        </div>
    </div>
</section>

<!-- Application Form -->
<section class="section-padding" style="background: var(--white);" id="apply">
    <div class="container">
        <div class="section-title">
            <h2>Application Form</h2>
            <p>Fill in your details to begin your spiritual journey</p>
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
            
            <form method="POST" action="" enctype="multipart/form-data" data-validate>
                
                <h3 style="color: var(--primary); margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid var(--gold);">
                    <i class="fas fa-user"></i> Personal Information
                </h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Surname <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="surname" placeholder="Enter surname" required
                               value="<?php echo $_POST['surname'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>First Name <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="firstname" placeholder="Enter first name" required
                               value="<?php echo $_POST['firstname'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Other Name</label>
                        <input type="text" name="othername" placeholder="Enter other name"
                               value="<?php echo $_POST['othername'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Gender <span style="color: var(--danger);">*</span></label>
                        <select name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male" <?php echo ($_POST['gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                            <option value="female" <?php echo ($_POST['gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>State of Origin <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="state_of_origin" placeholder="Enter state of origin" required
                               value="<?php echo $_POST['state_of_origin'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Departure State <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="departure_state" placeholder="Enter departure state" required
                               value="<?php echo $_POST['departure_state'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Passport Number <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="passport_number" placeholder="Enter passport number" required
                               value="<?php echo $_POST['passport_number'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>NIN Number <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="nin_number" placeholder="Enter NIN number" required
                               value="<?php echo $_POST['nin_number'] ?? ''; ?>">
                    </div>
                </div>
                
                <h3 style="color: var(--primary); margin: 30px 0 20px; padding-bottom: 10px; border-bottom: 2px solid var(--gold);">
                    <i class="fas fa-address-book"></i> Contact Information
                </h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number <span style="color: var(--danger);">*</span></label>
                        <input type="tel" name="phone" placeholder="Enter phone number" required
                               value="<?php echo $_POST['phone'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email Address <span style="color: var(--danger);">*</span></label>
                        <input type="email" name="email" placeholder="Enter email address" required
                               value="<?php echo $_POST['email'] ?? ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Residential Address <span style="color: var(--danger);">*</span></label>
                    <textarea name="address" placeholder="Enter your full residential address" required><?php echo $_POST['address'] ?? ''; ?></textarea>
                </div>
                
                <h3 style="color: var(--primary); margin: 30px 0 20px; padding-bottom: 10px; border-bottom: 2px solid var(--gold);">
                    <i class="fas fa-suitcase"></i> Travel Details
                </h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Package Type <span style="color: var(--danger);">*</span></label>
                        <select name="package_type" required>
                            <option value="">Select Package</option>
                            <option value="hajj" <?php echo ($_POST['package_type'] ?? '') === 'hajj' ? 'selected' : ''; ?>>Hajj Package - N3,500,000</option>
                            <option value="umrah" <?php echo ($_POST['package_type'] ?? '') === 'umrah' ? 'selected' : ''; ?>>Umrah Package - N1,500,000</option>
                            <option value="ramadan" <?php echo ($_POST['package_type'] ?? '') === 'ramadan' ? 'selected' : ''; ?>>Ramadan Package - N1,800,000</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Preferred Airline</label>
                        <select name="airline">
                            <option value="">Select Airline</option>
                            <?php foreach ($airlines as $airline): ?>
                            <option value="<?php echo $airline['name']; ?>" <?php echo ($_POST['airline'] ?? '') === $airline['name'] ? 'selected' : ''; ?>>
                                <?php echo $airline['name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Departure Date <span style="color: var(--danger);">*</span></label>
                        <input type="date" name="departure_date" min="<?php echo date('Y-m-d'); ?>" required
                               value="<?php echo $_POST['departure_date'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Return Date <span style="color: var(--danger);">*</span></label>
                        <input type="date" name="return_date" min="<?php echo date('Y-m-d'); ?>" required
                               value="<?php echo $_POST['return_date'] ?? ''; ?>">
                    </div>
                </div>
                
                <h3 style="color: var(--primary); margin: 30px 0 20px; padding-bottom: 10px; border-bottom: 2px solid var(--gold);">
                    <i class="fas fa-file-upload"></i> Document Uploads
                </h3>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Passport Photo <span style="color: var(--danger);">*</span></label>
                        <input type="file" name="passport_photo" accept="image/jpeg,image/png,image/jpg" required>
                        <p class="form-hint">Upload a recent passport photograph (JPG/PNG, max 2MB)</p>
                    </div>
                    <div class="form-group">
                        <label>International Passport <span style="color: var(--danger);">*</span></label>
                        <input type="file" name="passport_id" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
                        <p class="form-hint">Upload passport data page (JPG/PNG/PDF, max 5MB)</p>
                    </div>
                    <div class="form-group">
                        <label>NIN Slip <span style="color: var(--danger);">*</span></label>
                        <input type="file" name="nin_slip" accept="image/jpeg,image/png,image/jpg,application/pdf" required>
                        <p class="form-hint">Upload NIN slip (JPG/PNG/PDF, max 5MB)</p>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px; padding: 18px;">
                    <i class="fas fa-paper-plane"></i> Submit Application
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
</body>
</html>
