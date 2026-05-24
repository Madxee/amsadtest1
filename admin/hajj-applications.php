<?php
require_once '../config.php';
requireAdmin();

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM hajj_umrah_applications WHERE id = $id";
    if ($conn->query($sql)) {
        setFlash('success', 'Application deleted successfully');
    } else {
        setFlash('error', 'Failed to delete application');
    }
    header('Location: hajj-applications.php');
    exit();
}

// Handle Status Update
if (isset($_GET['status']) && is_numeric($_GET['status']) && isset($_GET['s'])) {
    $id = intval($_GET['status']);
    $status = sanitize($conn, $_GET['s']);
    $allowed = ['pending', 'processing', 'approved', 'rejected', 'completed'];
    if (in_array($status, $allowed)) {
        $sql = "UPDATE hajj_umrah_applications SET status = '$status' WHERE id = $id";
        if ($conn->query($sql)) {
            setFlash('success', 'Status updated');
        } else {
            setFlash('error', 'Failed to update status');
        }
    }
    header('Location: hajj-applications.php');
    exit();
}

// Handle View Details
$view_id = isset($_GET['view']) ? intval($_GET['view']) : 0;
$viewApp = null;
if ($view_id) {
    $result = $conn->query("SELECT * FROM hajj_umrah_applications WHERE id = $view_id");
    if ($result) $viewApp = $result->fetch_assoc();
}

// Get applications with filters
$status_filter = sanitize($conn, $_GET['status'] ?? '');
$package_filter = sanitize($conn, $_GET['package'] ?? '');
$search = sanitize($conn, $_GET['search'] ?? '');
$page = intval($_GET['page'] ?? 1);

$where = [];
if ($status_filter) $where[] = "status = '$status_filter'";
if ($package_filter) $where[] = "package_type = '$package_filter'";
if ($search) $where[] = "(surname LIKE '%$search%' OR firstname LIKE '%$search%' OR application_ref LIKE '%$search%' OR passport_number LIKE '%$search%')";
$whereClause = !empty($where) ? implode(' AND ', $where) : '';

$result = paginate($conn, 'hajj_umrah_applications', $page, 15, $whereClause);

$pageTitle = 'Hajj Applications';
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
                <h1>Hajj & Umrah Applications</h1>
                <p>Manage Hajj, Umrah, and Ramadan package applications</p>
            </div>
            
            <?php showFlash(); ?>
            
            <!-- Filters -->
            <div class="filter-bar">
                <form method="GET" action="" style="display: flex; gap: 10px; flex-wrap: wrap; width: 100%;">
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="processing" <?php echo $status_filter === 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="approved" <?php echo $status_filter === 'approved' ? 'selected' : ''; ?>>Approved</option>
                        <option value="rejected" <?php echo $status_filter === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    </select>
                    <select name="package" onchange="this.form.submit()">
                        <option value="">All Packages</option>
                        <option value="hajj" <?php echo $package_filter === 'hajj' ? 'selected' : ''; ?>>Hajj</option>
                        <option value="umrah" <?php echo $package_filter === 'umrah' ? 'selected' : ''; ?>>Umrah</option>
                        <option value="ramadan" <?php echo $package_filter === 'ramadan' ? 'selected' : ''; ?>>Ramadan</option>
                    </select>
                    <input type="text" name="search" placeholder="Search applications..." value="<?php echo $search; ?>" style="flex: 1; min-width: 200px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <?php if ($viewApp): ?>
            <!-- Application Detail View -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-user"></i> Application Details - <?php echo $viewApp['application_ref']; ?></h3>
                    <a href="hajj-applications.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                        <div>
                            <h4 style="color: var(--primary); margin-bottom: 15px; border-bottom: 2px solid var(--gold); padding-bottom: 10px;">Personal Information</h4>
                            <p><strong>Name:</strong> <?php echo $viewApp['surname'] . ' ' . $viewApp['firstname'] . ' ' . $viewApp['othername']; ?></p>
                            <p><strong>Gender:</strong> <?php echo ucfirst($viewApp['gender']); ?></p>
                            <p><strong>State of Origin:</strong> <?php echo $viewApp['state_of_origin']; ?></p>
                            <p><strong>Departure State:</strong> <?php echo $viewApp['departure_state']; ?></p>
                            <p><strong>Passport Number:</strong> <?php echo $viewApp['passport_number']; ?></p>
                            <p><strong>NIN Number:</strong> <?php echo $viewApp['nin_number']; ?></p>
                        </div>
                        <div>
                            <h4 style="color: var(--primary); margin-bottom: 15px; border-bottom: 2px solid var(--gold); padding-bottom: 10px;">Contact Information</h4>
                            <p><strong>Phone:</strong> <?php echo $viewApp['phone']; ?></p>
                            <p><strong>Email:</strong> <?php echo $viewApp['email']; ?></p>
                            <p><strong>Address:</strong> <?php echo nl2br($viewApp['address']); ?></p>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <h4 style="color: var(--primary); margin-bottom: 15px; border-bottom: 2px solid var(--gold); padding-bottom: 10px;">Travel Details</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                            <p><strong>Package:</strong> <?php echo ucfirst($viewApp['package_type']); ?></p>
                            <p><strong>Airline:</strong> <?php echo $viewApp['airline'] ?: 'Not specified'; ?></p>
                            <p><strong>Status:</strong> <span class="badge-status badge-<?php echo $viewApp['status']; ?>"><?php echo ucfirst($viewApp['status']); ?></span></p>
                            <p><strong>Departure:</strong> <?php echo formatDate($viewApp['departure_date']); ?></p>
                            <p><strong>Return:</strong> <?php echo formatDate($viewApp['return_date']); ?></p>
                            <p><strong>Applied:</strong> <?php echo date('M j, Y', strtotime($viewApp['created_at'])); ?></p>
                        </div>
                    </div>
                    
                    <?php if ($viewApp['passport_photo'] || $viewApp['passport_id'] || $viewApp['nin_slip']): ?>
                    <div style="margin-top: 20px;">
                        <h4 style="color: var(--primary); margin-bottom: 15px; border-bottom: 2px solid var(--gold); padding-bottom: 10px;">Uploaded Documents</h4>
                        <div style="display: flex; gap: 20px;">
                            <?php if ($viewApp['passport_photo']): ?>
                            <div style="text-align: center;">
                                <p><strong>Passport Photo</strong></p>
                                <a href="../assets/uploads/<?php echo $viewApp['passport_photo']; ?>" target="_blank" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> View Photo
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if ($viewApp['passport_id']): ?>
                            <div style="text-align: center;">
                                <p><strong>Passport ID</strong></p>
                                <a href="../assets/uploads/<?php echo $viewApp['passport_id']; ?>" target="_blank" class="btn btn-info btn-sm">
                                    <i class="fas fa-file"></i> View Document
                                </a>
                            </div>
                            <?php endif; ?>
                            <?php if ($viewApp['nin_slip']): ?>
                            <div style="text-align: center;">
                                <p><strong>NIN Slip</strong></p>
                                <a href="../assets/uploads/<?php echo $viewApp['nin_slip']; ?>" target="_blank" class="btn btn-info btn-sm">
                                    <i class="fas fa-file"></i> View Document
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Applications Table -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-mosque"></i> Applications (<?php echo $result['total']; ?>)</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($result['data'])): ?>
                    <div class="empty-state">
                        <i class="fas fa-mosque"></i>
                        <h3>No applications found</h3>
                        <p>Hajj and Umrah applications will appear here when customers apply</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Ref</th>
                                    <th>Name</th>
                                    <th>Package</th>
                                    <th>Passport</th>
                                    <th>Gender</th>
                                    <th>Contact</th>
                                    <th>Travel Dates</th>
                                    <th>Status</th>
                                    <th>Docs</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($result['data'] as $app): ?>
                                <tr>
                                    <td><strong><?php echo $app['application_ref']; ?></strong></td>
                                    <td><?php echo $app['surname'] . ' ' . $app['firstname']; ?></td>
                                    <td><?php echo ucfirst($app['package_type']); ?></td>
                                    <td><?php echo $app['passport_number']; ?></td>
                                    <td><?php echo ucfirst($app['gender']); ?></td>
                                    <td><small><?php echo $app['phone']; ?><br><?php echo $app['email']; ?></small></td>
                                    <td><small>Dep: <?php echo formatDate($app['departure_date']); ?><br>Ret: <?php echo formatDate($app['return_date']); ?></small></td>
                                    <td>
                                        <select onchange="updateStatus(<?php echo $app['id']; ?>, this.value)" style="padding: 4px 8px; font-size: 0.8rem;">
                                            <option value="pending" <?php echo $app['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="processing" <?php echo $app['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                            <option value="approved" <?php echo $app['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                            <option value="rejected" <?php echo $app['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                            <option value="completed" <?php echo $app['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        </select>
                                    </td>
                                    <td>
                                        <?php 
                                        $docs = 0;
                                        if ($app['passport_photo']) $docs++;
                                        if ($app['passport_id']) $docs++;
                                        if ($app['nin_slip']) $docs++;
                                        ?>
                                        <span class="badge-status badge-<?php echo $docs === 3 ? 'confirmed' : ($docs > 0 ? 'processing' : 'pending'); ?>">
                                            <?php echo $docs; ?>/3
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="?view=<?php echo $app['id']; ?>" class="action-btn view" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="?delete=<?php echo $app['id']; ?>" class="action-btn delete" data-confirm="Delete this application?" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($result['pages'] > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status_filter; ?>&package=<?php echo $package_filter; ?>&search=<?php echo $search; ?>">Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                        <?php if ($i == $page): ?>
                        <span class="current"><?php echo $i; ?></span>
                        <?php elseif (abs($i - $page) < 3 || $i == 1 || $i == $result['pages']): ?>
                        <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&package=<?php echo $package_filter; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                        <?php elseif (abs($i - $page) === 3): ?>
                        <span>...</span>
                        <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $result['pages']): ?>
                        <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status_filter; ?>&package=<?php echo $package_filter; ?>&search=<?php echo $search; ?>">Next</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="../assets/js/admin.js"></script>
<script>
function updateStatus(id, status) {
    window.location.href = '?status=' + id + '&s=' + status;
}
</script>
</body>
</html>
