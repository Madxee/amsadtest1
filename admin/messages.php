<?php
require_once '../config.php';
requireAdmin();

// Handle Delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM contact_messages WHERE id = $id";
    if ($conn->query($sql)) {
        setFlash('success', 'Message deleted successfully');
    } else {
        setFlash('error', 'Failed to delete message');
    }
    header('Location: messages.php');
    exit();
}

// Handle Mark as Read
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $id = intval($_GET['read']);
    $sql = "UPDATE contact_messages SET is_read = 1 WHERE id = $id";
    $conn->query($sql);
    header('Location: messages.php');
    exit();
}

// Handle Mark All as Read
if (isset($_GET['readall'])) {
    $sql = "UPDATE contact_messages SET is_read = 1";
    $conn->query($sql);
    setFlash('success', 'All messages marked as read');
    header('Location: messages.php');
    exit();
}

// Get messages
$status_filter = sanitize($conn, $_GET['status'] ?? '');
$search = sanitize($conn, $_GET['search'] ?? '');
$page = intval($_GET['page'] ?? 1);

$where = [];
if ($status_filter === 'unread') $where[] = "is_read = 0";
if ($status_filter === 'read') $where[] = "is_read = 1";
if ($search) $where[] = "(fullname LIKE '%$search%' OR email LIKE '%$search%' OR subject LIKE '%$search%' OR message LIKE '%$search%')";
$whereClause = !empty($where) ? implode(' AND ', $where) : '';

$result = paginate($conn, 'contact_messages', $page, 15, $whereClause, 'created_at DESC');

// View single message
$view_id = isset($_GET['view']) ? intval($_GET['view']) : 0;
$viewMsg = null;
if ($view_id) {
    $result_view = $conn->query("SELECT * FROM contact_messages WHERE id = $view_id");
    if ($result_view) $viewMsg = $result_view->fetch_assoc();
    // Mark as read
    $conn->query("UPDATE contact_messages SET is_read = 1 WHERE id = $view_id");
}

$pageTitle = 'Messages';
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
                <h1>Contact Messages</h1>
                <p>Manage messages from website visitors</p>
            </div>
            
            <?php showFlash(); ?>
            
            <!-- Filters -->
            <div class="filter-bar">
                <a href="?readall" class="btn btn-success"><i class="fas fa-check-double"></i> Mark All Read</a>
                
                <form method="GET" action="" style="display: flex; gap: 10px; margin-left: auto;">
                    <select name="status" onchange="this.form.submit()">
                        <option value="">All Messages</option>
                        <option value="unread" <?php echo $status_filter === 'unread' ? 'selected' : ''; ?>>Unread</option>
                        <option value="read" <?php echo $status_filter === 'read' ? 'selected' : ''; ?>>Read</option>
                    </select>
                    <input type="text" name="search" placeholder="Search messages..." value="<?php echo $search; ?>">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <?php if ($viewMsg): ?>
            <!-- Message Detail View -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-envelope-open"></i> <?php echo $viewMsg['subject']; ?></h3>
                    <a href="messages.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
                </div>
                <div class="card-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid var(--light-gray);">
                        <div>
                            <p><strong>From:</strong> <?php echo $viewMsg['fullname']; ?></p>
                            <p><strong>Email:</strong> <a href="mailto:<?php echo $viewMsg['email']; ?>"><?php echo $viewMsg['email']; ?></a></p>
                        </div>
                        <div>
                            <p><strong>Phone:</strong> <?php echo $viewMsg['phone'] ?: 'N/A'; ?></p>
                            <p><strong>Date:</strong> <?php echo date('F j, Y g:i A', strtotime($viewMsg['created_at'])); ?></p>
                        </div>
                    </div>
                    <div style="background: var(--off-white); padding: 25px; border-radius: 8px;">
                        <h4 style="color: var(--primary); margin-bottom: 15px;">Message:</h4>
                        <p style="line-height: 1.8;"><?php echo nl2br($viewMsg['message']); ?></p>
                    </div>
                    <div style="margin-top: 20px; display: flex; gap: 10px;">
                        <a href="mailto:<?php echo $viewMsg['email']; ?>?subject=Re: <?php echo urlencode($viewMsg['subject']); ?>" class="btn btn-primary">
                            <i class="fas fa-reply"></i> Reply via Email
                        </a>
                        <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $viewMsg['phone'] ?? ''); ?>" target="_blank" class="btn btn-success">
                            <i class="fab fa-whatsapp"></i> Reply via WhatsApp
                        </a>
                        <a href="?delete=<?php echo $viewMsg['id']; ?>" class="btn btn-danger" data-confirm="Delete this message?">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Messages Table -->
            <div class="card">
                <div class="card-header">
                    <h3><i class="fas fa-envelope"></i> Messages (<?php echo $result['total']; ?>)</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($result['data'])): ?>
                    <div class="empty-state">
                        <i class="fas fa-envelope"></i>
                        <h3>No messages found</h3>
                        <p>Contact messages will appear here when visitors use the contact form</p>
                    </div>
                    <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>From</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message Preview</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($result['data'] as $msg): ?>
                                <tr style="<?php echo $msg['is_read'] ? '' : 'font-weight: 600; background: rgba(26, 58, 92, 0.03);'; ?>">
                                    <td>
                                        <?php if (!$msg['is_read']): ?>
                                        <span class="badge-status badge-pending">New</span>
                                        <?php else: ?>
                                        <span class="badge-status badge-completed">Read</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $msg['fullname']; ?></td>
                                    <td><?php echo $msg['email']; ?></td>
                                    <td><?php echo $msg['subject']; ?></td>
                                    <td><?php echo substr($msg['message'], 0, 50) . (strlen($msg['message']) > 50 ? '...' : ''); ?></td>
                                    <td><?php echo date('M j, Y g:i A', strtotime($msg['created_at'])); ?></td>
                                    <td>
                                        <div class="action-btns">
                                            <a href="?view=<?php echo $msg['id']; ?>" class="action-btn view" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if (!$msg['is_read']): ?>
                                            <a href="?read=<?php echo $msg['id']; ?>" class="action-btn edit" title="Mark as Read">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <?php endif; ?>
                                            <a href="?delete=<?php echo $msg['id']; ?>" class="action-btn delete" data-confirm="Delete this message?" title="Delete">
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
                        <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status_filter; ?>&search=<?php echo $search; ?>">Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $result['pages']; $i++): ?>
                        <?php if ($i == $page): ?>
                        <span class="current"><?php echo $i; ?></span>
                        <?php elseif (abs($i - $page) < 3 || $i == 1 || $i == $result['pages']): ?>
                        <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>&search=<?php echo $search; ?>"><?php echo $i; ?></a>
                        <?php elseif (abs($i - $page) === 3): ?>
                        <span>...</span>
                        <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $result['pages']): ?>
                        <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status_filter; ?>&search=<?php echo $search; ?>">Next</a>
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
</body>
</html>
