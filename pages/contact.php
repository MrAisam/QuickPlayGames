<?php
session_start();

include '../config/db.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    if (!isset($_SESSION['user'])) {
        $error = "You must be logged in to submit feedback!";
    } else {
        $username = $_SESSION['user'];
        $subject  = trim($_POST['subject']);
        $message  = trim($_POST['message']);

        if (!empty($subject) && !empty($message)) {
            $stmt = $conn->prepare("INSERT INTO feedback (username, subject, message) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $subject, $message);
            $stmt->execute();
            $stmt->close();
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - QuickPlay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>

    <main class="contact-main">
        <div class="contact-wrapper">
            <h1>Contact & Feedback</h1>

            <?php if (isset($success)): ?>
                <div class="message-success">
                    Feedback submitted successfully. We'll respond within 24-48 hours.
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="message-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <?php if (!isset($_SESSION['user'])): ?>
                    <div class="login-prompt">
                        <p>Please log in to submit feedback</p>
                        <div class="prompt-actions">
                            <a href="../auth/login.php">Login</a>
                            <a href="../auth/register.php">Register</a>
                        </div>
                    </div>
                <?php else: ?>
                    <form method="POST" action="">
                        <div class="field-group">
                            <label>Submitted by</label>
                            <input type="text" value="<?php echo htmlspecialchars($_SESSION['user']); ?>" disabled>
                        </div>

                        <div class="field-group">
                            <label>Subject</label>
                            <input type="text" name="subject" required>
                        </div>

                        <div class="field-group">
                            <label>Message</label>
                            <textarea name="message" rows="6" required></textarea>
                        </div>

                        <button type="submit" name="submit">Submit Feedback</button>
                    </form>
                <?php endif; ?>
            </div>

            <div class="contact-info-bar">
                <div class="info-item">
                    <strong>Email</strong>
                    <span>support@quickplay.com</span>
                </div>
                <div class="info-item">
                    <strong>Location</strong>
                    <span>Navsari, Gujarat</span>
                </div>
                <div class="info-item">
                    <strong>Response Time</strong>
                    <span>24-48 hours</span>
                </div>
                <div class="info-item">
                    <strong>Version</strong>
                    <span>1.0</span>
                </div>
            </div>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>
</body>
</html>