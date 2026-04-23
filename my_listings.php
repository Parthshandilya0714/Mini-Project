<?php
session_start();
include('db.php');
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
// Fetching products belonging to the logged-in student
$query = "SELECT * FROM products WHERE student_id = $u_id ORDER BY p_id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>My Inventory | AeroMart Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        /* Modern Theme Variables Sync */
        :root[data-theme='light'] {
            --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --border: rgba(0,0,0,0.05);
        }
        :root[data-theme='dark'] {
            --bg: #0b1120; --card: #1e293b; --text: #f8fafc; --border: rgba(255,255,255,0.08);
        }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s ease; }
        .main-content { margin-left: 280px; padding: 60px; }
        
        /* Premium Advertisement Card */
        .ad-card { 
            background: var(--card); border: 1px solid var(--border);
            border-radius: 28px; padding: 25px; transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .ad-card:hover { border-color: #fbbf24; transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        
        .status-badge { font-size: 0.65rem; padding: 6px 14px; border-radius: 50px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Professional Feedback Box */
        .remarks-box { 
            background: rgba(220, 53, 69, 0.05); border: 1px solid rgba(220, 53, 69, 0.15); 
            border-radius: 18px; padding: 20px; 
        }
        
        .form-control-custom {
            background: rgba(255,255,255,0.03); border: 1px solid var(--border);
            color: var(--text); border-radius: 12px; padding: 8px 15px;
        }
        .form-control-custom:focus { border-color: #fbbf24; outline: none; box-shadow: none; }
        
        .btn-update { background: #fbbf24; color: #000; font-weight: 800; border-radius: 50px; border: none; padding: 8px 20px; transition: 0.3s; }
        .btn-update:hover { background: #f59e0b; transform: scale(1.05); }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="mb-5">
            <h1 class="fw-800 display-5 mb-2">My Inventory<span class="text-warning">.</span></h1>
            <p class="text-muted fw-bold">Manage your active listings and track approval status.</p>
        </div>

        <div class="row g-4">
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="col-md-12">
                        <div class="ad-card shadow-sm">
                            <div class="d-flex align-items-center gap-4">
                                <img src="uploads/<?php echo $row['image']; ?>" width="110" height="110" class="rounded-4 shadow-sm" style="object-fit: cover;" alt="Product Image">
                                
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h4 class="fw-bold mb-1"><?php echo $row['title']; ?></h4>
                                            <span class="text-muted small fw-bold text-uppercase tracking-wider">
                                                <?php echo $row['category']; ?> • <?php echo $row['p_condition']; ?>
                                            </span>
                                        </div>
                                        <div class="text-end">
                                            <h3 class="fw-bold text-warning mb-0">₹<?php echo number_format($row['price'], 0); ?></h3>
                                            <?php 
                                                $s = $row['status'];
                                                // Dynamic Badge Color Logic
                                                $cls = ($s == 'Active') ? 'bg-success text-white' : (($s == 'Pending') ? 'bg-warning text-dark' : 'bg-danger text-white');
                                            ?>
                                            <span class="status-badge <?php echo $cls; ?> mt-2 d-inline-block shadow-sm"><?php echo $s; ?></span>
                                        </div>
                                    </div>

                                    <?php if($row['status'] == 'Rejected' && !empty($row['admin_remarks'])): ?>
                                        <div class="remarks-box mt-3 animate__animated animate__headShake">
                                            <div class="small fw-bold text-danger mb-2">
                                                <i class="bi bi-shield-exclamation me-2"></i>ADMINISTRATOR FEEDBACK
                                            </div>
                                            <p class="small mb-3 opacity-75 text-muted"><?php echo $row['admin_remarks']; ?></p>
                                            
                                            <form action="update_price.php" method="POST" class="d-flex align-items-center gap-3">
                                                <input type="hidden" name="p_id" value="<?php echo $row['p_id']; ?>">
                                                <div class="input-group input-group-sm" style="width: 200px;">
                                                    <span class="input-group-text bg-transparent border-secondary text-muted">₹</span>
                                                    <input type="number" name="new_price" class="form-control-custom w-50" placeholder="Adjust Price" required>
                                                </div>
                                                <button type="submit" class="btn-update small">Update & Resubmit</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-bag-x fs-1 opacity-25 d-block mb-3"></i>
                    <h4 class="fw-bold text-muted">No Listings Found</h4>
                    <p class="text-muted">You haven't posted any advertisements yet. Start selling on the marketplace!</p>
                    <a href="post_ad.php" class="btn btn-warning rounded-pill px-4 fw-bold mt-3 shadow">Create First Ad</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Synchronizing theme across the portal
        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>