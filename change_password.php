<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    $new_pass = $_POST['new_pass'];

    if (empty(trim($new_pass))) {
        header("Location: profile.php?status=empty_error");
        exit();
    }

    $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $stmt->bind_param("si", $hashed_pass, $u_id);

    if ($stmt->execute()) {
       
        header("Location: profile.php?status=success");
    } else {
      
        header("Location: profile.php?status=error");
    }

    $stmt->close();
    $conn->close();
} else {
    
    header("Location: login.php");
    exit();
}
?>