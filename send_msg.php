<?php
session_start();
include('db.php');

/** * AeroTalk Signal Transmitter v6.0 - Elite Edition
 * Features: Multimedia Detection (Video/Audio/Docs), Anti-Injection, JSON Node Response
 */

// 1. Security & Node Verification
if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized Node Access']);
    exit();
}

$sender_id = (int)$_SESSION['user_id'];
$receiver_id = (int)$_POST['receiver_id'];
$p_id = (int)$_POST['product_id'];
$msg_text = isset($_POST['message']) ? trim($_POST['message']) : ""; 

$file_path = "";
$file_type = "text";

// 2. High-Grade Media Intelligence
if (!empty($_FILES['attachment']['name'])) {
    $target_dir = "chat_media/";
    
    // Auto-create directory if missing
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_basename = pathinfo($_FILES["attachment"]["name"], PATHINFO_FILENAME);
    $ext = strtolower(pathinfo($_FILES["attachment"]["name"], PATHINFO_EXTENSION));
    
    // Filename Sanitization for Linux/Windows compatibility
    $clean_name = preg_replace("/[^a-zA-Z0-9]/", "_", $file_basename);
    $new_filename = time() . "_" . rand(100, 999) . "_" . $clean_name . "." . $ext;
    $target_file = $target_dir . $new_filename;

    // 5MB Operational Limit
    if ($_FILES["attachment"]["size"] < 5000000) {
        if (move_uploaded_file($_FILES["attachment"]["tmp_name"], $target_file)) {
            $file_path = $target_file;
            
            // Identifying Payload Type
            if(in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                $file_type = 'image';
            } 
            elseif(in_array($ext, ['mp4','webm','mov','avi'])) {
                $file_type = 'video';
            } 
            elseif(in_array($ext, ['mp3','wav','ogg','m4a'])) {
                $file_type = 'audio';
            } 
            else {
                $file_type = 'file'; // For PDFs, ZIPs, Docs
            }
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Payload exceeds 5MB limit']);
        exit();
    }
}

// 3. Execution: Prepared Statements with Integrity Sync
if(!empty($msg_text) || !empty($file_path)) {
    // Ensuring column names match AeroMart DB registry
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, product_id, msg_text, file_path, file_type) VALUES (?, ?, ?, ?, ?, ?)");
    
    // Types: 3 Integers (sender, receiver, product) followed by 3 Strings (text, path, type)
    $stmt->bind_param("iiisss", $sender_id, $receiver_id, $p_id, $msg_text, $file_path, $file_type);
    
    if($stmt->execute()) {
        echo json_encode([
            'status' => 'success', 
            'signal' => 'delivered',
            'timestamp' => date('H:i')
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Transmission Failure: ' . $conn->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'empty', 'message' => 'No signal detected for transmission']);
}
?>