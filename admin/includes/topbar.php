<?php
/**
 * Admin Topbar Include
 */

// Get unread messages count
$newContacts = getCount($conn, 'contact_messages', 'is_read = 0');
?>
<header class="top-header">
    <div class="header-left">
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </button>
        <div class="breadcrumb">
            <a href="dashboard.php">Admin</a>
            <span>/</span>
            <span><?php echo $pageTitle; ?></span>
        </div>
    </div>
    
    <div class="header-right">
        <a href="messages.php" class="header-icon" title="Messages">
            <i class="fas fa-envelope"></i>
            <?php if ($newContacts > 0): ?>
            <span class="badge"><?php echo $newContacts; ?></span>
            <?php endif; ?>
        </a>
        <a href="../index.php" target="_blank" class="header-icon" title="View Website">
            <i class="fas fa-external-link-alt"></i>
        </a>
    </div>
</header>
