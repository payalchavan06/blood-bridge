<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$unread_count = 0;
// Note: $conn is defined in config.php which is required before header.php is included.
if (isset($_SESSION['user_id']) && isset($conn)) {
    $uid = $_SESSION['user_id'];
    $unread_stmt = $conn->prepare("SELECT COUNT(*) as unread FROM notifications WHERE receiver_id = ? AND status = 'unread'");
    if ($unread_stmt) {
        $unread_stmt->bind_param("i", $uid);
        $unread_stmt->execute();
        $unread_res = $unread_stmt->get_result()->fetch_assoc();
        $unread_count = $unread_res['unread'];
        $unread_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation System</title>
    <link rel="stylesheet" href="/blood-donor/style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">🩸 Blood Donation System</div>
    <div class="menu">
        <a href="/blood-donor/index.php">Home</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] === 'admin'): ?>
                <a href="/blood-donor/admin/dashboard.php">Dashboard</a>
            <?php else: ?>
                <a href="/blood-donor/search.php">Search Donors</a>
                <a href="/blood-donor/request.php">Requests</a>
                <a href="/blood-donor/messages.php" style="position: relative;">
                    Inbox
                    <?php if ($unread_count > 0): ?>
                        <span style="background: #ef4444; color: white; border-radius: 50px; padding: 2px 6px; font-size: 11px; position: absolute; top: -10px; right: -15px; font-weight: bold; line-height: 1;"><?php echo $unread_count; ?></span>
                    <?php endif; ?>
                </a>
                <a href="/blood-donor/my_donations.php"><?php echo $_SESSION['role'] === 'donor' ? 'My Donations' : 'History'; ?></a>
                <?php if($_SESSION['role'] === 'donor'): ?>
                    <a href="/blood-donor/donor_dashboard.php">My Profile</a>
                <?php endif; ?>
            <?php endif; ?>
            <a href="/blood-donor/logout.php">Logout</a>
        <?php else: ?>
            <a href="/blood-donor/login.php">Login</a>
            <a href="/blood-donor/register.php">Register</a>
        <?php endif; ?>
    </div>
</div>

<!-- Flash Messages -->
<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger">
        <?php 
            echo htmlspecialchars($_SESSION['error']); 
            unset($_SESSION['error']);
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?php 
            echo htmlspecialchars($_SESSION['success']); 
            unset($_SESSION['success']);
        ?>
    </div>
<?php endif; ?>
