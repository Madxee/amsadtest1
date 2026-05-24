<?php
require_once '../config.php';
requireAdmin();

// Get statistics
$totalBookings = getCount($conn, 'local_bookings') + getCount($conn, 'international_bookings');
$localBookings = getCount($conn, 'local_bookings');
$intlBookings = getCount($conn, 'international_bookings');
$visaApps = getCount($conn, 'visa_applications');
$hajjApps = getCount($conn, 'hajj_umrah_applications');
$contactMsgs = getCount($conn, 'contact_messages');
$newContacts = getCount($conn, 'contact_messages', 'is_read = 0');

// Get recent bookings
$recentLocalBookings = [];
$result = $conn->query("SELECT lb.*, lr.route_code, lr.origin, lr.destination, a.name as airline_name 
                         FROM local_bookings lb 
                         JOIN local_routes lr ON lb.route_id = lr.id 
                         JOIN airlines a ON lb.airline_id = a.id 
                         ORDER BY lb.created_at DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recentLocalBookings[] = $row;
    }
}

// Get recent visa applications
$recentVisas = [];
$result = $conn->query("SELECT * FROM visa_applications ORDER BY created_at DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recentVisas[] = $row;
    }
}

// Get recent Hajj applications
$recentHajj = [];
$result = $conn->query("SELECT * FROM hajj_umrah_applications ORDER BY created_at DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recentHajj[] = $row;
    }
}

$pageTitle = 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - AMSAD Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="admin-wrapper">
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        
        <?php include 'includes/topbar.php'; ?>
        
        <div class="content-area">
            
            <div class="page-title">
                <h1>Dashboard</h1>
                <p>Welcome back, <?php echo $_SESSION['admin_name']; ?>. Here's what's happening today.</p>
            </div>
            
            <?php showFlash(); ?>
            
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $localBookings; ?></h3>
                        <p>Local Bookings</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon gold">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $intlBookings; ?></h3>
                        <p>Intl. Bookings</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-passport"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $visaApps; ?></h3>
                        <p>Visa Applications</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-mosque"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $hajjApps; ?></h3>
                        <p>Hajj/Umrah Apps</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="stat-details">
                        <h3><?php echo $newContacts; ?></h3>
                        <p>New Messages</p>
                    </div>
                </div>
            </div>
            
            <!-- Recent Local Bookings -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-plane"></i> Recent Local Bookings</h3>
                    <a href="bookings.php?type=local" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentLocalBookings)): ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar"></i>
                        <h3>No bookings yet</h3>
                        <p>Local flight bookings will appear here</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Ref</th>
                                    <th>Customer</th>
                                    <th>Route</th>
                                    <th>Airline</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentLocalBookings as $booking): ?>
                                <tr>
                                    <td><strong><?php echo $booking['booking_ref']; ?></strong></td>
                                    <td><?php echo $booking['fullname']; ?><br><small><?php echo $booking['phone']; ?></small></td>
                                    <td><?php echo $booking['route_code']; ?><br><small><?php echo $booking['origin'] . ' - ' . $booking['destination']; ?></small></td>
                                    <td><?php echo $booking['airline_name']; ?></td>
                                    <td><?php echo formatDate($booking['travel_date']); ?></td>
                                    <td><?php echo formatCurrency($booking['total_amount']); ?></td>
                                    <td><span class="badge-status badge-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Recent Visa & Hajj -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
                
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-passport"></i> Recent Visa Applications</h3>
                        <a href="visa-applications.php" class="btn btn-primary btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentVisas)): ?>
                        <div class="empty-state" style="padding: 30px;">
                            <i class="fas fa-passport"></i>
                            <h3>No applications yet</h3>
                        </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Ref</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentVisas as $visa): ?>
                                    <tr>
                                        <td><?php echo $visa['application_ref']; ?></td>
                                        <td><?php echo $visa['fullname']; ?></td>
                                        <td><?php echo $visa['visa_type']; ?></td>
                                        <td><span class="badge-status badge-<?php echo $visa['status']; ?>"><?php echo ucfirst($visa['status']); ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-mosque"></i> Recent Hajj/Umrah Apps</h3>
                        <a href="hajj-applications.php" class="btn btn-primary btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentHajj)): ?>
                        <div class="empty-state" style="padding: 30px;">
                            <i class="fas fa-mosque"></i>
                            <h3>No applications yet</h3>
                        </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Ref</th>
                                        <th>Name</th>
                                        <th>Package</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentHajj as $hajj): ?>
                                    <tr>
                                        <td><?php echo $hajj['application_ref']; ?></td>
                                        <td><?php echo $hajj['surname'] . ' ' . $hajj['firstname']; ?></td>
                                        <td><?php echo ucfirst($hajj['package_type']); ?></td>
                                        <td><span class="badge-status badge-<?php echo $hajj['status']; ?>"><?php echo ucfirst($hajj['status']); ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
            </div>
            
        </div>
    </div>
</div>

<script src="../assets/js/admin.js"></script>
</body>
</html>
