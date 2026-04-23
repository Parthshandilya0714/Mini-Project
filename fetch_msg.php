<?php
session_start();
include('db.php');

/** * AeroTalk Stream Fetcher v6.0 - Elite Edition
 * Features: Multi-media Detection, Signal Deletion, Glassmorphism UI
 */

if (!isset($_SESSION['user_id']) || !isset($_GET['receiver_id'])) {
    exit("<div class='text-center text-muted'>Node Unauthorized</div>");
}

$u_id = (int)$_SESSION['user_id'];
$r_id = (int)$_GET['receiver_id'];

// Secure Data Extraction
$stmt = $conn->prepare("SELECT * FROM messages WHERE 
                       (sender_id = ? AND receiver_id = ?) OR 
                       (sender_id = ? AND receiver_id = ?) 
                       ORDER BY timestamp ASC");

$stmt->bind_param("iiii", $u_id, $r_id, $r_id, $u_id);
$stmt->execute();
$res = $stmt->get_result();

if($res && $res->num_rows > 0) {
    while($row = $res->fetch_assoc()) {
        $is_mine = ($row['sender_id'] == $u_id);
        $class = $is_mine ? 'msg-sent' : 'msg-received';
        $m_id = $row['m_id'];
        
        echo '<div class="msg ' . $class . ' shadow-lg" style="position:relative;">';
        
        // --- Signal Termination Trigger (Delete) ---
        if($is_mine) {
            echo '<i class="bi bi-trash3-fill delete-btn" 
                     onclick="deleteMessage('.$m_id.')" 
                     title="Terminate Signal"></i>';
        }

        // --- Text Signal Node ---
        if(!empty($row['msg_text'])) {
            echo '<div class="msg-content">' . htmlspecialchars($row['msg_text']) . '</div>';
        }

        // --- Multi-media Intelligence Node ---
        if(!empty($row['file_path'])) {
            $file = $row['file_path'];
            $type = $row['file_type']; // 'image', 'video', 'audio', or 'file'
            $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

            echo '<div class="media-container mt-2">';
            
            if($type == 'image' || in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                echo '<img src="'.$file.'" class="img-fluid rounded-4 shadow-sm" style="max-height:280px; cursor:pointer;" onclick="window.open(this.src)">';
            } 
            elseif($type == 'video' || in_array($ext, ['mp4','webm','mov'])) {
                echo '<video controls class="rounded-4 w-100 shadow-sm" style="max-height:250px; background:#000;">
                        <source src="'.$file.'">
                        Terminal does not support video playback.
                      </video>';
            } 
            elseif($type == 'audio' || in_array($ext, ['mp3','wav','ogg','m4a'])) {
                echo '<div class="audio-node p-2 rounded-pill bg-black bg-opacity-20 border border-white border-opacity-10">
                        <audio controls class="w-100" style="height:30px;">
                            <source src="'.$file.'">
                        </audio>
                      </div>';
            } 
            else {
                // Documents / Zip / Others
                echo '<a href="'.$file.'" class="btn btn-sm btn-dark rounded-pill px-3 border border-secondary" target="_blank">
                        <i class="bi bi-file-earmark-arrow-down-fill me-1"></i> Download Asset ('.strtoupper($ext).')
                      </a>';
            }
            echo '</div>';
        }

        // --- Timestamp Registry ---
        echo '<div class="text-end opacity-50 mt-2" style="font-size: 0.65rem; font-weight: 600; letter-spacing: 0.5px;">';
        echo date('h:i A', strtotime($row['timestamp']));
        echo '</div>';
        
        echo '</div>'; // End msg
    }
} else {
    // Empty Terminal State
    echo '<div class="text-center my-auto opacity-20 py-5">
            <i class="bi bi-shield-shaded display-1 d-block mb-3"></i>
            <h5 class="fw-800">PEER LINK SECURE</h5>
            <p class="small fw-bold">No active communication signals detected in this node.</p>
          </div>';
}
$stmt->close();
?>