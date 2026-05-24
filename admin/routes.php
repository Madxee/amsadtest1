<?php
require_once '../config.php';
requireAdmin();

// Handle Add Route
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_route'])) {
    $route_code = sanitize($conn, $_POST['route_code'] ?? '');
    $origin = sanitize($conn, $_POST['origin'] ?? '');
    $destination = sanitize($conn, $_POST['destination'] ?? '');
    $price_economy = floatval($_POST['price_economy'] ?? 0);
    $price_business = floatval($_POST['price_business'] ?? 0);
    $duration = sanitize($conn, $_POST['duration'] ?? '');
    
    if (!empty($route_code) && !empty($origin) && !empty($destination)) {
        $sql = "INSERT INTO local_routes (route_code, origin, destination, price_economy, price_business, duration) 
                VALUES ('$route_code', '$origin', '$destination', $price_economy, $price_business, '$duration')";
        if ($conn->query($sql)) {
            setFlash('success', 'Route added successfully');
        } else {
            setFlash('error', 'Failed to add route: ' . $conn->error);
        }
    } else {
        setFlash('error', 'Route code, origin, and destination are required');
    }
    header('Location: routes.php');
    exit();
}

// Handle Delete Route
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM local_routes WHERE id = $id";
    if ($conn->query($sql)) {
        setFlash('success', 'Route removed successfully');
    } else {
        setFlash('error', 'Failed to remove route');
    }
    header('Location: routes.php');
    exit();
}

// Handle Toggle Status
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $sql = "UPDATE local_routes SET status = IF(status = 1, 0, 1) WHERE id = $id";
    if ($conn->query($sql)) {
        setFlash('success', 'Route status updated');
    } else {
        setFlash('error', 'Failed to update status');
    }
    header('Location: routes.php');
    exit();
}

// Get all routes
$routes = [];
$result = $conn->query("SELECT * FROM local_routes ORDER BY route_code");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $routes[] = $row;
    }
}

$pageTitle = 'Routes';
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
                <h1>Manage Flight Routes</h1>
                <p>Add, remove, and manage local flight routes</p>
            </div>
            
            <?php showFlash(); ?>
            
            <!-- Add Route Form -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-plus-circle"></i> Add New Route</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="add_route" value="1">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Route Code <span class="required">*</span></label>
                                <input type="text" name="route_code" placeholder="e.g. ABV-LOS" required maxlength="20">
                            </div>
                            <div class="form-group">
                                <label>Origin <span class="required">*</span></label>
                                <input type="text" name="origin" placeholder="e.g. Abuja" required>
                            </div>
                            <div class="form-group">
                                <label>Destination <span class="required">*</span></label>
                                <input type="text" name="destination" placeholder="e.g. Lagos" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Economy Price (N)</label>
                                <input type="number" name="price_economy" placeholder="45000" min="0" step="0.01">
                            </div>
                            <div class="form-group">
                                <label>Business Price (N)</label>
                                <input type="number" name="price_business" placeholder="85000" min="0" step="0.01">
                            </div>
                            <div class="form-group">
                                <label>Duration</label>
                                <input type="text" name="duration" placeholder="e.g. 1h 15m">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Route
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Routes List -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-route"></i> All Routes (<?php echo count($routes); ?>)</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($routes)): ?>
                    <div class="empty-state">
                        <i class="fas fa-route"></i>
                        <h3>No routes found</h3>
                        <p>Add your first route using the form above</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Route Code</th>
                                    <th>Origin</th>
                                    <th>Destination</th>
                                    <th>Duration</th>
                                    <th>Economy</th>
                                    <th>Business</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($routes as $route): ?>
                                <tr>
                                    <td><strong><?php echo $route['route_code']; ?></strong></td>
                                    <td><?php echo $route['origin']; ?></td>
                                    <td><?php echo $route['destination']; ?></td>
                                    <td><?php echo $route['duration'] ?: '-'; ?></td>
                                    <td><?php echo formatCurrency($route['price_economy']); ?></td>
                                    <td><?php echo formatCurrency($route['price_business']); ?></td>
                                    <td>
                                        <a href="?toggle=<?php echo $route['id']; ?>" class="badge-status badge-<?php echo $route['status'] ? 'confirmed' : 'cancelled'; ?>" style="cursor: pointer;">
                                            <?php echo $route['status'] ? 'Active' : 'Inactive'; ?>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="?delete=<?php echo $route['id']; ?>" class="action-btn delete" data-confirm="Are you sure you want to remove this route?" title="Remove">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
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

<script src="../assets/js/admin.js"></script>
</body>
</html>
