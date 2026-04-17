<?php
session_start();
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();

        if ($password === $row['password']) {
            $_SESSION['user'] = $username;
            
            // LOG LOGIN HISTORY
            $ip_address = $_SERVER['REMOTE_ADDR'];
            $stmt = $conn->prepare("INSERT INTO login_history (username, ip_address) VALUES (?, ?)");
            $stmt->bind_param("ss", $username, $ip_address);
            $stmt->execute();
            $stmt->close();
            
            // Check if admin
            if ($row['is_admin'] == 1) {
                $_SESSION['is_admin'] = true;
                header("Location: ../admin/dashboard.php");
                exit();
            }
            
            header("Location: ../pages/index.php");
            exit();
        } else {
            header("Location: login.php?msg=" . urlencode("❌ Invalid password!"));
            exit();
        }
    } else {
        header("Location: login.php?msg=" . urlencode("❌ User not found!"));
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/animate.min.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="auth-main">
        <div class="auth-card animate__animated animate__zoomIn">
            <div class="auth-header">
                <div class="auth-icon"></div>
                <h2>Welcome Back</h2>
                <p>Login to continue playing</p>
            </div>

            <?php if (isset($_GET['msg'])): ?>
                <div class="auth-error">
                    <?php echo htmlspecialchars(urldecode($_GET['msg'])); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="auth-form">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Enter your username" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="auth-btn">Login</button>
            </form>

            <p class="auth-link">Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>
</html>