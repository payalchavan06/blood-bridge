<?php
session_start();
require_once 'config.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "You must be logged in to post a public blood request.";
    header("Location: login.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accept_request'])) {
    $request_id = (int)$_POST['request_id'];
    $receiver_id = (int)$_POST['receiver_id'];
    $blood_group = $_POST['blood_group'];
    $location = $_POST['location'];
    $donor_id = $_SESSION['user_id'];

    if ($_SESSION['role'] === 'donor') {
        $stmt = $conn->prepare("INSERT INTO donations (donor_id, receiver_id, request_id, blood_group, location, status) VALUES (?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iiiss", $donor_id, $receiver_id, $request_id, $blood_group, $location);
        if ($stmt->execute()) {
            // Remove from requests table
            $del_stmt = $conn->prepare("DELETE FROM requests WHERE id = ?");
            $del_stmt->bind_param("i", $request_id);
            $del_stmt->execute();
            $del_stmt->close();
            $_SESSION['success'] = "Request accepted successfully! You can view it in 'My Donations'.";
        } else {
            $_SESSION['error'] = "Error: " . $stmt->error;
        }
        $stmt->close();
        header("Location: request.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['accept_request'])) {
    $receiver_id = $_SESSION['user_id'];
    $blood = $_POST['blood_group'];
    $location = trim($_POST['location']);

    $stmt = $conn->prepare("INSERT INTO requests (receiver_id, blood_group, location) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $receiver_id, $blood, $location);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Public Blood Request Posted Successfully!";
        header("Location: index.php");
        exit();
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch active requests
$active_requests = [];
$req_stmt = $conn->query("SELECT r.id, r.receiver_id, r.blood_group, r.location, r.created_at, u.name as receiver_name FROM requests r JOIN users u ON r.receiver_id = u.id ORDER BY r.created_at DESC");
if ($req_stmt) {
    while ($row = $req_stmt->fetch_assoc()) {
        $active_requests[] = $row;
    }
}
?>

<!-- HERO BACKGROUND -->
<div class="hero-small" style="min-height: calc(100vh - 80px);">

    <div class="form-container">
        <h2>Request Blood 🩸</h2>
        <p class="subtitle">Broadcast your need to all donors</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="color: #b31217; background-color: #f8dbdb; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: left; border: 1px solid #eba4a4;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="request.php" method="POST">

            <!-- Receiver ID removed, automatically linked to session ID -->

            <select name="blood_group" required>
                <option value="">Select Blood Group Needed</option>
                <option>A+</option><option>A-</option>
                <option>B+</option><option>B-</option>
                <option>O+</option><option>O-</option>
                <option>AB+</option><option>AB-</option>
            </select>

            <input type="text" name="location" placeholder="Enter Hospital/City Location" required>

            <button type="submit">Post Public Request</button>

        </form>

        <p class="bottom-text">
            For specific donors, use the <a href="search.php">Search</a> feature to send a direct request.
        </p>

        <hr style="margin-top: 40px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
        <h2 style='color:#0f172a; margin-bottom: 20px;'>Active Public Requests</h2>
        
        <?php if (count($active_requests) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($active_requests as $row): ?>
                    <div class='card' style="height: auto; padding: 20px; text-align: left; background: white; border: 1px solid #e2e8f0;">
                        <h3 style="margin-bottom: 8px; color: #1e293b;"><?php echo htmlspecialchars($row['receiver_name']); ?> is looking for blood</h3>
                        <p style="margin: 5px 0; color: #475569;">🩸 Needed: <strong style="color: #ef4444;"><?php echo htmlspecialchars($row['blood_group']); ?></strong></p>
                        <p style="margin: 5px 0; color: #475569;">📍 Location: <?php echo htmlspecialchars($row['location']); ?></p>
                        <p style="margin: 5px 0; font-size: 12px; color: #94a3b8;">📅 <?php echo date("F j, Y, g:i a", strtotime($row['created_at'])); ?></p>
                        
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'donor' && $_SESSION['user_id'] != $row['receiver_id']): ?>
                        <form action="request.php" method="POST" style="margin-top: 15px; text-align: right; display: block; border: none; padding: 0; box-shadow: none; background: transparent;">
                            <input type="hidden" name="accept_request" value="1">
                            <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="receiver_id" value="<?php echo $row['receiver_id']; ?>">
                            <input type="hidden" name="blood_group" value="<?php echo htmlspecialchars($row['blood_group']); ?>">
                            <input type="hidden" name="location" value="<?php echo htmlspecialchars($row['location']); ?>">
                            <button type="submit" style="background: #22c55e; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 14px; width: auto; display: inline-block;">Accept & Donate ✅</button>
                        </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: #64748b; font-size: 16px;">There are currently no active public blood requests.</p>
        <?php endif; ?>

    </div>

</div>

</body>
</html>