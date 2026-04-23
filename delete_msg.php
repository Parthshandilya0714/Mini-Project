<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id']) || !isset($_POST['message_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized Access']);
    exit();
}

$m_id = (int)$_POST['message_id'];
$u_id = (int)$_SESSION['user_id'];

// Security Node: Only sender can delete their own message
$stmt = $conn->prepare("DELETE FROM messages WHERE m_id = ? AND sender_id = ?");
$stmt->bind_param("ii", $m_id, $u_id);

if($stmt->execute()) {
    if($stmt->affected_rows > 0) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Node Ownership Mismatch']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => $conn->error]);
}
$stmt->close();
?>