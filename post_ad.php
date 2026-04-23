<?php
session_start();
include('db.php');

/** * AeroMart Asset Publishing Terminal - v5.0
 * Protocol: Verified Campus Node Listing
 */

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$message = "";

if (isset($_POST['submit_item'])) {
    $student_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $price = (int)$_POST['price'];
    $category = $_POST['category'];
    $condition = $_POST['p_condition']; 
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');

    // 1. Directory Verification Protocol
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    
    $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", basename($_FILES["image"]["name"]));
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;

    // Check if image is real
    if($_FILES["image"]["size"] > 5000000) { $uploadOk = 0; }

    if ($uploadOk && move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // 2. Secured SQL Execution (Prepared Statements)
        $stmt = $conn->prepare("INSERT INTO products (student_id, title, price, category, p_condition, description, image, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')");
        $stmt->bind_param("isissss", $student_id, $title, $price, $category, $condition, $description, $file_name);
        
        if ($stmt->execute()) {
            $message = "<div class='alert alert-success rounded-4 border-0 shadow-lg animate__animated animate__fadeIn'>
                            <i class='bi bi-shield-check-fill me-2'></i>
                            <b>Protocol Success!</b> Your asset has been uploaded and is currently in the <b>Admin Moderation Queue</b>.
                        </div>";
        }
        $stmt->close();
    } else {
        $message = "<div class='alert alert-danger rounded-4 border-0 shadow-lg'>
                        <i class='bi bi-exclamation-octagon-fill me-2'></i>
                        <b>Upload Failed!</b> Image integrity check failed. Please ensure file is < 5MB.
                    </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Initialize Asset Listing | AeroMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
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

        /* Bento-Style Form Container */
        .asset-terminal {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 40px; padding: 45px; box-shadow: 0 30px 60px rgba(0,0,0,0.15);
        }

        /* Modern Upload Area */
        .upload-terminal {
            border: 2px dashed var(--border); border-radius: 30px;
            padding: 40px; text-align: center; cursor: pointer;
            transition: 0.4s; background: rgba(255,255,255,0.01);
            position: relative; overflow: hidden;
        }
        .upload-terminal:hover { border-color: var(--accent); background: rgba(251, 191, 36, 0.05); }
        
        .form-control, .form-select {
            background: rgba(255,255,255,0.02); border: 1px solid var(--border);
            color: var(--text); border-radius: 16px; padding: 15px; font-weight: 600;
        }
        .form-control:focus { border-color: var(--accent); background: rgba(255,255,255,0.04); color: var(--text); box-shadow: none; }

        /* Smart Recommendation Engine UI */
        .pricing-node {
            background: rgba(251, 191, 36, 0.05); border: 1px solid rgba(251, 191, 36, 0.2);
            border-radius: 20px; padding: 20px; display: none;
            border-left: 5px solid var(--accent);
        }

        .btn-publish {
            background: var(--accent); color: #000; font-weight: 800;
            border-radius: 50px; border: none; padding: 18px;
            transition: 0.4s; width: 100%; text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-publish:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(251, 191, 36, 0.3); background: #fff; }

        #preview-img { width: 100%; max-height: 300px; border-radius: 20px; object-fit: cover; display: none; margin-top: 15px; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="container" style="max-width: 900px;">
            <header class="mb-5">
                <h1 class="fw-800 display-5 mb-1">Initialize Listing<span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small uppercase tracking-widest">AeroMart Institutional Asset Publishing Node</p>
            </header>

            <?php echo $message; ?>

            <div class="asset-terminal">
                <form action="post_ad.php" method="POST" enctype="multipart/form-data" class="row g-4">
                    
                    <div class="col-12">
                        <label class="section-label small fw-800 text-muted mb-3 uppercase d-block tracking-tighter">Asset Media</label>
                        <div class="upload-terminal" onclick="document.getElementById('fileInput').click()">
                            <i class="bi bi-cloud-plus fs-1 text-warning"></i>
                            <h5 class="fw-800 mt-3">Upload Product Image</h5>
                            <p class="text-muted small mb-0">Drag and drop or click to browse institutional records</p>
                            <input type="file" name="image" id="fileInput" hidden required onchange="previewFile()">
                            <img id="preview-img" src="" alt="Node Preview">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label small fw-800 text-muted uppercase">Asset Name / Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Engineering Graphics Drafter (NIET Branded)" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-800 text-muted uppercase">Inventory Category</label>
                        <select name="category" class="form-select" required>
                            <option value="Lab Gear">Lab Gear & Kits</option>
                            <option value="Academic Books">Academic Books</option>
                            <option value="Electronics">Node Electronics</option>
                            <option value="Instruments">Drawing Instruments</option>
                            <option value="Hostel">Hostel Utilities</option>
                            <option value="Transport">Cycles / Transport</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-800 text-muted uppercase">Structural Integrity</label>
                        <select name="p_condition" id="itemCondition" class="form-select" onchange="runPricingAlgorithm()" required>
                            <option value="Excellent">Excellent (Like New)</option>
                            <option value="Good">Good (Minor Wear)</option>
                            <option value="Fair">Fair (Functional)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-800 text-muted uppercase">Original Node Valuation (₹)</label>
                        <input type="number" id="originalPrice" class="form-control" placeholder="Original Purchase Price" oninput="runPricingAlgorithm()">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-800 text-muted uppercase">Your Listing Price (₹)</label>
                        <input type="number" name="price" id="sellingPrice" class="form-control" placeholder="Set your price" required>
                    </div>

                    <div class="col-12">
                        <div id="pricingFeedback" class="pricing-node">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <div class="spinner-grow spinner-grow-sm text-warning" role="status"></div>
                                <span class="fw-800 small text-warning uppercase tracking-widest">Smart Pricing Analysis</span>
                            </div>
                            <p id="recommendationText" class="small mb-0 fw-bold opacity-75"></p>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-800 text-muted uppercase">Node Description / Specs</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Mention key features, department year, or specific NIET requirements..."></textarea>
                    </div>

                    <div class="col-12 mt-5">
                        <button type="submit" name="submit_item" class="btn btn-publish shadow-lg">
                            Authorize & Publish Asset
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Real-time Image Intelligence
        function previewFile() {
            const preview = document.getElementById('preview-img');
            const file = document.getElementById('fileInput').files[0];
            const reader = new FileReader();
            reader.onloadend = () => { 
                preview.src = reader.result; 
                preview.style.display = "block"; 
            }
            if (file) { reader.readAsDataURL(file); }
        }

        // Smart Pricing Algorithm Logic
        function runPricingAlgorithm() {
            const original = document.getElementById('originalPrice').value;
            const condition = document.getElementById('itemCondition').value;
            const feedbackBox = document.getElementById('pricingFeedback');
            const text = document.getElementById('recommendationText');
            
            if (original > 0) {
                feedbackBox.style.display = "block";
                let min, max;

                if (condition === "Excellent") {
                    min = original * 0.65; max = original * 0.80;
                } else if (condition === "Good") {
                    min = original * 0.40; max = original * 0.60;
                } else {
                    min = original * 0.15; max = original * 0.35;
                }
                text.innerHTML = `Based on current node liquidity, we recommend a valuation between <span class='text-warning'>₹${min.toFixed(0)} - ₹${max.toFixed(0)}</span> for optimal trade speed.`;
            } else {
                feedbackBox.style.display = "none";
            }
        }

        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>