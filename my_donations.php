<?php
session_start();
require_once 'config.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please log in to view history.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch history
$history = [];
if ($role === 'donor') {
    $stmt = $conn->prepare("SELECT d.donation_id, d.blood_group, d.location, d.donation_date, d.status, u.name AS other_party FROM donations d JOIN users u ON d.receiver_id = u.id WHERE d.donor_id = ? ORDER BY d.donation_date DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    $stmt->close();
} else if ($role === 'receiver') {
    $stmt = $conn->prepare("SELECT d.donation_id, d.blood_group, d.location, d.donation_date, d.status, u.name AS other_party FROM donations d JOIN users u ON d.donor_id = u.id WHERE d.receiver_id = ? ORDER BY d.donation_date DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    $stmt->close();
} else {
    header("Location: admin/dashboard.php");
    exit();
}
?>

<div class="hero-small" style="min-height: calc(100vh - 80px); flex-direction: column; justify-content: flex-start; padding-top: 50px;">
    <div class="form-container" style="width: 800px; max-width: 95%;">
        <h2><?php echo $role === 'donor' ? 'My Donations' : 'Received Blood History'; ?> 🩸</h2>
        <p class="subtitle" style="margin-bottom: 30px;">
            <?php echo $role === 'donor' ? 'Track your life-saving contributions.' : 'History of blood requested and received.'; ?>
        </p>

        <?php if(count($history) > 0): ?>
            <div style="overflow-x:auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; background: white;">
                    <thead>
                        <tr style="background-color: #b31217; color: white;">
                            <th style="padding: 12px; border: 1px solid #ddd;"><?php echo $role === 'donor' ? 'Receiver Name' : 'Donor Name'; ?></th>
                            <th style="padding: 12px; border: 1px solid #ddd;">Blood Group</th>
                            <th style="padding: 12px; border: 1px solid #ddd;">Location</th>
                            <th style="padding: 12px; border: 1px solid #ddd;">Date</th>
                            <th style="padding: 12px; border: 1px solid #ddd;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($history as $row): ?>
                        <tr>
                            <td style="padding: 12px; border: 1px solid #ddd; font-weight: bold; color: #1e293b;"><?php echo htmlspecialchars($row['other_party']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; color: #b31217; font-weight: bold; text-align: center;"><?php echo htmlspecialchars($row['blood_group']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; color: #475569;"><?php echo htmlspecialchars($row['location']); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; color: #475569;"><?php echo date("M j, Y, g:i a", strtotime($row['donation_date'])); ?></td>
                            <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                                <?php if($row['status'] === 'pending'): ?>
                                    <span style="background: #fef08a; color: #854d0e; padding: 6px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;">Pending</span>
                                <?php elseif($row['status'] === 'completed'): ?>
                                    <span style="background: #bbf7d0; color: #166534; padding: 6px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;">Completed</span>
                                <?php else: ?>
                                    <span style="background: #e2e8f0; color: #475569; padding: 6px 10px; border-radius: 12px; font-size: 12px; font-weight: bold;"><?php echo ucfirst(htmlspecialchars($row['status'])); ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="background: #f8fafc; padding: 30px; text-align: center; border-radius: 10px; border: 1px dashed #cbd5e1;">
                <p style="color: #64748b; font-size: 16px;">No history records found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
