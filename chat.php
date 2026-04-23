<?php
session_start();
include('db.php');

/** * AeroTalk Terminal v9.0 - Platinum Stability Edition
 * Features: Zero-Flicker Logic, Signal Termination, Asset Protection
 */

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$receiver_id = isset($_GET['receiver_id']) ? (int)$_GET['receiver_id'] : 0;
$p_id = isset($_GET['p_id']) ? (int)$_GET['p_id'] : 0;

$receiver_name = "Initialize Connection";
if($receiver_id > 0) {
    $res = $conn->query("SELECT name FROM users WHERE user_id = $receiver_id");
    if($res && $res->num_rows > 0) $receiver_name = $res->fetch_assoc()['name'];
}

$sidebar_query = "SELECT DISTINCT CASE WHEN sender_id = $u_id THEN receiver_id ELSE sender_id END as contact_id FROM messages WHERE sender_id = $u_id OR receiver_id = $u_id";
$sidebar_contacts = $conn->query($sidebar_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AeroTalk | Peer Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --accent: #fbbf24; 
            --bg: #f8fafc;
            --glass: rgba(255, 255, 255, 0.8);
            --border: rgba(0, 0, 0, 0.05);
        }
        
        body { 
            background: radial-gradient(circle at top left, #f1f5f9, #e2e8f0);
            color: #1e293b; font-family: 'Plus Jakarta Sans', sans-serif; 
            height: 100vh; overflow: hidden; margin: 0;
        }

        .main-content { margin-left: 280px; height: 100vh; padding: 20px; display: flex; flex-direction: column; }

        /* Glass Container Upgrade */
        .chat-container { 
            display: flex; background: var(--glass); 
            backdrop-filter: blur(30px); border: 1px solid var(--border); 
            border-radius: 40px; flex-grow: 1; overflow: hidden; 
            box-shadow: 0 30px 60px rgba(0,0,0,0.05);
        }

        .chat-sidebar { width: 320px; border-right: 1px solid var(--border); background: rgba(255,255,255,0.4); }
        .contact-item { 
            padding: 16px; border-radius: 20px; margin: 8px 12px; 
            cursor: pointer; transition: 0.3s; display: flex; align-items: center;
            text-decoration: none; color: #475569;
        }
        .contact-active { background: #fff; border-color: var(--accent); box-shadow: 0 10px 20px rgba(0,0,0,0.03); color: #000; }

        .chat-window { flex-grow: 1; display: flex; flex-direction: column; }
        #chat-body { 
            flex-grow: 1; overflow-y: auto; padding: 30px; 
            display: flex; flex-direction: column; gap: 15px;
        }

        /* Bubbles & Media Protection */
        .msg { 
            max-width: 65%; padding: 14px 20px; border-radius: 24px; 
            font-size: 0.94rem; line-height: 1.5; position: relative;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .msg-sent { align-self: flex-end; background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #000; font-weight: 600; border-bottom-right-radius: 4px; }
        .msg-received { align-self: flex-start; background: #fff; border: 1px solid var(--border); border-bottom-left-radius: 4px; }

        /* Delete Control */
        .delete-btn { 
            position: absolute; left: -35px; top: 50%; transform: translateY(-50%);
            color: #f87171; cursor: pointer; opacity: 0; transition: 0.2s; font-size: 1rem;
        }
        .msg:hover .delete-btn { opacity: 1; }

        /* Fixed Input Bar */
        .input-bar { 
            padding: 20px 40px; background: #fff; 
            border-top: 1px solid var(--border); display: flex; gap: 12px; align-items: center;
        }
        .chat-field { border-radius: 50px; background: #f1f5f9; border: 1px solid transparent; padding: 12px 25px; }
        .chat-field:focus { background: #fff; border-color: var(--accent); box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.1); }

        .action-icon { width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #f1f5f9; color: #64748b; border: none; transition: 0.2s; }
        .btn-send { background: var(--accent); color: #000; }
        .btn-send:hover { transform: scale(1.05) rotate(-5deg); }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 px-2">
            <div>
                <h2 class="fw-800 m-0" style="color:#0f172a;">AeroTalk Hub<span class="text-warning">.</span></h2>
                <span class="small fw-bold text-muted opacity-50">NIET PEER NETWORK</span>
            </div>
            <div class="d-flex gap-2">
                <?php if($receiver_id > 0): ?>
                    <button onclick="clearChat()" class="btn btn-white shadow-sm border rounded-pill px-3 fw-bold text-danger btn-sm">
                        <i class="bi bi-trash3 me-1"></i> CLEAR HISTORY
                    </button>
                <?php endif; ?>
                <div class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-3 py-2 rounded-pill fw-800">SECURE</div>
            </div>
        </div>

        <div class="chat-container">
            <div class="chat-sidebar p-3">
                <div class="px-3 mb-4 mt-2"><span class="text-muted small fw-800 uppercase" style="letter-spacing: 1px;">Channels</span></div>
                <div class="list-group">
                    <?php if($sidebar_contacts->num_rows > 0): ?>
                        <?php while($con = $sidebar_contacts->fetch_assoc()): 
                            $cid = $con['contact_id'];
                            $c_info = $conn->query("SELECT name FROM users WHERE user_id = $cid")->fetch_assoc();
                        ?>
                        <a href="chat.php?receiver_id=<?php echo $cid; ?>&p_id=<?php echo $p_id; ?>" class="contact-item <?php echo ($receiver_id == $cid) ? 'contact-active' : ''; ?>">
                            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-800 me-3 shadow-sm" style="width: 38px; height: 38px; font-size: 0.8rem;">
                                <?php echo substr($c_info['name'] ?? 'U', 0, 1); ?>
                            </div>
                            <div class="small fw-bold"><?php echo $c_info['name'] ?? 'Peer'; ?></div>
                        </a>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="chat-window">
                <div class="p-4 border-bottom bg-white bg-opacity-50 fw-800"><?php echo $receiver_name; ?></div>
                <div id="chat-body"></div>
                
                <form id="chat-form" class="input-bar" enctype="multipart/form-data">
                    <input type="hidden" name="receiver_id" value="<?php echo $receiver_id; ?>">
                    <input type="hidden" name="product_id" value="<?php echo $p_id; ?>">
                    
                    <label class="action-icon cursor-pointer"><i class="bi bi-paperclip"></i><input type="file" name="attachment" id="attachment" hidden></label>
                    <input type="text" name="message" id="message" class="form-control chat-field" placeholder="Type a message..." autocomplete="off">
                    <button type="submit" class="action-icon btn-send shadow-sm"><i class="bi bi-send-fill"></i></button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function scrollToBottom() {
            var chatBody = document.getElementById("chat-body");
            chatBody.scrollTop = chatBody.scrollHeight;
        }

        // --- STABILITY PATCH: NO FLUCTUATION ---
        function loadMessages() {
            let r_id = <?php echo $receiver_id; ?>;
            if(r_id == 0) return;
            $.get('fetch_msg.php?receiver_id=' + r_id, function(data) {
                let chatBody = $('#chat-body');
                // Trim comparison prevents flicker from minor whitespace changes
                if (chatBody.html().trim() !== data.trim()) {
                    let wasAtBottom = chatBody[0].scrollHeight - chatBody.scrollTop() <= chatBody[0].clientHeight + 100;
                    chatBody.html(data);
                    if (wasAtBottom) scrollToBottom();
                }
            });
        }

        // --- DELETE MESSAGE ---
        function deleteMessage(mid) {
            if(confirm("Permanently delete this signal?")) {
                $.post('delete_msg.php', { m_id: mid }, function() { loadMessages(); });
            }
        }

        // --- CLEAR CHAT ---
        function clearChat() {
            if(confirm("Wipe entire communication history?")) {
                $.post('clear_chat.php', { receiver_id: <?php echo $receiver_id; ?> }, function() { window.location.reload(); });
            }
        }

        $('#chat-form').on('submit', function(e) {
            e.preventDefault();
            let msg = $('#message').val().trim();
            let file = $('#attachment').val();
            if(msg == "" && file == "") return;

            $.ajax({
                url: 'send_msg.php',
                type: 'POST',
                data: new FormData(this),
                contentType: false,
                processData: false,
                success: function() { $('#message').val(''); $('#attachment').val(''); loadMessages(); }
            });
        });

        setInterval(loadMessages, 2000); 
        loadMessages();
    </script>
</body>
</html>