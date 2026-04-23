<?php
session_start();
include('db.php');

/** * AeroMart Asset Publishing Node v12.1
 * Updated: Status set to 'Pending' for Admin Approval
 * UI: Frosted Glass + Smart Pricing
 */

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    $orig_price = (int)$_POST['original_price'];
    $price = (int)$_POST['price'];
    $cond = mysqli_real_escape_string($conn, $_POST['condition']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

    $img_names = ['', '', ''];
    for ($i = 1; $i <= 3; $i++) {
        $file_key = "image" . ($i == 1 ? "" : $i);
        if (!empty($_FILES[$file_key]['name'])) {
            $ext = pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION);
            $new_name = time() . "_$i." . $ext;
            if (move_uploaded_file($_FILES[$file_key]['tmp_name'], $target_dir . $new_name)) {
                $img_names[$i-1] = $new_name;
            }
        }
    }

    if (!empty($img_names[0])) {
        // --- STATUS SET TO 'Pending' FOR ADMIN APPROVAL ---
        $query = "INSERT INTO products (student_id, title, category, original_price, price, p_condition, description, image, image2, image3, status) 
                  VALUES ($u_id, '$title', '$cat', $orig_price, $price, '$cond', '$desc', '{$img_names[0]}', '{$img_names[1]}', '{$img_names[2]}', 'Pending')";
        
        if ($conn->query($query)) {
            // Redirect with a notice that asset is under review
            header("Location: marketplace.php?msg=Asset_Sent_For_Approval");
        } else {
            $msg = "Registry Failure: " . $conn->error;
        }
    } else {
        $msg = "Primary Asset Media is mandatory.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Initialize Listing | AeroMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --accent: #fbbf24; --bg: #f1f5f9; --glass: rgba(255, 255, 255, 0.85); }
        body { background: radial-gradient(circle at top left, #f8fafc, #e2e8f0); font-family: 'Plus Jakarta Sans', sans-serif; min-height: 100vh; }
        .main-content { margin-left: 280px; padding: 60px; }
        .listing-card { background: var(--glass); backdrop-filter: blur(25px); border-radius: 45px; padding: 50px; box-shadow: 0 40px 100px rgba(0,0,0,0.04); border: 1px solid rgba(255,255,255,0.6); }
        .section-label { font-size: 0.7rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px; display: block; }
        .upload-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 15px; margin-bottom: 35px; }
        .media-box { border: 2px dashed #cbd5e1; border-radius: 25px; height: 180px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: rgba(255,255,255,0.5); cursor: pointer; transition: 0.3s; overflow: hidden; position: relative; }
        .media-box:hover { border-color: var(--accent); background: #fff; }
        .media-box img { width: 100%; height: 100%; object-fit: cover; }
        .media-box i { font-size: 2.5rem; color: var(--accent); }
        .form-control, .form-select { background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; padding: 15px 22px; font-size: 0.95rem; }
        .pricing-analysis-node { background: #fffbeb; border: 1px solid #fde68a; border-radius: 25px; padding: 22px; margin: 25px 0; display: none; animation: slideDown 0.4s ease-out; }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .btn-publish { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #000; font-weight: 800; border-radius: 22px; padding: 20px; border: none; width: 100%; margin-top: 30px; transition: 0.3s; text-transform: uppercase; letter-spacing: 1.5px; }
        .btn-publish:hover { transform: translateY(-4px); box-shadow: 0 20px 45px rgba(251, 191, 36, 0.4); }
    </style>
</head>
<body>
    <?php include('sidebar.php'); ?>
    <div class="main-content">
        <div class="text-center mb-5">
            <h1 class="fw-900 display-5">Initialize Listing<span class="text-warning">.</span></h1>
            <p class="text-muted fw-bold uppercase small tracking-widest">Asset Publication Node (Admin Approval Required)</p>
        </div>

        <div class="listing-card mx-auto" style="max-width: 950px;">
            <?php if($msg): ?> <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4"><?php echo $msg; ?></div> <?php endif; ?>

            <form action="add_product.php" method="POST" enctype="multipart/form-data">
                <span class="section-label">Media Registry (3D Angle Support)</span>
                <div class="upload-grid">
                    <label for="img1" class="media-box" id="p1"><i class="bi bi-camera-fill"></i><input type="file" name="image" id="img1" hidden onchange="preview(this, 'p1')"></label>
                    <label for="img2" class="media-box" id="p2"><i class="bi bi-plus-circle-fill"></i><input type="file" name="image2" id="img2" hidden onchange="preview(this, 'p2')"></label>
                    <label for="img3" class="media-box" id="p3"><i class="bi bi-plus-circle-fill"></i><input type="file" name="image3" id="img3" hidden onchange="preview(this, 'p3')"></label>
                </div>

                <div class="mb-4">
                    <span class="section-label">Institutional Asset Title</span>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Engineering Graphics Drafter" required>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <span class="section-label">Asset Category</span>
                        <select name="category" class="form-select" required>
                            <option value="Lab Gear">Lab Gear & Kits</option>
                            <option value="Books">Academic Resources</option>
                            <option value="Electronics">Computing & Electronics</option>
                            <option value="Hostel">Hostel Utilities</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <span class="section-label">Structural Integrity (Condition)</span>
                        <select name="condition" id="asset-condition" class="form-select" required>
                            <option value="Excellent">Excellent (Like New)</option>
                            <option value="Good">Good (Minor Usage)</option>
                            <option value="Fair">Fair (Noticeable Wear)</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <span class="section-label">Original Node Valuation (₹)</span>
                        <input type="number" name="original_price" id="orig-price" class="form-control" placeholder="Price when purchased" required>
                    </div>
                    <div class="col-md-6">
                        <span class="section-label">Your Listing Price (₹)</span>
                        <input type="number" name="price" class="form-control" placeholder="Final trading price" required>
                    </div>
                </div>

                <div id="ai-pricing-node" class="pricing-analysis-node">
                    <div class="d-flex align-items-center mb-2">
                        <div class="spinner-grow spinner-grow-sm text-warning me-2"></div>
                        <span class="fw-800 small" style="color: #92400e;">Smart Pricing Analysis</span>
                    </div>
                    <p class="m-0 small fw-bold text-muted">Recommendation: Valuation between <span id="price-range" class="text-dark">₹0 - ₹0</span> for optimal speed.</p>
                </div>

                <div class="mt-4">
                    <span class="section-label">Node Description / Specs</span>
                    <textarea name="description" class="form-control" rows="4" placeholder="Mention key specs or NIET requirements..."></textarea>
                </div>

                <button type="submit" class="btn-publish">AUTHORIZE & PUBLISH ASSET</button>
            </form>
        </div>
    </div>

    <script>
        const origPriceInput = document.getElementById('orig-price');
        const conditionSelect = document.getElementById('asset-condition');
        const aiNode = document.getElementById('ai-pricing-node');
        const rangeText = document.getElementById('price-range');

        function calculateSmartPrice() {
            const price = parseFloat(origPriceInput.value);
            const condition = conditionSelect.value;
            if (price > 0) {
                let minRate, maxRate;
                if (condition === 'Excellent') { minRate = 0.6; maxRate = 0.8; }
                else if (condition === 'Good') { minRate = 0.4; maxRate = 0.6; }
                else { minRate = 0.2; maxRate = 0.4; }
                const minPrice = Math.round(price * minRate);
                const maxPrice = Math.round(price * maxRate);
                rangeText.innerText = `₹${minPrice} - ₹${maxPrice}`;
                aiNode.style.display = 'block';
            } else { aiNode.style.display = 'none'; }
        }

        origPriceInput.addEventListener('input', calculateSmartPrice);
        conditionSelect.addEventListener('change', calculateSmartPrice);

        function preview(input, id) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) { document.getElementById(id).innerHTML = '<img src="' + e.target.result + '">'; }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>