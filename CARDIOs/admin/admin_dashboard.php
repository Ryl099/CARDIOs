<?php
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../login.html');
    exit;
}

$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    
</head>
<body>
    <nav class="navbar">
        <h1>Admin Dashboard</h1>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($admin_name); ?></span>
            <form method="POST" action="logout.php" style="display: inline;">
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>
    
    <div class="dashboard-container">
        <div class="welcome-card">
            <h2>Welcome to Admin Panel</h2>
            <p>Manage your application from here</p>
        </div>
        
        <div class="admin-info">
            <h3>Admin Information</h3>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Admin ID</div>
                    <div class="info-value"><?php echo htmlspecialchars($admin_id); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($admin_name); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($admin_email); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Login Time</div>
                    <div class="info-value"><?php echo date('Y-m-d H:i:s'); ?></div>
                </div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">125</div>
                <div>Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">43</div>
                <div>Active Sessions</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">8</div>
                <div>Reports</div>
            </div>
        </div>
        
        <div class="admin-actions">
            <a href="manage_users.php" class="action-btn">Manage Users</a>
            <a href="view_reports.php" class="action-btn">View Reports</a>
            <a href="system_settings.php" class="action-btn">System Settings</a>
            <a href="analytics.php" class="action-btn">Analytics</a>
        </div>
    </div>
</body>
</html>