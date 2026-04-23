<?php
session_start();
include('db.php');
if(isset($_POST['receiver_id'])) {
    $u_id = (int)$_SESSION['user_id'];
    $r_id = (int)$_POST['receiver_id'];
    // Delete all records between these two users
    $conn->query("DELETE FROM messages WHERE (sender_id = $u_id AND receiver_id = $r_id) OR (sender_id = $r_id AND receiver_id = $u_id)");
}
?>