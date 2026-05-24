<?php
/**
 * Admin Sidebar Include
 */
?>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-icon">A</div>
        <div>
            <h2>AMSAD</h2>
            <span>Admin Panel</span>
        </div>
    </div>
    
    <div class="sidebar-user">
        <div class="user-avatar">
            <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
        </div>
        <div class="user-info">
            <h4><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></h4>
            <p><?php echo $_SESSION['admin_email'] ?? ''; ?></p>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Main</div>
            <a href="dashboard.php" class="nav-item <?php echo $pageTitle === 'Dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Management</div>
            <a href="airlines.php" class="nav-item <?php echo $pageTitle === 'Airlines' ? 'active' : ''; ?>">
                <i class="fas fa-plane"></i>
                <span>Airlines</span>
            </a>
            <a href="routes.php" class="nav-item <?php echo $pageTitle === 'Routes' ? 'active' : ''; ?>">
                <i class="fas fa-route"></i>
                <span>Flight Routes</span>
            </a>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Bookings</div>
            <a href="bookings.php" class="nav-item <?php echo $pageTitle === 'Bookings' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-check"></i>
                <span>All Bookings</span>
            </a>
            <a href="visa-applications.php" class="nav-item <?php echo $pageTitle === 'Visa Applications' ? 'active' : ''; ?>">
                <i class="fas fa-passport"></i>
                <span>Visa Applications</span>
            </a>
            <a href="hajj-applications.php" class="nav-item <?php echo $pageTitle === 'Hajj Applications' ? 'active' : ''; ?>">
                <i class="fas fa-mosque"></i>
                <span>Hajj & Umrah</span>
            </a>
        </div>
        
        <div class="nav-section">
            <div class="nav-section-title">Messages</div>
            <a href="messages.php" class="nav-item <?php echo $pageTitle === 'Messages' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i>
                <span>Contact Messages</span>
            </a>
        </div>
    </nav>
    
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
