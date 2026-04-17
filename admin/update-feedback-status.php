<?php
session_start();
if (!isset($_SESSION['is_admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

include "../config/db.php";

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = (int)$_GET['id'];
    $status = $_GET['status'];
    
    if (in_array($status, ['pending', 'reviewed', 'resolved'])) {
        $conn->query("UPDATE feedback SET status='$status' WHERE id=$id");
    }
}

header("Location: feedback.php");
exit();
?>