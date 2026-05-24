<?php
require_once '../config.php';
requireAdmin();

// Handle Add Airline
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_airline'])) {
    $name = sanitize($conn, $_POST['name'] ?? '');
    $code = sanitize($conn, $_POST['code'] ?? '');
    
    if (!empty($name)) {
        $sql = "INSERT INTO airlines (name, code) VALUES ('$name', '$code')";
        if ($conn->query($sql)) {
            setFlash('success', 'Airline added successfully');
        } else {
            setFlash('error', 'Failed to add airline');
        }
    } else {
        setFlash('error', 'Airline name is required');
    }
    header('Location: airlines.php');
    exit();
}

// Handle Delete Airline
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM airlines WHERE id = $id";
    if ($conn->query($sql)) {
        setFlash('success', 'Airline removed successfully');
    } else {
        setFlash('error', 'Failed to remove airline');
    }
    header('Location: airlines.php');
    exit();
}

// Handle Toggle Status
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $sql = "UPDATE airlines SET status = IF(status = 1, 0, 1) WHERE id = $id";
    if ($conn->query($sql)) {
        setFlash('success', 'Airline status updated');
    } else {
        setFlash('error', 'Failed to update status');
    }
    header('Location: airlines.php');
    exit();
}

// Get all airlines
$airlines = [];
$result = $conn->query("SELECT * FROM airlines ORDER BY name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $airlines[] = $row;
    }
}

$pageTitle = 'Airlines';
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
                <h1>Manage Airlines</h1>
                <p>Add, remove, and manage partner airlines</p>
            </div>
            
            <?php showFlash(); ?>
            
            <!-- Add Airline Form -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-plus-circle"></i> Add New Airline</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="" style="max-width: 500px;">
                        <input type="hidden" name="add_airline" value="1">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Airline Name <span class="required">*</span></label>
                                <input type="text" name="name" placeholder="e.g. Air Peace" required>
                            </div>
                            <div class="form-group">
                                <label>Airline Code</label>
                                <input type="text" name="code" placeholder="e.g. APK" maxlength="10">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Airline
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Airlines List -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-plane"></i> All Airlines (<?php echo count($airlines); ?>)</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($airlines)): ?>
                    <div class="empty-state">
                        <i class="fas fa-plane"></i>
                        <h3>No airlines found</h3>
                        <p>Add your first airline using the form above</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Status</th>
                                    <th>Added</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($airlines as $airline): ?>
                                <tr>
                                    <td><?php echo $airline['id']; ?></td>
                                    <td><strong><?php echo $airline['name']; ?></strong></td>
                                    <td><?php echo $airline['code'] ?: '-'; ?></td>
                                    <td>
                                        <a href="?toggle=<?php echo $airline['id']; ?>" class="badge-status badge-<?php echo $airline['status'] ? 'confirmed' : 'cancelled'; ?>" style="cursor: pointer;">
                                            <?php echo $airline['status'] ? 'Active' : 'Inactive'; ?>
                                        </a>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($airline['created_at'])); ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="?delete=<?php echo $airline['id']; ?>" class="action-btn delete" data-confirm="Are you sure you want to remove this airline?" title="Remove">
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
