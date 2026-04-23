<?php
require_once 'config.php';
include 'header.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    $role = $_POST['role'];
    $blood_group = $_POST['blood_group'];
    $location = trim($_POST['location']);

    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6 || !preg_match("/[0-9]/", $password)) {
        $error = "Password must be at least 6 characters and contain a number.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check duplicate email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = "Email is already registered. Please login.";
        }
        $stmt->close();
    }

    if (empty($error)) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // Insert user
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, role, blood_group, location) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $name, $email, $hashed_password, $phone, $role, $blood_group, $location);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Registration Successful! You can now login.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!-- HERO BACKGROUND -->
<div class="hero-small">

    <div class="form-container" style="width: 450px;">
        <h2>Create Account 🩸</h2>
        <p class="subtitle">Join us and help save lives</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger" style="color: #b31217; background-color: #f8dbdb; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: left; border: 1px solid #eba4a4;">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <input type="text" name="name" placeholder="Enter Full Name" required>
            <input type="email" name="email" placeholder="Enter Email Address" required>
            <input type="text" name="phone" placeholder="Enter Phone Number" required>
            <input type="text" name="location" placeholder="Enter City/Location" required>
            
            <select name="blood_group" required>
                <option value="">Select Blood Group</option>
                <option>A+</option>
                <option>A-</option>
                <option>B+</option>
                <option>B-</option>
                <option>O+</option>
                <option>O-</option>
                <option>AB+</option>
                <option>AB-</option>
            </select>

            <select name="role" required>
                <option value="">Select Account Role</option>
                <option value="donor">Donor (I want to donate blood)</option>
                <option value="receiver">Receiver (I need blood)</option>
            </select>

            <input type="password" name="password" placeholder="Enter Password" required>
            <small style="display:block; text-align:left; color:gray; font-size: 12px; margin-bottom:10px;">* Min 6 characters, must include at least one number</small>
            
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <button type="submit" style="margin-top: 10px;">Register</button>
        </form>

        <p class="bottom-text">
            Already have an account? 
            <a href="login.php">Login</a>
        </p>
    </div>

</div>

</body>
</html>