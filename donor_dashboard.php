<?php
require_once 'config.php';
include 'header.php';

// Only logged in donors can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'donor') {
    $_SESSION['error'] = "Unauthorized access.";
    header("Location: index.php");
    exit();
}

$donor_id = $_SESSION['user_id'];

// Handle Availability Toggle
if (isset($_POST['toggle_availability'])) {
    $new_status = (int)$_POST['availability_status'];
    $stmt = $conn->prepare("UPDATE users SET is_available = ? WHERE id = ?");
    $stmt->bind_param("ii", $new_status, $donor_id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['success'] = "Your availability has been updated!";
    header("Location: donor_dashboard.php");
    exit();
}

// Fetch current availability (default to 1 if not set)
$is_available = 1;
$avail_stmt = $conn->prepare("SELECT is_available FROM users WHERE id = ?");
$avail_stmt->bind_param("i", $donor_id);
if ($avail_stmt->execute()) {
    $avail_res = $avail_stmt->get_result();
    if ($avail_res->num_rows > 0) {
        $is_available = $avail_res->fetch_assoc()['is_available'];
    }
}
$avail_stmt->close();
?>

<!-- DASHBOARD UI -->
<div class="hero-small" style="min-height: calc(100vh - 80px); flex-direction: column; justify-content: flex-start; padding-top: 50px;">

    <div class="form-container" style="width: 600px;">
        <h2>My Dashboard 🩸</h2>
        <p class="subtitle" style="margin-bottom: 20px;">Welcome back, <?php echo htmlspecialchars($_SESSION['name']); ?></p>

        <!-- Availability Toggle -->
        <div style="background: #f8fafc; padding: 15px; border-radius: 10px; margin-bottom: 25px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);">
            <form action="donor_dashboard.php" method="POST" style="margin: 0; display: flex; justify-content: space-between; align-items: center;">
                <input type="hidden" name="toggle_availability" value="1">
                <span style="font-weight: 600; color: #1e293b; font-size: 15px;">My Donation Status:</span>
                <select name="availability_status" onchange="this.form.submit()" style="width: auto; padding: 8px 12px; margin: 0; border: 2px solid <?php echo $is_available ? '#22c55e' : '#ef4444'; ?>; color: #1e293b; font-weight: bold; background: white;">
                    <option value="1" <?php if($is_available) echo 'selected'; ?>>✅ Available</option>
                    <option value="0" <?php if(!$is_available) echo 'selected'; ?>>❌ Not Available</option>
                </select>
            </form>
            <p style="font-size: 13px; color: #64748b; margin-top: 10px; text-align: left;">
                Change this to "Not Available" if you recently donated or simply won't be able to donate anytime soon. You will be hidden from search results safely.
            </p>
        </div>

        <!-- Link to unified messaging -->
        <div style="text-align: center; margin-top: 30px;">
            <a href="messages.php" class="btn red" style="display: block; margin: 0; padding: 15px; border-radius: 10px; text-decoration: none;">
                📥 Open Inbox
            </a>
            <p style="font-size: 13px; color: #64748b; margin-top: 10px;">Check your messages to communicate directly with patients and receivers.</p>
        </div>

    </div>

</div>

</body>
</html>