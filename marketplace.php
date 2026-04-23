<?php
session_start();
include('db.php');

/** * AeroMart Institutional Marketplace - Platinum Edition
 * High-Security Asset Trading Node for NIET Campus
 */

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$role = $_SESSION['role'] ?? 'student';
$u_id = $_SESSION['user_id']; 

// 1. Intelligence Inputs Capture
$search = mysqli_real_escape_string($conn, $_GET['search'] ?? '');
$cat = mysqli_real_escape_string($conn, $_GET['category'] ?? '');
$min_price = (int)($_GET['min_price'] ?? 0);
$max_price = (int)($_GET['max_price'] ?? 999999);
$condition = mysqli_real_escape_string($conn, $_GET['condition'] ?? '');

// 2. Optimized SQL Construction
$query = "SELECT p.*, u.name as seller_name, u.erp_id as seller_erp 
          FROM products p 
          JOIN users u ON p.student_id = u.user_id 
          WHERE p.status = 'Active'";

if (!empty($search)) { $query .= " AND (p.title LIKE '%$search%' OR p.category LIKE '%$search%')"; }
if (!empty($cat)) { $query .= " AND p.category = '$cat'"; }
if ($min_price > 0) { $query .= " AND p.price >= $min_price"; }
if ($max_price < 999999 && $max_price > 0) { $query .= " AND p.price <= $max_price"; }
if (!empty($condition)) { $query .= " AND p.p_condition = '$condition'"; }

$query .= " ORDER BY p.p_id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Marketplace | AeroMart Elite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root[data-theme='dark'] {
            --bg: #030712; --card: #111827; --text: #f9fafb; --muted: #94a3b8; 
            --border: rgba(255,255,255,0.06); --accent: #fbbf24; --input: rgba(255,255,255,0.02);
        }
        :root[data-theme='light'] {
            --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --muted: #64748b; 
            --border: rgba(0,0,0,0.08); --accent: #f59e0b; --input: #f1f5f9;
        }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s ease; }
        .main-content { margin-left: 280px; padding: 50px; }

        /* ADD NEW ASSET Button Style */
        .btn-add-asset {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #000 !important; font-weight: 800; border: none;
            padding: 12px 25px; border-radius: 50px; text-decoration: none;
            box-shadow: 0 10px 20px rgba(251, 191, 36, 0.2); transition: 0.3s;
            display: inline-flex; align-items: center; gap: 10px;
        }
        .btn-add-asset:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(251, 191, 36, 0.4); }

        .filter-node {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 28px; padding: 25px; margin-bottom: 45px;
        }

        /* 3D Asset Card */
        .asset-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 35px; overflow: hidden; transition: 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
            height: 100%; position: relative; transform-style: preserve-3d;
        }
        .asset-card:hover { border-color: var(--accent); box-shadow: 0 30px 60px rgba(0,0,0,0.2); }
        
        .image-wrapper { height: 260px; overflow: hidden; position: relative; }
        .carousel-item img { width: 100%; height: 260px; object-fit: cover; }
        
        .valuation-badge { 
            position: absolute; top: 20px; right: 20px; 
            background: var(--accent); color: #000; font-weight: 800;
            padding: 8px 18px; border-radius: 50px; font-size: 0.9rem; z-index: 10;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .category-chip { background: rgba(251, 191, 36, 0.1); color: var(--accent); font-size: 0.65rem; font-weight: 800; padding: 5px 12px; border-radius: 10px; text-transform: uppercase; }
        .btn-trade-action { background: var(--accent); color: #000; font-weight: 800; border-radius: 18px; border: none; transition: 0.3s; width: 100%; padding: 14px; text-decoration: none; text-align: center; display: block; }
        .btn-trade-action:hover { background: #fff; transform: scale(1.02); color: #000; }
        
        .seller-info { border-top: 1px solid var(--border); padding-top: 15px; margin-top: 15px; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <header class="mb-5 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fw-800 display-5 mb-1">Campus Marketplace<span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small uppercase tracking-widest">Active Institutional Node | Trading Authorized</p>
            </div>
            <a href="add_product.php" class="btn-add-asset">
                <i class="bi bi-plus-circle-fill"></i> ADD NEW ASSET
            </a>
        </header>

        <form action="marketplace.php" method="GET" class="filter-node shadow-sm">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="small fw-bold text-muted mb-2 uppercase">Search Keywords</label>
                    <input type="text" name="search" class="form-control" placeholder="Books, Gear, Electronics..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-2 uppercase">Asset Unit</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <option value="Books" <?php if($cat=='Books') echo 'selected'; ?>>Academic Books</option>
                        <option value="Electronics" <?php if($cat=='Electronics') echo 'selected'; ?>>Electronics</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-2 uppercase">Integrity State</label>
                    <select name="condition" class="form-select">
                        <option value="">Any Condition</option>
                        <option value="Excellent" <?php if($condition=='Excellent') echo 'selected'; ?>>Like New</option>
                        <option value="Good" <?php if($condition=='Good') echo 'selected'; ?>>Good</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="small fw-bold text-muted mb-2 uppercase">Max Budget (₹)</label>
                    <input type="number" name="max_price" class="form-control" placeholder="Unlimited" value="<?php echo $_GET['max_price'] ?? ''; ?>">
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-trade-action shadow-sm w-100">SEARCH ASSETS</button>
                        <a href="marketplace.php" class="btn btn-outline-secondary rounded-4 px-3 d-flex align-items-center"><i class="bi bi-arrow-clockwise"></i></a>
                    </div>
                </div>
            </div>
        </form>

        <div class="row g-4">
            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="col-md-4">
                        <div class="asset-card shadow-sm" data-tilt data-tilt-max="6" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.1">
                            
                            <div id="carousel-<?php echo $row['p_id']; ?>" class="carousel slide image-wrapper" data-bs-ride="carousel">
                                <span class="valuation-badge">₹<?php echo number_format($row['price'], 0); ?></span>
                                
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="uploads/<?php echo $row['image']; ?>" alt="Asset">
                                    </div>
                                    <?php if(!empty($row['image2'])): ?>
                                        <div class="carousel-item"><img src="uploads/<?php echo $row['image2']; ?>" alt="Side View"></div>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if(!empty($row['image2'])): ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel-<?php echo $row['p_id']; ?>" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true" style="width:20px;"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carousel-<?php echo $row['p_id']; ?>" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true" style="width:20px;"></span>
                                </button>
                                <?php endif; ?>
                            </div>

                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="category-chip"><?php echo $row['category']; ?></span>
                                    <span class="condition-text uppercase">• <?php echo $row['p_condition']; ?></span>
                                </div>
                                <h4 class="fw-800 mb-1 text-truncate"><?php echo htmlspecialchars($row['title']); ?></h4>
                                
                                <div class="seller-info d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small fw-bold uppercase" style="font-size: 0.6rem;">Node Provider</div>
                                        <div class="fw-bold text-warning" style="font-size: 0.85rem;"><?php echo htmlspecialchars($row['seller_name']); ?></div>
                                    </div>
                                    <div class="text-end">
                                        <div class="text-muted small fw-bold uppercase" style="font-size: 0.6rem;">Provider ID</div>
                                        <div class="small fw-800 opacity-75"><?php echo $row['seller_erp']; ?></div>
                                    </div>
                                </div>
                                
                                <div class="d-flex gap-2 mt-4">
                                    <?php if($role == 'admin'): ?>
                                        <button class="btn btn-danger w-100 py-3 rounded-pill fw-800 small">TERMINATE LISTING</button>
                                    <?php elseif($row['student_id'] == $u_id): ?>
                                        <button class="btn btn-outline-secondary w-100 py-3 rounded-pill fw-800 small disabled">YOUR LISTING</button>
                                    <?php else: ?>
                                        <a href="product_details.php?id=<?php echo $row['p_id']; ?>" class="btn btn-trade-action flex-grow-1 shadow-sm">VIEW ASSETS</a>
                                        <a href="establish_contact.php?seller_id=<?php echo $row['student_id']; ?>&product_id=<?php echo $row['p_id']; ?>" 
                                           class="btn btn-outline-secondary rounded-4 px-3 d-flex align-items-center"><i class="bi bi-chat-dots-fill"></i></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5 w-100 opacity-50">
                    <i class="bi bi-shield-slash display-1 mb-3 d-block"></i>
                    <h3 class="fw-800">No Assets Synchronized</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.2/vanilla-tilt.min.js"></script>
    <script>
        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>