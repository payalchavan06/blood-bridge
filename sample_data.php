<?php
/**
 * Sample Data Seeder
 * Run this ONCE to populate the database with test data.
 * Access via browser: http://localhost/blood-donor/sample_data.php
 * DELETE this file after seeding in production!
 */
require_once 'config.php';

$inserted = [];

// Sample donors
$donors = [
    ['Alice Johnson',  'alice@test.com',   'A+', 'New York',    1],
    ['Bob Smith',      'bob@test.com',     'B+', 'Los Angeles', 1],
    ['Carol White',    'carol@test.com',   'O+', 'Chicago',     1],
    ['David Brown',    'david@test.com',   'AB+','Houston',     0],
    ['Eva Martinez',   'eva@test.com',     'A-', 'Phoenix',     1],
    ['Frank Lee',      'frank@test.com',   'O-', 'New York',    1],
];

foreach ($donors as $d) {
    $hash = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT IGNORE INTO users (name,email,password,role,blood_group,location,is_available) VALUES (?,?,'$hash','donor',?,?,?)");
    $stmt->bind_param('ssssi', $d[0], $d[1], $d[2], $d[3], $d[4]);
    $stmt->execute();
    $inserted[] = "Donor: {$d[0]}";
}

// Sample receivers
$receivers = [
    ['Grace Kim',    'grace@test.com',   'A+', 'New York'],
    ['Henry Wilson', 'henry@test.com',   'B+', 'Chicago'],
    ['Iris Chen',    'iris@test.com',    'O+', 'Houston'],
];

foreach ($receivers as $r) {
    $hash = password_hash('password123', PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT IGNORE INTO users (name,email,password,role,blood_group,location) VALUES (?,?,'$hash','receiver',?,?)");
    $stmt->bind_param('ssss', $r[0], $r[1], $r[2], $r[3]);
    $stmt->execute();
    $inserted[] = "Receiver: {$r[0]}";
}

// Get IDs
$graceId  = $conn->query("SELECT id FROM users WHERE email='grace@test.com'")->fetch_assoc()['id'] ?? null;
$henryId  = $conn->query("SELECT id FROM users WHERE email='henry@test.com'")->fetch_assoc()['id'] ?? null;
$irisId   = $conn->query("SELECT id FROM users WHERE email='iris@test.com'")->fetch_assoc()['id'] ?? null;
$aliceId  = $conn->query("SELECT id FROM users WHERE email='alice@test.com'")->fetch_assoc()['id'] ?? null;
$bobId    = $conn->query("SELECT id FROM users WHERE email='bob@test.com'")->fetch_assoc()['id'] ?? null;
$carolId  = $conn->query("SELECT id FROM users WHERE email='carol@test.com'")->fetch_assoc()['id'] ?? null;

// Sample requests
if ($graceId) {
    $conn->query("INSERT INTO requests (receiver_id, blood_group, location, description, status) VALUES ($graceId,'A+','New York City Hospital','Urgent surgery needed','open')");
    $inserted[] = "Request by Grace";
}
if ($henryId) {
    $conn->query("INSERT INTO requests (receiver_id, blood_group, location, description, status) VALUES ($henryId,'B+','Chicago Medical Center','Post-accident transfusion','open')");
    $inserted[] = "Request by Henry";
}
if ($irisId) {
    $conn->query("INSERT INTO requests (receiver_id, blood_group, location, description, status) VALUES ($irisId,'O+','Houston General Hospital','Scheduled surgery','accepted')");
    $inserted[] = "Request by Iris";
}

// Sample donations
if ($aliceId && $graceId) {
    $conn->query("INSERT INTO donations (donor_id, receiver_id, blood_group, status) VALUES ($aliceId,$graceId,'A+','pending')");
    $inserted[] = "Donation: Alice → Grace";
}
if ($carolId && $irisId) {
    $conn->query("INSERT INTO donations (donor_id, receiver_id, blood_group, status) VALUES ($carolId,$irisId,'O+','completed')");
    $inserted[] = "Donation: Carol → Iris";
}

// Sample notifications
if ($graceId && $aliceId) {
    $conn->query("INSERT INTO notifications (sender_id, receiver_id, message) VALUES ($aliceId,$graceId,'Hi Grace, I can donate A+ blood. Please contact me at alice@test.com')");
    $inserted[] = "Notification: Alice → Grace";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sample Data Seeder | BloodLink</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container" style="max-width:600px;padding-top:3rem;">
    <div class="card">
        <h2 style="color:var(--red-light);margin-bottom:1.2rem;">🌱 Sample Data Seeded</h2>
        <div class="alert alert-success">Database populated successfully!</div>
        <ul style="list-style:none;display:flex;flex-direction:column;gap:.5rem;margin-bottom:1.5rem;">
            <?php foreach ($inserted as $item): ?>
                <li style="color:var(--muted);font-size:.9rem;">✅ <?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
        </ul>
        <div style="background:rgba(255,255,255,0.05);border-radius:10px;padding:1rem;font-size:.85rem;margin-bottom:1.2rem;">
            <strong>Test Credentials:</strong><br><br>
            <strong>Admin:</strong> admin@blooddonor.com / admin123<br>
            <strong>Donors:</strong> alice@test.com, bob@test.com, carol@test.com / password123<br>
            <strong>Receivers:</strong> grace@test.com, henry@test.com, iris@test.com / password123
        </div>
        <div class="alert alert-error">⚠️ Delete this file (sample_data.php) before deploying to production!</div>
        <a href="auth/login.php" class="btn btn-primary btn-block" style="margin-top:1rem;">Go to Login</a>
    </div>
</div>
</body>
</html>
