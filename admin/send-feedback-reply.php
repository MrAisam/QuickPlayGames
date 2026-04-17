<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";
include "../utilities/email-sender.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $feedbackId = $_POST['feedback_id'];
    $username = $_POST['user_email'];
    $subject = $_POST['subject'];
    $reply = $_POST['reply'];
    
    // Get user email
    $result = $conn->query("SELECT email FROM users WHERE username='$username'");
    $user = $result->fetch_assoc();
    
    if ($user) {
        // Save reply to database
        $stmt = $conn->prepare("UPDATE feedback SET admin_reply = ?, status = 'resolved' WHERE id = ?");
        $stmt->bind_param("si", $reply, $feedbackId);
        $stmt->execute();
        $stmt->close();
        
        // Send email notification
        sendFeedbackReplyEmail($user['email'], $username, $subject, $reply);
    }
}

header("Location: feedback.php");
exit();
?>