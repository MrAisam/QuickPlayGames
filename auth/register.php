<?php
session_start();
include '../config/db.php';

$error = '';
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

// Validation
if (!preg_match("/^[A-Za-z ]+$/", $username)) {
    $error = "Username can only contain letters and spaces!";
}
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address!";
}
elseif (!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $email)) {
    $error = "Email must have a valid format (e.g., user@example.com)!";
}
elseif ($dob > date("Y-m-d")) {
    $error = "Date of Birth cannot be in the future!";
}
elseif (date_diff(date_create($dob), date_create())->y < 5) {
    $error = "You must be at least 5 years old to register!";
}
elseif (strlen($password) < 8) {
    $error = "Password must be at least 8 characters long!";
}
elseif ($password !== $confirm_password) {
    $error = "Passwords do not match!";
}
else {
    // Check if username or email exists
    $check = $conn->query("SELECT * FROM users WHERE username='$username' OR email='$email'");
    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        if ($row['username'] === $username) {
            $error = "Username already exists! Please choose another.";
        } else {
            $error = "Email already registered! Please use another email or login.";
        }
    } else {
        // Insert user
        $sql = "INSERT INTO users (username, email, dob, gender, password) 
                VALUES ('$username', '$email', '$dob', '$gender', '$password')";
        
        if ($conn->query($sql) === TRUE) {
            // Send welcome email
            include '../utilities/email-sender.php';
        sendWelcomeEmail($email, $username);
    
            $success = true;
    } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="auth-main">
        <div class="auth-card animate__animated animate__zoomIn">
            <?php if ($success): ?>
                <div class="auth-header">
                    <div class="auth-icon">✅</div>
                    <h2>Registration Successful!</h2>
                    <p>Welcome to QuickPlay</p>
                </div>
                <div class="success-box">
                    <p>Your account has been created successfully.</p>
                    <p>You can now login and start playing games!</p>
                    <a href="login.php" class="auth-btn" style="text-decoration: none; display: block; margin-top: 20px;">Login Now</a>
                </div>
            <?php else: ?>
                <div class="auth-header">
                    <div class="auth-icon"></div>
                    <h2>Create Account</h2>
                    <p>Join QuickPlay today</p>
                </div>

                <?php if ($error): ?>
                    <div class="auth-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="" class="auth-form">
                    <div class="input-row">
                        <div class="input-group">
                            <label>Username</label>
                            <input type="text" name="username" placeholder="Choose a username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
                        </div>
                        <div class="input-group">
                            <label>Email</label>
                            <input type="email" name="email" placeholder="Enter your email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label>Password</label>
                            <input type="password" name="password" placeholder="Min 8 characters" minlength="8" required>
                        </div>
                        <div class="input-group">
                            <label>Confirm Password</label>
                            <input type="password" name="confirm_password" placeholder="Repeat password" minlength="8" required>
                        </div>
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label>Gender</label>
                            <select name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>Date of Birth</label>
                            <input type="date" name="dob" value="<?php echo isset($_POST['dob']) ? $_POST['dob'] : ''; ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="auth-btn">Create Account</button>
                </form>

                <p class="auth-link">Already have an account? <a href="login.php">Login here</a></p>
            <?php endif; ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>
</html>