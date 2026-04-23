<?php
session_start();
include('db.php');

/** * AeroMart Personal Inventory Manager - v5.0
 * Protocol: Student Node Asset Control
 */

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$message = "";

// --- Action Protocol Handler ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $item_id = (int)$_GET['id'];
    
    if ($_GET['action'] == 'delete') {
        // Security check: Only delete if it belongs to the logged-in student
        $conn->query("DELETE FROM products WHERE p_id = $item_id AND student_id = $u_id");
        $message = "Asset Terminated successfully.";
    } 
    elseif ($_GET['action'] == 'sold') {
        $conn->query("UPDATE products SET status = 'Sold' WHERE p_id = $item_id AND student_id = $u_id");
        $message = "Asset status updated to SOLD.";
    }
}

// 1. Fetching Personal Inventory Node
$query = "SELECT * FROM products WHERE student_id = $u_id ORDER BY p_id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>My Assets | AeroMart Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root[data-theme='dark'] {
            --bg: #020617; --card: #0f172a; --text: #f8fafc; --muted: #94a3b8; 
            --border: rgba(255,255,255,0.06); --accent: #fbbf24;
        }
        :root[data-theme='light'] {
            --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --muted: #64748b; 
            --border: rgba(0,0,0,0.08); --accent: #f59e0b;
        }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s ease; }
        .main-content { margin-left: 280px; padding: 50px; }

        /* Modern Inventory Card */
        .asset-row {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 28px; padding: 25px; margin-bottom: 20px;
            transition: 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
            display: flex; align-items: center; gap: 25px;
        }
        .asset-row:hover { transform: translateX(10px); border-color: var(--accent); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }

        .asset-img { width: 100px; height: 100px; border-radius: 18px; object-fit: cover; }
        
        .status-badge { font-size: 0.65rem; font-weight: 800; padding: 6px 14px; border-radius: 50px; text-transform: uppercase; }
        .status-Pending { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .status-Active { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        .status-Sold { background: rgba(148, 163, 184, 0.1); color: #94a3b8; }

        .btn-protocol { font-size: 0.75rem; font-weight: 800; border-radius: 12px; padding: 10px 18px; transition: 0.3s; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <header class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-800 display-5 mb-1">My Inventory<span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small uppercase tracking-widest">Personal Asset Management Node</p>
            </div>
            <a href="post_ad.php" class="btn btn-warning rounded-pill px-4 fw-800 shadow">
                <i class="bi bi-plus-lg me-2"></i>ADD NEW ASSET
            </a>
        </header>

        <?php if($message): ?>
            <div class="alert alert-warning border-0 rounded-4 shadow-sm mb-4"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="inventory-container">
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="asset-row shadow-sm">
                        <img src="uploads/<?php echo $row['image']; ?>" class="asset-img" alt="Asset">
                        
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php echo $row['status']; ?>
                                </span>
                                <span class="text-muted small fw-bold">| <?php echo $row['category']; ?></span>
                            </div>
                            <h4 class="fw-800 mb-0"><?php echo htmlspecialchars($row['title']); ?></h4>
                            <div class="text-warning fw-800 fs-5 mt-1">₹<?php echo number_format($row['price'], 0); ?></div>
                        </div>

                        <div class="d-flex gap-2">
                            <?php if($row['status'] == 'Active'): ?>
                                <a href="my_ads.php?action=sold&id=<?php echo $row['p_id']; ?>" 
                                   class="btn btn-outline-success btn-protocol" 
                                   onclick="return confirm('Mark this asset as SOLD?')">
                                    <i class="bi bi-check-circle me-1"></i> MARK SOLD
                                </a>
                            <?php endif; ?>
                            
                            <a href="my_ads.php?action=delete&id=<?php echo $row['p_id']; ?>" 
                               class="btn btn-outline-danger btn-protocol" 
                               onclick="return confirm('Are you sure you want to terminate this listing?')">
                                <i class="bi bi-trash3 me-1"></i> TERMINATE
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5 opacity-50">
                    <i class="bi bi-box-seam display-1 mb-3 d-block"></i>
                    <h3 class="fw-800">No Assets Listed</h3>
                    <p>Your institutional inventory is currently empty.</p>
                </div>
            <?php endif; ?>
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