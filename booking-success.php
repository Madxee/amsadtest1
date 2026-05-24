<?php
require_once 'config.php';

$ref = sanitize($conn, $_GET['ref'] ?? '');
$type = sanitize($conn, $_GET['type'] ?? '');

if (empty($ref)) {
    header('Location: index.php');
    exit();
}

$pageTitle = 'Booking Successful';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Successful - <?php echo $APP_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .success-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary);
            padding: 20px;
        }
        .success-box {
            background: var(--white);
            border-radius: 16px;
            padding: 60px 40px;
            text-align: center;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .success-icon {
            width: 100px;
            height: 100px;
            background: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            color: white;
            font-size: 3rem;
            animation: scaleIn 0.5s ease;
        }
        @keyframes scaleIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        .success-box h1 {
            color: var(--primary);
            margin-bottom: 15px;
            font-size: 2rem;
        }
        .success-box p {
            color: var(--mid-gray);
            margin-bottom: 10px;
        }
        .ref-box {
            background: var(--off-white);
            border: 2px dashed var(--gold);
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        .ref-box h3 {
            color: var(--primary);
            font-size: 1.5rem;
            letter-spacing: 2px;
        }
        .ref-box p {
            margin: 5px 0 0;
            font-size: 0.85rem;
        }
        .success-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .next-steps {
            text-align: left;
            margin-top: 30px;
            padding: 25px;
            background: var(--off-white);
            border-radius: 8px;
        }
        .next-steps h4 {
            color: var(--primary);
            margin-bottom: 15px;
        }
        .next-steps ul {
            list-style: none;
        }
        .next-steps ul li {
            padding: 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text);
        }
        .next-steps ul li i {
            color: var(--gold);
        }
    </style>
</head>
<body>

<div class="success-page">
    <div class="success-box">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h1>Application Submitted!</h1>
        <p>Thank you for choosing <?php echo $APP_NAME; ?>. Your application has been received and is being processed.</p>
        
        <div class="ref-box">
            <p>Your Reference Number</p>
            <h3><?php echo $ref; ?></h3>
            <p>Please save this reference for future inquiries</p>
        </div>
        
        <p>A confirmation has been sent to your email. Our team will contact you within 24 hours.</p>
        
        <div class="next-steps">
            <h4><i class="fas fa-list-check"></i> What Happens Next?</h4>
            <ul>
                <li><i class="fas fa-envelope"></i> You'll receive an email confirmation shortly</li>
                <li><i class="fas fa-phone"></i> Our team will contact you within 24 hours</li>
                <li><i class="fas fa-file-alt"></i> Required documents will be verified</li>
                <li><i class="fas fa-credit-card"></i> Payment details will be shared</li>
                <li><i class="fas fa-plane"></i> Your journey will be finalized</li>
            </ul>
        </div>
        
        <div class="success-actions">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-home"></i> Back to Home
            </a>
            <a href="<?php echo $SOCIAL['whatsapp']; ?>" target="_blank" class="btn btn-success">
                <i class="fab fa-whatsapp"></i> Chat on WhatsApp
            </a>
            <button onclick="window.print()" class="btn btn-secondary">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>
</div>

</body>
</html>
