<?php
session_start();
include('db.php');

/** * AeroMart Asset Detail Terminal v11.0
 * Features: 3D Interactive Viewer, Multi-Angle Trust Gallery, Smart Liquidity Check
 */

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$p_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Fetch Product Intelligence (Ensuring multi-image support)
$query = "SELECT p.*, u.name as seller_name, u.branch as seller_branch, u.erp_id as seller_erp, u.user_id as seller_id 
          FROM products p 
          JOIN users u ON p.student_id = u.user_id 
          WHERE p.p_id = $p_id";
$result = $conn->query($query);
$product = $result->fetch_assoc();

if (!$product) { die("Protocol Error: Asset node not found in registry."); }

// 2. Fetch Buyer's Financial Status for Real-time Authorization
$buyer = $conn->query("SELECT wallet_balance FROM users WHERE user_id = $u_id")->fetch_assoc();

// Image Array for Gallery (Automatic checking for extra angles)
$gallery = [$product['image']];
if(!empty($product['image2'])) $gallery[] = $product['image2'];
if(!empty($product['image3'])) $gallery[] = $product['image3'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['title']; ?> | AeroMart Asset Terminal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --accent: #fbbf24; --text-main: #0f172a; --bg-gradient: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            --glass: rgba(255, 255, 255, 0.7); --border: rgba(0, 0, 0, 0.05);
        }
        
        body { background: var(--bg-gradient); color: var(--text-main); font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; }
        .main-content { margin-left: 280px; padding: 40px; }

        /* --- Elite Glass Layout --- */
        .asset-container { 
            background: var(--glass); backdrop-filter: blur(30px); 
            border: 1px solid rgba(255,255,255,0.4); border-radius: 50px; 
            overflow: hidden; box-shadow: 0 40px 100px rgba(0,0,0,0.06);
            display: flex; flex-wrap: wrap;
        }

        /* --- 3D Gallery Node --- */
        .gallery-node { flex: 1.2; padding: 50px; background: #fff; display: flex; flex-direction: column; align-items: center; }
        .tilt-viewer { 
            width: 100%; height: 450px; border-radius: 40px; overflow: hidden; 
            box-shadow: 0 20px 50px rgba(0,0,0,0.08); background: #f8fafc;
            display: flex; align-items: center; justify-content: center;
            cursor: crosshair; transform-style: preserve-3d;
        }
        .tilt-viewer img { max-width: 90%; max-height: 90%; object-fit: contain; transform: translateZ(50px); }
        
        .thumb-strip { display: flex; gap: 15px; margin-top: 30px; }
        .thumb-box { 
            width: 80px; height: 80px; border-radius: 18px; border: 2px solid transparent; 
            cursor: pointer; overflow: hidden; transition: 0.3s; 
        }
        .thumb-box.active { border-color: var(--accent); transform: scale(1.1); box-shadow: 0 10px 20px rgba(251, 191, 36, 0.2); }
        .thumb-box img { width: 100%; height: 100%; object-fit: cover; }

        /* --- Info Panel Node --- */
        .info-node { flex: 0.8; padding: 60px; border-left: 1px solid var(--border); }
        .valuation-hero { font-size: 3.5rem; font-weight: 900; color: #000; letter-spacing: -2px; }
        
        .status-pill { background: #fff; border: 1px solid var(--border); padding: 10px 20px; border-radius: 50px; display: inline-flex; align-items: center; gap: 10px; }
        
        .purchase-box { 
            background: #000; color: #fff; border-radius: 35px; padding: 30px; 
            margin: 40px 0; box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .btn-elite-buy { background: var(--accent); color: #000; font-weight: 800; width: 100%; border-radius: 20px; padding: 18px; border: none; font-size: 1.1rem; transition: 0.3s; }
        .btn-elite-buy:hover { transform: scale(1.02); background: #fff; }

        .seller-card { 
            background: rgba(0,0,0,0.03); border-radius: 25px; padding: 25px; 
            border: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between;
        }

        .bi-shield-check { color: #22c55e; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <a href="marketplace.php" class="btn btn-white shadow-sm rounded-pill px-4 fw-800 small border">
                <i class="bi bi-chevron-left me-2"></i> BACK TO HUB
            </a>
            <div class="status-pill shadow-sm">
                <i class="bi bi-shield-lock-fill text-warning"></i>
                <span class="small fw-800">ENCRYPTED NODE ASSET</span>
            </div>
        </div>

        <div class="asset-container">
            <div class="gallery-node">
                <div class="tilt-viewer" id="main-tilt-viewer" data-tilt data-tilt-max="10" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.2">
                    <img src="uploads/<?php echo $product['image']; ?>" id="active-image" alt="Asset View">
                </div>

                <div class="thumb-strip">
                    <?php foreach($gallery as $index => $img): ?>
                        <div class="thumb-box <?php echo $index === 0 ? 'active' : ''; ?>" onclick="switchImage('uploads/<?php echo $img; ?>', this)">
                            <img src="uploads/<?php echo $img; ?>" alt="Angle">
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-5 w-100">
                    <h5 class="fw-800 mb-3"><i class="bi bi-list-stars me-2"></i>Technical Specifications</h5>
                    <p class="text-muted lh-lg" style="font-size: 0.95rem;">
                        <?php echo nl2br(htmlspecialchars($product['description'] ?? 'Registry contains no supplemental data for this asset.')); ?>
                    </p>
                </div>
            </div>

            <div class="info-node">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-dark rounded-pill px-3 py-2 fw-800" style="font-size: 0.65rem;"><?php echo strtoupper($product['category']); ?></span>
                    <div class="small fw-bold text-success"><i class="bi bi-patch-check-fill"></i> VERIFIED LISTING</div>
                </div>
                
                <h1 class="fw-900 mb-1" style="font-size: 2.8rem;"><?php echo htmlspecialchars($product['title']); ?></h1>
                <div class="small fw-bold text-muted uppercase tracking-widest mb-4">
                    Current Condition: <span class="text-dark"><?php echo $product['p_condition']; ?></span>
                </div>

                <div class="valuation-hero">₹<?php echo number_format($product['price'], 2); ?></div>

                <div class="purchase-box">
                    <div class="d-flex justify-content-between mb-3 small opacity-75">
                        <span>AeroWallet Liquidity:</span>
                        <span class="fw-bold">₹<?php echo number_format($buyer['wallet_balance'], 2); ?></span>
                    </div>
                    
                    <?php if($buyer['wallet_balance'] >= $product['price']): ?>
                        <button class="btn-elite-buy" onclick="authorizePurchase()">
                            <i class="bi bi-lightning-charge-fill me-2"></i> AUTHORIZE PURCHASE
                        </button>
                    <?php else: ?>
                        <a href="wallet.php" class="btn btn-danger w-100 py-3 rounded-pill fw-800 text-decoration-none text-center d-block">
                            <i class="bi bi-exclamation-octagon-fill me-2"></i> INSUFFICIENT FUNDS
                        </a>
                        <p class="text-center small mt-3 mb-0 opacity-50">Please top up your AeroWallet to proceed.</p>
                    <?php endif; ?>
                </div>

                <div class="mt-5">
                    <div class="small fw-800 text-muted uppercase mb-3">Certified Node Provider</div>
                    <div class="seller-card">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 55px; height: 55px;">
                                <span class="fw-900 fs-5"><?php echo substr($product['seller_name'], 0, 1); ?></span>
                            </div>
                            <div>
                                <h6 class="fw-800 mb-0"><?php echo $product['seller_name']; ?></h6>
                                <div class="small text-muted fw-bold"><?php echo $product['seller_branch']; ?> • <?php echo $product['seller_erp']; ?></div>
                            </div>
                        </div>
                        <i class="bi bi-shield-check fs-3"></i>
                    </div>

                    <a href="chat.php?receiver_id=<?php echo $product['seller_id']; ?>&p_id=<?php echo $product['p_id']; ?>" 
                       class="btn btn-outline-dark w-100 rounded-pill fw-800 mt-4 py-3 border-2">
                        <i class="bi bi-chat-dots-fill me-2"></i> OPEN COMMUNICATION CHANNEL
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.2/vanilla-tilt.min.js"></script>
    <script>
        // Gallery Switching Logic
        function switchImage(src, thumb) {
            $('#active-image').fadeOut(200, function() {
                $(this).attr('src', src).fadeIn(200);
            });
            $('.thumb-box').removeClass('active');
            $(thumb).addClass('active');
        }

        // Purchase Confirmation Node
        function authorizePurchase() {
            if(confirm("SYSTEM NOTICE: Confirm transfer of funds from AeroWallet? Asset ownership will be registered instantly.")) {
                // Future: Redirect to purchase_engine.php
                alert("Security Authorization Received. Updating Node Registry...");
            }
        }

        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>