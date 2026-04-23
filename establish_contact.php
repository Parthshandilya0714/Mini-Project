<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id']) || !isset($_GET['seller_id'])) {
    header("Location: marketplace.php");
    exit();
}

$buyer_id = (int)$_SESSION['user_id'];
$seller_id = (int)$_GET['seller_id'];
$p_id = (int)$_GET['product_id'];

// 1. Safety Check: Prevent self-contact
if ($buyer_id === $seller_id) {
    header("Location: marketplace.php");
    exit();
}

// 2. Check if conversation already exists
// FIXED: Changed 'p_id' to 'product_id' to match your database
$check = $conn->query("SELECT * FROM messages WHERE sender_id = $buyer_id AND receiver_id = $seller_id AND product_id = $p_id");

if ($check->num_rows == 0) {
    // 3. Automated Initial Message
    $intro = "Hi, I am interested in your listing. Is it available?";
    
    // FIXED: Changed 'p_id' to 'product_id' in the INSERT query as well
    $conn->query("INSERT INTO messages (sender_id, receiver_id, product_id, msg_text) 
                  VALUES ($buyer_id, $seller_id, $p_id, '$intro')");
}

// 4. Redirect to AeroTalk (Chat Interface)
header("Location: chat.php?receiver_id=$seller_id&p_id=$p_id");
exit();
?>