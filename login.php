<?php
require_once 'config.php';
include 'header.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepared statement to fetch user by email
    $stmt = $conn->prepare("SELECT id, name, role, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password hash
        // Adding fallback logic for existing clear-text passwords (to not break old logins)
        if (password_verify($password, $user['password']) || $user['password'] === $password) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                $_SESSION['success'] = "Welcome back, " . htmlspecialchars($user['name']) . "!";
                header("Location: index.php");
            }
            exit();

        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "No account found with that email address.";
    }

    $stmt->close();
}
?>

<!-- HERO BACKGROUND -->
<div class="hero-small" style="min-height: calc(100vh - 80px);">

    <div class="form-container">
        <h2>Welcome Back 👋</h2>
        <p class="subtitle">Login to continue and save lives</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="color: #b31217; background-color: #f8dbdb; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: left; border: 1px solid #eba4a4;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <input type="email" name="email" placeholder="Enter Email" required>
            <input type="password" name="password" placeholder="Enter Password" required>

            <button type="submit">Login</button>
        </form>

        <p class="bottom-text">
            Don’t have an account? 
            <a href="register.php">Register</a>
        </p>
    </div>

</div>

</body>
</html>