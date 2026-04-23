<?php
session_start();
include('db.php');

// Security Protocol: Administrative Access Only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
}

// Fetch pending advertisements with student metadata
$query = "SELECT p.*, u.name, u.erp_id 
          FROM products p 
          JOIN users u ON p.student_id = u.user_id 
          WHERE p.status = 'Pending' 
          ORDER BY p.p_id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Moderation Hub | AeroMart Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        /* --- Platinum Theme Engine --- */
        :root[data-theme='dark'] {
            --bg: #030712; --card: #111827; --text: #f9fafb; --muted: #94a3b8; 
            --border: rgba(255,255,255,0.06); --accent: #fbbf24;
            --input-bg: rgba(255,255,255,0.03);
        }
        :root[data-theme='light'] {
            --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --muted: #64748b; 
            --border: rgba(0,0,0,0.1); --accent: #f59e0b;
            --input-bg: #f1f5f9;
        }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s ease; }
        .main-content { margin-left: 280px; padding: 60px; }

        /* Premium Moderation Card */
        .mod-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 32px; padding: 40px; margin-top: 20px;
        }

        .table { color: var(--text) !important; border-color: var(--border) !important; vertical-align: middle; }
        .table thead th { 
            font-weight: 800; font-size: 0.75rem; color: var(--accent); 
            text-transform: uppercase; letter-spacing: 1.5px; border-bottom: 2px solid var(--border);
            padding: 15px; background: transparent !important;
        }
        .table tbody td { padding: 25px 15px; border-bottom: 1px solid var(--border); background: transparent !important; }

        /* Image Evidence Styling */
        .evidence-img {
            width: 70px; height: 70px; border-radius: 16px; object-fit: cover;
            border: 1px solid var(--border); transition: 0.3s;
        }
        .evidence-img:hover { transform: scale(2.5); z-index: 100; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }

        /* Form Controls */
        .remarks-input {
            background: var(--input-bg); border: 1px solid var(--border);
            color: var(--text); border-radius: 12px; font-size: 0.85rem; padding: 10px 15px;
        }
        .remarks-input:focus { background: var(--input-bg); border-color: var(--accent); box-shadow: none; color: var(--text); }

        .btn-approve { background: #10b981; color: white; font-weight: 800; border-radius: 50px; border: none; padding: 8px 20px; font-size: 0.8rem; }
        .btn-reject { background: transparent; color: #ef4444; border: 1px solid #ef4444; font-weight: 800; border-radius: 50px; padding: 8px 20px; font-size: 0.8rem; }
        .btn-reject:hover { background: #ef4444; color: white; }

        .badge-info { background: var(--input-bg); color: var(--accent); border: 1px solid var(--border); padding: 5px 12px; border-radius: 50px; font-size: 0.65rem; font-weight: 800; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-800 display-6 mb-1">Moderation Hub<span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small text-uppercase tracking-widest">Pending Advertisement Security Clearance</p>
            </div>
            <div class="badge bg-warning text-dark p-2 px-4 rounded-pill fw-800 shadow-sm">
                AWAITING REVIEW: <?php echo $result->num_rows; ?>
            </div>
        </div>

        <div class="mod-card shadow-lg">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student Entity</th>
                            <th>Product Evidence</th>
                            <th>Valuation</th>
                            <th width="350">Administrative Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold fs-6"><?php echo $row['name']; ?></div>
                                    <div class="text-warning small fw-bold" style="font-size: 0.7rem;"><?php echo $row['erp_id']; ?></div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="uploads/<?php echo $row['image']; ?>" class="evidence-img shadow-sm" alt="Evidence">
                                        <div>
                                            <div class="fw-bold small"><?php echo $row['title']; ?></div>
                                            <span class="badge-info"><?php echo strtoupper($row['category']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-800 fs-5">₹<?php echo number_format($row['price'], 0); ?></div>
                                    <div class="text-muted" style="font-size: 0.65rem;">STATE: <?php echo strtoupper($row['p_condition']); ?></div>
                                </td>
                                <td>
                                    <form action="moderation_action.php" method="POST">
                                        <input type="hidden" name="p_id" value="<?php echo $row['p_id']; ?>">
                                        <div class="input-group gap-2">
                                            <input type="text" name="remarks" class="form-control remarks-input" placeholder="Feedback (Optional)">
                                            <button type="submit" name="status" value="Active" class="btn-approve shadow-sm">Approve</button>
                                            <button type="submit" name="status" value="Rejected" class="btn-reject shadow-sm">Reject</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="bi bi-shield-check fs-1 text-success opacity-25 d-block mb-3"></i>
                                    <h5 class="fw-bold text-muted">Queue Clearance Complete</h5>
                                    <p class="text-muted small">No pending advertisements are awaiting review at this terminal.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Synchronizing theme across the administrative network
        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>