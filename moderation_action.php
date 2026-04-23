<?php
session_start();
include('db.php');

/**
 * AeroMart Security Protocol: Administrative Decision Engine
 * Developed for NIET Campus Node v3.0
 */

// 1. Strict Security Barrier
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit("Protocol Breach: Unauthorized Access Attempt.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Data Sanitization & Input Capture
    $p_id = (int)$_POST['p_id'];
    $new_status = $_POST['status']; // 'Active' or 'Rejected'
    $admin_remarks = trim($_POST['remarks']);

    // 3. Automated Professional Feedback Logic
    // If rejecting without a reason, provide a standard institutional feedback
    if ($new_status === 'Rejected' && empty($admin_remarks)) {
        $admin_remarks = "Advertisement rejected: Submission does not comply with institutional listing standards or valuation guidelines.";
    } elseif ($new_status === 'Active') {
        $admin_remarks = "Security clearance granted. Listing is now live on the marketplace.";
    }

    // 4. Prepared Statement (High-Security SQL execution)
    // Using '?' placeholders to prevent SQL Injection
    $stmt = $conn->prepare("UPDATE products SET status = ?, admin_remarks = ? WHERE p_id = ?");
    $stmt->bind_param("ssi", $new_status, $admin_remarks, $p_id);

    if ($stmt->execute()) {
        // Success: Redirecting back to the Moderation Hub with a success flag
        header("Location: manage_listings.php?clearance=success&node=" . $p_id);
    } else {
        // Log system error
        error_log("Database Error in Moderation Engine: " . $conn->error);
        header("Location: manage_listings.php?clearance=failed");
    }
    
    $stmt->close();
} else {
    // Non-POST access attempt redirection
    header("Location: manage_listings.php");
}
$conn->close();
exit();
?>