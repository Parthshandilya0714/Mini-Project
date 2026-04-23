<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') { exit("Unauthorized Access"); }

$u_id = (int)$_GET['id'];
$action = $_GET['do'];

if ($action == 'delete') {
    // 1. Delete user's products first
    $conn->query("DELETE FROM products WHERE student_id = $u_id");
    // 2. Delete the user node
    $conn->query("DELETE FROM users WHERE user_id = $u_id");
    
    header("Location: manage_users.php?msg=NodeRemoved");
}

if ($action == 'reset_pass') {
    // Default password 'niet123' set kar rahe hain security ke liye
    $new_pass = password_hash("niet123", PASSWORD_BCRYPT);
    $conn->query("UPDATE users SET password = '$new_pass' WHERE user_id = $u_id");
    
    header("Location: manage_users.php?msg=PassReset");
}
?>