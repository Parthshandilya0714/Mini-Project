<?php
session_start();
include('db.php');

/** * AeroMart Node Synchronization 
 * Profile Update Protocol - v3.0
 */

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u_id = $_SESSION['user_id'];
    
    // Data Extraction & Sanitization
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $erp_id = mysqli_real_escape_string($conn, trim($_POST['erp_id']));
    $branch = mysqli_real_escape_string($conn, $_POST['branch']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);

    // 1. Database Update Protocol using Prepared Statement (High Security)
    $stmt = $conn->prepare("UPDATE users SET name = ?, erp_id = ?, branch = ?, year = ? WHERE user_id = ?");
    $stmt->bind_param("ssssi", $name, $erp_id, $branch, $year, $u_id);

    if ($stmt->execute()) {
        // 2. Session Synchronization: Taaki change turant sidebar mein dikhe
        $_SESSION['name'] = $name; 
        
        // Success Redirect
        header("Location: profile.php?status=success");
    } else {
        // Failure Redirect
        header("Location: profile.php?status=error");
    }
    
    $stmt->close();
    $conn->close();
} else {
    // Direct access protection
    header("Location: profile.php");
    exit();
}
?>