<?php
require_once '../config.php';
requireAdmin();

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $type = sanitize($conn, $_GET['type'] ?? 'local');
    $table = $type === 'international' ? 'international_bookings' : 'local_bookings';
    $sql = "DELETE FROM $table WHERE id = $id";
    if ($conn->query($sql)) {
        setFlash('success', 'Booking deleted successfully');
    } else {
        setFlash('error', 'Failed to delete booking');
    }
    header('Location: bookings.php');
    exit();
}

// Handle Status Update
if (isset($_GET['status']) && is_numeric($_GET['status']) && isset($_GET['s'])) {
    $id = intval($_GET['status']);
    $status = sanitize($conn, $_GET['s']);
    $type = sanitize($conn, $_GET['type'] ?? 'local');
    $table = $type === 'international' ? 'international_bookings' : 'local_bookings';
    
    $allowed = ['pending', 'confirmed', 'cancelled', 'completed'];
    if (in_array($status, $allowed)) {
        $sql = "UPDATE $table SET status = '$status' WHERE id = $id";
        if ($conn->query($sql)) {
            setFlash('success', 'Booking status updated');
        } else {
            setFlash('error', 'Failed to update status');
        }
    }
    header('Location: bookings.php');
    exit();
}

// Get bookings with filters
$type = sanitize($conn, $_GET['type'] ?? 'local');
$status_filter = sanitize($conn, $_GET['status'] ?? '');
$search = sanitize($conn, $_GET['search'] ?? '');
$page = intval($_GET['page'] ?? 1);

// Build WHERE clause
$where = [];
if ($status_filter) $where[] = "status = '$status_filter'";
if ($search) $where[] = "(fullname LIKE '%$search%' OR booking_ref LIKE '%$search%' OR email LIKE '%$search%')";
$whereClause = !empty($where) ? implode(' AND ', $where) : '';

if ($type === 'international') {
    $result = paginate($conn, 'international_bookings', $page, 15, $whereClause);
} else {
    $joinWhere = $whereClause;
    $sql = "SELECT lb.*, lr.route_code, lr.origin, lr.destination, a.name as airline_name 
            FROM local_bookings lb 
            JOIN local_routes lr ON lb.route_id = lr.id 
            JOIN airlines a ON lb.airline_id = a.id";
    if ($joinWhere) $sql .= " WHERE $joinWhere";
    $sql .= " ORDER BY lb.created_at DESC LIMIT " . (($page - 1) * 15) . ", 15";
    
    $bookings = [];
    $queryResult = $conn->query($sql);
    if ($queryResult) {
        while ($row = $queryResult->fetch_assoc()) {
            $bookings[] = $row;
        }
    }
    
    $countSql = "SELECT COUNT(*) as total FROM local_bookings lb JOIN local_routes lr ON lb.route_id = lr.id JOIN airlines a ON lb.airline_id = a.id";
    if ($joinWhere) $countSql .= " WHERE $joinWhere";
    $countResult = $conn->query($countSql);
    $total = $countResult->fetch_assoc()['total'];
    $result = [
        'data' => $bookings,
        'total' => $total,
        'pages' => ceil($total / 15),
        'current' => $page,
        'perPage' => 15
    ];
}

$pageTitle = 'Bookings';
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
                <h1>Bookings</h1>
                <p>Manage all flight bookings</p>
            </div>
            
            <?php showFlash(); ?>
            
            <!-- Filters -->
            <div class="filter-bar">
                <a href="?type=local" class="btn <?php echo $type === 'local' ? 'btn-primary' : 'btn-secondary'; ?>">
                    <i class="fas fa-plane"></i> Local Flights
                </a>
                <a href="?type=international" class="btn <?php echo $type === 'international' ? 'btn-primary' : 'btn-secondary'; ?>">
                    <i class="fas fa-globe"></i> International
                </a>
                
                <form method="GET" action="" style="display: flex; gap: 10px; margin-left: auto;">
                    <input type="hidden" name="type" value="<?php echo $type; ?>">
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="confirmed" <?php echo $status_filter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo $status_filter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                    <input type="text" name="search" placeholder="Search bookings..." value="<?php echo $search; ?>">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <!-- Bookings Table -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-calendar-check"></i> <?php echo ucfirst($type); ?> Bookings (<?php echo $result['total']; ?>)</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($result['data'])): ?>
                    <div class="empty-state">
                        <i class="fas fa-calendar"></i>
                        <h3>No bookings found</h3>
                        <p><?php echo $search ? 'Try different search terms' : 'Bookings will appear here when customers make reservations'; ?></p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Ref</th>
                                    <th>Customer</th>
                                    <th>Contact</th>
                                    <?php if ($type === 'local'): ?>
                                    <th>Route</th>
                                    <th>Airline</th>
                                    <?php else: ?>
                                    <th>From - To</th>
                                    <?php endif; ?>
                                    <th>Date</th>
                                    <th>Class</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($result['data'] as $booking): ?>
                                <tr>
                                    <td><strong><?php echo $booking['booking_ref']; ?></strong></td>
                                    <td><?php echo $booking['fullname']; ?></td>
                                    <td><small><?php echo $booking['email']; ?><br><?php echo $booking['phone']; ?></small></td>
                                    <?php if ($type === 'local'): ?>
                                    <td><?php echo $booking['route_code']; ?><br><small><?php echo $booking['origin'] . ' - ' . $booking['destination']; ?></small></td>
                                    <td><?php echo $booking['airline_name']; ?></td>
                                    <?php else: ?>
                                    <td><?php echo $booking['from_city'] . ' - ' . $booking['to_city']; ?></td>
                                    <?php endif; ?>
                                    <td><?php echo formatDate($booking['travel_date'] ?? $booking['departure_date']); ?></td>
                                    <td><?php echo ucfirst($booking['class_type']); ?></td>
                                    <td><?php echo isset($booking['total_amount']) && $booking['total_amount'] ? formatCurrency($booking['total_amount']) : 'N/A'; ?></td>
                                    <td>
                                        <select onchange="updateStatus(<?php echo $booking['id']; ?>, this.value, '<?php echo $type; ?>')" style="padding: 4px 8px; font-size: 0.8rem;">
                                            <option value="pending" <?php echo $booking['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $booking['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="completed" <?php echo $booking['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="cancelled" <?php echo $booking['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="?type=<?php echo $type; ?>&delete=<?php echo $booking['id']; ?>" class="action-btn delete" data-confirm="Delete this booking?" title="Delete">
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
                        <a href="?type=<?php echo $type; ?>&page=<?php echo $page - 1; ?>&status=<?php echo $status_filter; ?>&search=<?php echo $search; ?>">Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                        <?php if ($i == $page): ?>
                        <span class="current"><?php echo $i; ?></span>
                        <?php elseif (abs($i - $page) < 3 || $i == 1 || $i == $result['pages']): ?>
                        <a href="?type=<?php echo $type; ?>&page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                        <?php elseif (abs($i - $page) === 3): ?>
                        <span>...</span>
                        <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $result['pages']): ?>
                        <a href="?type=<?php echo $type; ?>&page=<?php echo $page + 1; ?>&status=<?php echo $status_filter; ?>&search=<?php echo $search; ?>">Next</a>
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
function updateStatus(id, status, type) {
    window.location.href = '?status=' + id + '&s=' + status + '&type=' + type;
}
</script>
</body>
</html>
