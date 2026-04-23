<?php
if (session_status() === PHP_SESSION_NONE) session_start();
// Redirect logged-in users to their dashboard
if (isset($_SESSION['user_id'])) {
    $r = $_SESSION['role'];
    header("Location: $r/dashboard.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloodLink — Connecting Donors & Receivers</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .hero {
            min-height: calc(100vh - 64px);
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem;
        }
        .hero-content { max-width: 700px; }
        .hero-drop { font-size: 5rem; display: block; margin-bottom: 1rem; animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{transform:scale(1)} 50%{transform:scale(1.08)} }
        .hero h1 { font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 800; line-height: 1.15; margin-bottom: 1rem; }
        .hero h1 span { color: var(--red-light); }
        .hero p { font-size: 1.1rem; color: var(--muted); margin-bottom: 2rem; line-height: 1.7; }
        .hero-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
        .features { padding: 4rem 1.5rem; max-width: 1100px; margin: 0 auto; }
        .features h2 { text-align: center; font-size: 1.8rem; margin-bottom: 2.5rem; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; }
        .feature-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius);
            padding: 1.8rem;
            text-align: center;
        }
        .feature-card .icon { font-size: 2.5rem; margin-bottom: .8rem; }
        .feature-card h3 { font-size: 1rem; margin-bottom: .5rem; }
        .feature-card p { font-size: .85rem; color: var(--muted); line-height: 1.6; }
        .blood-types { display: flex; gap: .6rem; justify-content: center; flex-wrap: wrap; margin: 2rem 0; }
    </style>
</head>
<body>
<nav class="navbar">
    <a class="brand" href="index.php">🩸 <span>BloodLink</span></a>
    <div class="nav-links">
        <a href="auth/login.php">Login</a>
        <a href="auth/register.php" class="btn btn-primary btn-sm">Register</a>
    </div>
</nav>

<div class="hero">
    <div class="hero-content">
        <span class="hero-drop">🩸</span>
        <h1>Every Drop <span>Saves a Life</span></h1>
        <p>BloodLink connects blood donors with patients and hospitals in real time. Find donors by blood group and location, send requests, and track donations — all in one place.</p>
        <div class="blood-types">
            <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                <div class="blood-chip"><?= $bg ?></div>
            <?php endforeach; ?>
        </div>
        <div class="hero-btns">
            <a href="auth/register.php" class="btn btn-primary" style="font-size:1rem;padding:.9rem 2rem;">Get Started</a>
            <a href="auth/login.php" class="btn btn-ghost" style="font-size:1rem;padding:.9rem 2rem;">Sign In</a>
        </div>
    </div>
</div>

<div class="features">
    <h2>How <span style="color:var(--red-light)">BloodLink</span> Works</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="icon">🔍</div>
            <h3>Find Donors</h3>
            <p>Search available donors by blood group and location instantly.</p>
        </div>
        <div class="feature-card">
            <div class="icon">📋</div>
            <h3>Post Requests</h3>
            <p>Receivers can post public blood requests that donors can accept.</p>
        </div>
        <div class="feature-card">
            <div class="icon">💬</div>
            <h3>Direct Messaging</h3>
            <p>Contact donors directly with your details and urgency.</p>
        </div>
        <div class="feature-card">
            <div class="icon">📊</div>
            <h3>Track Donations</h3>
            <p>Full history and status tracking for donors and receivers.</p>
        </div>
        <div class="feature-card">
            <div class="icon">⚙️</div>
            <h3>Admin Control</h3>
            <p>Admins can manage users, assign donors, and update statuses.</p>
        </div>
        <div class="feature-card">
            <div class="icon">🔒</div>
            <h3>Secure & Safe</h3>
            <p>Session-based auth, prepared statements, and role-based access.</p>
        </div>
    </div>
</div>

<footer style="text-align:center;padding:2rem;color:var(--muted);font-size:.82rem;border-top:1px solid rgba(255,255,255,0.07);">
    &copy; <?= date('Y') ?> BloodLink &mdash; Saving Lives Together 🩸
</footer>
</body>
</html>
