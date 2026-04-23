<?php
session_start();
include('db.php');

/** * AeroMart Student Terminal - v4.6 (Stability Patch)
 * Fixed: MySQL "Server gone away" & Variable Conflicts
 */

// 1. Connection Persistence Check (Fixes Line 32 Error)
if ($conn->connect_error || !$conn->ping()) {
    // Re-establishing connection if it dropped
    $conn = new mysqli("localhost", "root", "", "aeromart_db"); 
    $conn->set_charset("utf8mb4");
}

// 2. Hardened Security Protocol
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$u_id = (int)$_SESSION['user_id']; // Force integer to prevent SQL injection

// 3. Multi-Node Intelligence Gathering
$node_query = $conn->query("SELECT * FROM users WHERE user_id = $u_id");
$myNode = $node_query->fetch_assoc();

if (!$myNode) { 
    session_destroy();
    header("Location: login.php?error=node_sync_failed");
    exit();
}

// 4. Market Activity Intelligence (Added Null Coalescing to prevent TypeErrors)
$my_ads_res = $conn->query("SELECT COUNT(*) as count FROM products WHERE student_id = $u_id");
$my_ads_count = ($my_ads_res) ? $my_ads_res->fetch_assoc()['count'] : 0;

$active_ads_res = $conn->query("SELECT COUNT(*) as count FROM products WHERE student_id = $u_id AND status = 'Active'");
$active_ads = ($active_ads_res) ? $active_ads_res->fetch_assoc()['count'] : 0;

// Financial Intelligence
$total_earned_res = $conn->query("SELECT SUM(price) as total FROM products WHERE student_id = $u_id AND status = 'Sold'");
$total_earned = ($total_earned_res) ? $total_earned_res->fetch_assoc()['total'] : 0;
$total_earned = $total_earned ?? 0;

// Communication Intelligence
$unread_msg_res = $conn->query("SELECT COUNT(*) as count FROM messages WHERE receiver_id = $u_id AND is_read = 0");
$unread_msg = ($unread_msg_res) ? $unread_msg_res->fetch_assoc()['count'] : 0;

// Recent Inventory Buffer
$my_items = $conn->query("SELECT * FROM products WHERE student_id = $u_id ORDER BY p_id DESC LIMIT 5");

// Name Parsing logic
$first_name = explode(' ', $myNode['name'] ?? 'Student')[0];
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Student Terminal | AeroMart NIET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root[data-theme='dark'] {
            --bg: #020617; --card: #0f172a; --text: #f8fafc; --muted: #94a3b8; 
            --border: rgba(255,255,255,0.06); --accent: #fbbf24; --success: #10b981;
        }
        :root[data-theme='light'] {
            --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --muted: #64748b; 
            --border: rgba(0,0,0,0.08); --accent: #f59e0b; --success: #059669;
        }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s ease; }
        .main-content { margin-left: 280px; padding: 50px; }

        .bento-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 30px; padding: 30px; position: relative;
            transition: 0.4s cubic-bezier(0.2, 0.8, 0.2, 1); height: 100%;
        }
        .bento-card:hover { transform: translateY(-8px); border-color: var(--accent); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }

        .wallet-node { background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: #000; border: none; }
        .msg-node { border-left: 5px solid var(--accent); }

        .stat-label { font-size: 0.65rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; }
        .stat-value { font-size: 2rem; font-weight: 800; margin: 5px 0; }
        
        .table-panel { background: var(--card); border-radius: 35px; border: 1px solid var(--border); padding: 35px; margin-top: 40px; }
        .table { color: var(--text) !important; vertical-align: middle; border-color: var(--border); }
        .table thead th { font-weight: 800; font-size: 0.65rem; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; border: none; padding-bottom: 20px; }
        
        .btn-action { background: var(--accent); color: #000; font-weight: 800; border-radius: 50px; border: none; padding: 12px 28px; transition: 0.3s; }
        .btn-action:hover { background: #fff; transform: scale(1.05); }

        .node-status { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 8px; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-start mb-5">
            <div>
                <h1 class="fw-800 display-5 mb-1">Welcome, <?php echo htmlspecialchars($first_name); ?><span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small uppercase tracking-widest">
                    <span class="node-status bg-success"></span>Student Node | <?php echo htmlspecialchars($myNode['branch'] ?? 'N/A'); ?> | <?php echo htmlspecialchars($myNode['year'] ?? 'N/A'); ?> Year
                </p>
            </div>
            <div class="text-end">
                <div class="badge border p-2 px-4 rounded-pill fw-800 text-warning mb-2" style="background: var(--card); border-color: var(--border) !important;">
                    ERP: <?php echo htmlspecialchars($myNode['erp_id'] ?? '000000'); ?>
                </div>
                <div class="small fw-bold text-muted"><?php echo date('D, d M Y'); ?></div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="bento-card wallet-node shadow-lg">
                    <div class="d-flex justify-content-between mb-4">
                        <i class="bi bi-wallet2 fs-2"></i>
                        <span class="fw-800 small uppercase">AeroWallet Assets</span>
                    </div>
                    <h6 class="fw-bold opacity-75 small">Institutional Balance</h6>
                    <h1 class="display-5 fw-800 mb-4">₹<?php echo number_format($myNode['wallet_balance'] ?? 0, 2); ?></h1>
                    <div class="d-flex gap-2">
                        <a href="wallet.php" class="btn btn-dark btn-sm rounded-pill px-4 fw-800 shadow">Manage</a>
                        <div class="bg-white bg-opacity-25 rounded-pill px-3 py-1 small fw-bold">+₹<?php echo number_format($total_earned, 0); ?> earned</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bento-card">
                    <span class="stat-label">Inventory Intelligence</span>
                    <div class="row mt-3">
                        <div class="col-6 border-end border-secondary">
                            <div class="stat-value"><?php echo $my_ads_count; ?></div>
                            <div class="small fw-bold text-muted">Node Assets</div>
                        </div>
                        <div class="col-6 ps-4">
                            <div class="stat-value text-success"><?php echo $active_ads; ?></div>
                            <div class="small fw-bold text-muted">Active Hub</div>
                        </div>
                    </div>
                    <i class="bi bi-cpu text-warning opacity-10 fs-1 position-absolute bottom-0 end-0 m-4"></i>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bento-card msg-node">
                    <span class="stat-label">Communication Node</span>
                    <div class="stat-value text-warning"><?php echo $unread_msg; ?></div>
                    <div class="small fw-bold text-muted mb-4">Unread Signal Inquiries</div>
                    <a href="chat.php" class="btn btn-outline-warning btn-sm rounded-pill px-4 fw-800">Initialize AeroTalk</a>
                </div>
            </div>
        </div>

        <div class="table-panel shadow-lg">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h4 class="fw-800 mb-1">Institutional Asset Registry</h4>
                    <p class="text-muted small mb-0">Auditing verified items under your student node.</p>
                </div>
                <a href="post_ad.php" class="btn-action shadow-sm"><i class="bi bi-plus-lg me-2"></i>Post New Asset</a>
            </div>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Asset Node</th>
                            <th>Valuation</th>
                            <th>Category</th>
                            <th class="text-end">Verification Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($my_items && $my_items->num_rows > 0): ?>
                            <?php while($item = $my_items->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold fs-6"><?php echo htmlspecialchars($item['title']); ?></div>
                                    <div class="text-muted small" style="font-size: 0.65rem;">UID: #<?php echo str_pad($item['p_id'], 5, '0', STR_PAD_LEFT); ?></div>
                                </td>
                                <td class="text-warning fw-800">₹<?php echo number_format($item['price'], 0); ?></td>
                                <td><span class="badge border px-3 py-2 rounded-pill" style="background: var(--card); border-color: var(--border) !important; font-size: 0.6rem;"><?php echo strtoupper($item['category'] ?? 'General'); ?></span></td>
                                <td class="text-end">
                                    <?php if(($item['status'] ?? 'Pending') == 'Pending'): ?>
                                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill" style="font-size: 0.6rem;"><i class="bi bi-shield-slash me-1"></i> PENDING AUDIT</span>
                                    <?php else: ?>
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill" style="font-size: 0.6rem;"><i class="bi bi-shield-check me-1"></i> VERIFIED NODE</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-inboxes display-4 text-muted opacity-25"></i>
                                    <p class="text-muted mt-3 fw-bold">No assets registered in this node environment.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>