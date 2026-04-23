<?php
require_once 'config.php';
include 'header.php';

// Only logged in users can access search
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "You must be logged in to search for donors.";
    header("Location: login.php");
    exit();
}

$search_results = [];
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['search'])) {
    $blood_group = $_GET['blood_group'];
    $location = trim($_GET['location']);
    
    $query = "SELECT id, name, blood_group, location, phone FROM users WHERE role = 'donor' AND is_available = 1";
    $params = [];
    $types = "";

    if (!empty($blood_group)) {
        $query .= " AND blood_group = ?";
        $params[] = $blood_group;
        $types .= "s";
    }

    if (!empty($location)) {
        $query .= " AND location LIKE ?";
        $params[] = "%" . $location . "%";
        $types .= "s";
    }

    $stmt = $conn->prepare($query);
    if ($types !== "") {
        // Dynamic binding
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $search_results[] = $row;
    }
    $stmt->close();
} else {
    // Default: Show all donors
    $stmt = $conn->prepare("SELECT id, name, blood_group, location, phone FROM users WHERE role = 'donor' AND is_available = 1 ORDER BY id DESC LIMIT 50");
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $search_results[] = $row;
    }
    $stmt->close();
}
?>

<!-- CENTER SECTION -->
<div class="hero-small" style="min-height: calc(100vh - 80px); flex-direction: column; justify-content: flex-start; padding-top: 40px; padding-bottom: 40px;">

    <div class="form-container" style="margin-bottom: 40px; width: 500px;">
        <h2>Find Donor 🔍</h2>
        <p class="subtitle">Search by blood type or location</p>

        <form action="search.php" method="GET">
            <input type="hidden" name="search" value="1">
            <select name="blood_group">
                <option value="">Any Blood Group</option>
                <option>A+</option><option>A-</option>
                <option>B+</option><option>B-</option>
                <option>O+</option><option>O-</option>
                <option>AB+</option><option>AB-</option>
            </select>

            <input type="text" name="location" placeholder="Enter Location (Optional)">

            <button type="submit">Filter Donors</button>
        </form>
    </div>

    <h2 style='color:#0f172a; text-align:center;'>Available Donors</h2>
    
    <?php if (count($search_results) > 0): ?>
        <div class='cards'>
            <?php foreach ($search_results as $row): ?>
                <div class='card' style="height: auto; padding-bottom: 25px;">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p style="margin: 10px 0; color: #475569;">🩸 Blood: <strong style="color: #ef4444;"><?php echo htmlspecialchars($row['blood_group']); ?></strong></p>
                    <p style="margin: 10px 0; color: #475569;">📍 <?php echo htmlspecialchars($row['location']); ?></p>
                    
                    <?php if ($_SESSION['user_id'] != $row['id']): ?>
                    <div style="margin-top: 15px;">
                        <a href="messages.php?user_id=<?php echo $row['id']; ?>" style="display: block; background: linear-gradient(135deg, #ef4444, #dc2626); color:white; text-decoration: none; padding:10px 15px; border-radius:8px; text-align: center; font-weight: 600; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);">Message Donor</a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="color: #64748b; text-align: center; font-size: 18px; margin-top: 20px;">No donors found for your search criteria.</p>
    <?php endif; ?>

</div>

</body>
</html>