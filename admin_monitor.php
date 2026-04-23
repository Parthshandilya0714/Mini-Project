<?php
session_start();
include('db.php');
if ($_SESSION['role'] !== 'admin') { exit("Access Denied"); }

// Fetch all distinct user pairs who have chatted
$pairs = $conn->query("SELECT DISTINCT LEAST(sender_id, receiver_id) as u1, GREATEST(sender_id, receiver_id) as u2 FROM messages");

echo "<h2>Institutional Communication Monitoring</h2>";
while($p = $pairs->fetch_assoc()) {
    $u1_name = $conn->query("SELECT name FROM users WHERE user_id = ".$p['u1'])->fetch_assoc()['name'];
    $u2_name = $conn->query("SELECT name FROM users WHERE user_id = ".$p['u2'])->fetch_assoc()['name'];
    echo "<div style='background:#f1f1f1; padding:10px; margin:5px;'>
            <strong>$u1_name</strong> chatted with <strong>$u2_name</strong> 
            <a href='chat.php?receiver_id=".$p['u1']."&admin_view=true'>Audit Logs</a>
          </div>";
}
?>