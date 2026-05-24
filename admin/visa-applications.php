<?php
require_once '../config.php';
requireAdmin();

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM visa_applications WHERE id = $id";
    if ($conn->query($sql)) {
        setFlash('success', 'Application deleted successfully');
    } else {
        setFlash('error', 'Failed to delete application');
    }
    header('Location: visa-applications.php');
    exit();
}

// Handle Status Update
if (isset($_GET['status']) && is_numeric($_GET['status']) && isset($_GET['s'])) {
    $id = intval($_GET['status']);
    $status = sanitize($conn, $_GET['s']);
    $allowed = ['pending', 'processing', 'approved', 'rejected', 'completed'];
    if (in_array($status, $allowed)) {
        $sql = "UPDATE visa_applications SET status = '$status' WHERE id = $id";
        if ($conn->query($sql)) {
            setFlash('success', 'Status updated');
        } else {
            setFlash('error', 'Failed to update status');
        }
    }
    header('Location: visa-applications.php');
    exit();
}

// Get applications with filters
$status_filter = sanitize($conn, $_GET['status'] ?? '');
$visa_type = sanitize($conn, $_GET['visa_type'] ?? '');
$search = sanitize($conn, $_GET['search'] ?? '');
$page = intval($_GET['page'] ?? 1);

$where = [];
if ($status_filter) $where[] = "status = '$status_filter'";
if ($visa_type) $where[] = "visa_type = '$visa_type'";
if ($search) $where[] = "(fullname LIKE '%$search%' OR application_ref LIKE '%$search%' OR passport_number LIKE '%$search%')";
$whereClause = !empty($where) ? implode(' AND ', $where) : '';

$result = paginate($conn, 'visa_applications', $page, 15, $whereClause);

// Get visa types for filter
$visaTypes = [];
$typesResult = $conn->query("SELECT DISTINCT visa_type FROM visa_applications ORDER BY visa_type");
if ($typesResult) {
    while ($row = $typesResult->fetch_assoc()) {
        $visaTypes[] = $row['visa_type'];
    }
}

$pageTitle = 'Visa Applications';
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
                <h1>Visa Applications</h1>
                <p>Manage visa processing applications</p>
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
                    <select name="visa_type" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <?php foreach ($visaTypes as $type): ?>
                        <option value="<?php echo $type; ?>" <?php echo $visa_type === $type ? 'selected' : ''; ?>><?php echo $type; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="search" placeholder="Search applications..." value="<?php echo $search; ?>" style="flex: 1; min-width: 200px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <!-- Applications Table -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-passport"></i> Applications (<?php echo $result['total']; ?>)</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($result['data'])): ?>
                    <div class="empty-state">
                        <i class="fas fa-passport"></i>
                        <h3>No applications found</h3>
                        <p>Visa applications will appear here when customers apply</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Ref</th>
                                    <th>Full Name</th>
                                    <th>Passport</th>
                                    <th>Nationality</th>
                                    <th>Contact</th>
                                    <th>Visa Type</th>
                                    <th>Travel Date</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($result['data'] as $app): ?>
                                <tr>
                                    <td><strong><?php echo $app['application_ref']; ?></strong></td>
                                    <td><?php echo $app['fullname']; ?></td>
                                    <td><?php echo $app['passport_number']; ?></td>
                                    <td><?php echo $app['nationality']; ?></td>
                                    <td><small><?php echo $app['email']; ?><br><?php echo $app['phone']; ?></small></td>
                                    <td><?php echo $app['visa_type']; ?></td>
                                    <td><?php echo formatDate($app['travel_date']); ?></td>
                                    <td>
                                        <select onchange="updateStatus(<?php echo $app['id']; ?>, this.value)" style="padding: 4px 8px; font-size: 0.8rem;">
                                            <option value="pending" <?php echo $app['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="processing" <?php echo $app['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                            <option value="approved" <?php echo $app['status'] === 'approved' ? 'selected' : ''; ?>>Approved</option>
                                            <option value="rejected" <?php echo $app['status'] === 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                                            <option value="completed" <?php echo $app['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        </select>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($app['created_at'])); ?></td>
                                    <td>
                                        <div class="action-btns">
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
                        <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status_filter; ?>&visa_type=<?php echo $visa_type; ?>&search=<?php echo $search; ?>">Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                        <?php if ($i == $page): ?>
                        <span class="current"><?php echo $i; ?></span>
                        <?php elseif (abs($i - $page) < 3 || $i == 1 || $i == $result['pages']): ?>
                        <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&visa_type=<?php echo $visa_type; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                        <?php elseif (abs($i - $page) === 3): ?>
                        <span>...</span>
                        <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $result['pages']): ?>
                        <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status_filter; ?>&visa_type=<?php echo $visa_type; ?>&search=<?php echo $search; ?>">Next</a>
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
