<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $p_id = (int)$_POST['p_id'];
    $new_price = (int)$_POST['new_price'];
    $u_id = $_SESSION['user_id'];

    // Update Query: Resetting status to 'Pending' after student correction
    $sql = "UPDATE products SET price = $new_price, status = 'Pending', admin_remarks = NULL 
            WHERE p_id = $p_id AND student_id = $u_id";

    if ($conn->query($sql)) {
        header("Location: my_listings.php?msg=Resubmitted");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>