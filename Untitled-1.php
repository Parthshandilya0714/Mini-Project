<?php
session_start();
include('db.php');
if(isset($_POST['m_id'])) {
    $m_id = (int)$_POST['m_id'];
    $u_id = (int)$_SESSION['user_id'];
    // Only the sender can delete their own message
    $conn->query("DELETE FROM messages WHERE m_id = $m_id AND sender_id = $u_id");
}
?>