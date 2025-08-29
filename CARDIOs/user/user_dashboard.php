<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'user') {
    header('Location: ../login.html');
    exit;
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
$user_contact = $_SESSION['user_contact'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    
</head>
<body>
    <nav class="navbar">
        <h1>Dashboard</h1>
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($user_name); ?></span>
            <form method="POST" action="logout.php" style="display: inline;">
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>
    
    <div class="dashboard-container">
        <div class="welcome-card">
            <h2>Welcome to Your Dashboard</h2>
            <p>Manage your account and access your services</p>
        </div>
        
        <div class="profile-section">
            <h3 style="margin-bottom: 1rem;">Profile Information</h3>
            <div class="profile-info">
                <div class="info-item">
                    <div class="info-label">Full Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($user_name); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($user_email); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Contact</div>
                    <div class="info-value"><?php echo htmlspecialchars($user_contact ?: 'Not provided'); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">User ID</div>
                    <div class="info-value"><?php echo htmlspecialchars($user_id); ?></div>
                </div>
            </div>
            
            <h3 style="margin-bottom: 1rem;">Quick Actions</h3>
            <div class="quick-actions">
                <a href="update_profile.php" class="action-btn">Update Profile</a>
                <a href="change_password.php" class="action-btn">Change Password</a>
                <a href="view_history.php" class="action-btn">View History</a>
                <a href="support.php" class="action-btn">Support</a>
            </div>
        </div>
    </div>
</body>
</html>