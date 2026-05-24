<?php
require_once 'config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = sanitize($conn, $_POST['fullname'] ?? '');
    $email = sanitize($conn, $_POST['email'] ?? '');
    $phone = sanitize($conn, $_POST['phone'] ?? '');
    $subject = sanitize($conn, $_POST['subject'] ?? '');
    $message = sanitize($conn, $_POST['message'] ?? '');
    
    // Validation
    $errors = [];
    if (empty($fullname)) $errors[] = 'Full name is required';
    if (empty($email)) $errors[] = 'Email is required';
    if (empty($subject)) $errors[] = 'Subject is required';
    if (empty($message)) $errors[] = 'Message is required';
    
    if (empty($errors)) {
        $sql = "INSERT INTO contact_messages (fullname, email, phone, subject, message) 
                VALUES ('$fullname', '$email', '$phone', '$subject', '$message')";
        
        if ($conn->query($sql)) {
            setFlash('success', 'Thank you for your message! We will get back to you within 24 hours.');
            header('Location: contact.php');
            exit();
        } else {
            $errors[] = 'Failed to send message. Please try again.';
        }
    }
}

$pageTitle = 'Contact';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo $APP_NAME; ?></title>
    <meta name="description" content="Contact AMSAD Travel Agency for inquiries about Hajj, Umrah, visa services, flight bookings, and international travel packages.">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch with our travel experts</p>
        <div class="breadcrumb">
            <a href="index.php">Home</a>
            <span>/</span>
            <span>Contact</span>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section section-padding">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h3>Let's Plan Your Next Journey</h3>
                <p>Whether you're planning a pilgrimage, business trip, or vacation, our team is ready to assist you. Reach out to us through any of the channels below.</p>
                
                <ul class="contact-details">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Office Address</h4>
                            <p><?php echo $APP_ADDRESS; ?></p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Phone Numbers</h4>
                            <p><?php echo $APP_PHONE; ?></p>
                            <p>+234 803 456 7890</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email Address</h4>
                            <p><?php echo $APP_EMAIL; ?></p>
                            <p>bookings@amsadtravel.com</p>
                        </div>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Working Hours</h4>
                            <p>Monday - Friday: 8:00 AM - 6:00 PM</p>
                            <p>Saturday: 9:00 AM - 4:00 PM</p>
                            <p>Sunday: Closed</p>
                        </div>
                    </li>
                </ul>
                
                <div class="social-links">
                    <a href="<?php echo $SOCIAL['facebook']; ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="<?php echo $SOCIAL['instagram']; ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="<?php echo $SOCIAL['tiktok']; ?>" target="_blank"><i class="fab fa-tiktok"></i></a>
                    <a href="<?php echo $SOCIAL['whatsapp']; ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="booking-form">
                <h3 style="margin-bottom: 25px; color: var(--primary);">Send Us a Message</h3>
                
                <?php showFlash(); ?>
                
                <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="" data-validate>
                    <div class="form-group">
                        <label>Full Name <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="fullname" placeholder="Enter your full name" required 
                               value="<?php echo $_POST['fullname'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email Address <span style="color: var(--danger);">*</span></label>
                            <input type="email" name="email" placeholder="Enter your email" required
                                   value="<?php echo $_POST['email'] ?? ''; ?>">
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" placeholder="Enter your phone number"
                                   value="<?php echo $_POST['phone'] ?? ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Subject <span style="color: var(--danger);">*</span></label>
                        <input type="text" name="subject" placeholder="What is this regarding?" required
                               value="<?php echo $_POST['subject'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Message <span style="color: var(--danger);">*</span></label>
                        <textarea name="message" placeholder="Tell us how we can help you..." required><?php echo $_POST['message'] ?? ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section style="padding-bottom: 80px;">
    <div class="container">
        <div class="section-title">
            <h2>Find Us</h2>
            <p>Visit our office in the heart of Abuja</p>
        </div>
        <div style="border-radius: 16px; overflow: hidden; box-shadow: var(--shadow); height: 400px;">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3940.12!2d7.49!3d9.05!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOcKwMDMnMDAuMCJOIDfCsDI5JzI0LjAiRQ!5e0!3m2!1sen!2sng!4v1" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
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
