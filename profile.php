<?php
session_start();
include('db.php');

/** * AeroMart Identity Hub - v4.0
 * Fixed: Variable conflict resolution
 * Added: Security Terminal & Academic Node Stats
 */

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$u_id = $_SESSION['user_id'];

// 1. Fetching Fresh Node Data (Using unique variable to avoid Sidebar conflict)
$profile_query = $conn->query("SELECT * FROM users WHERE user_id = $u_id");
$myProfile = $profile_query->fetch_assoc();

// 2. Personal Market Intelligence
$my_ads = $conn->query("SELECT COUNT(*) as count FROM products WHERE student_id = $u_id")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>My Identity | AeroMart Premium</title>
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
        .main-content { margin-left: 280px; padding: 60px; }

        .profile-container { max-width: 850px; margin: auto; }
        
        /* Premium Identity Card */
        .identity-panel {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 40px; padding: 45px; position: relative; overflow: hidden;
            box-shadow: 0 30px 60px rgba(0,0,0,0.15); margin-bottom: 40px;
        }
        
        .profile-avatar-node {
            width: 130px; height: 130px; border-radius: 45px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            display: flex; align-items: center; justify-content: center;
            font-size: 3.5rem; color: #000; box-shadow: 0 20px 40px rgba(251, 191, 36, 0.25);
            border: 5px solid var(--card);
        }

        .stat-node {
            background: rgba(255,255,255,0.03); border: 1px solid var(--border);
            border-radius: 25px; padding: 20px; text-align: center; transition: 0.3s;
        }
        .stat-node:hover { border-color: var(--accent); background: rgba(255,255,255,0.05); }

        .form-control, .form-select {
            background: rgba(255,255,255,0.02); border: 1px solid var(--border);
            color: var(--text); border-radius: 16px; padding: 15px; font-weight: 600;
        }
        .form-control:focus { border-color: var(--accent); background: rgba(255,255,255,0.05); color: var(--text); box-shadow: none; }

        .btn-sync { background: var(--accent); color: #000; font-weight: 800; border-radius: 50px; padding: 18px; border: none; transition: 0.4s; width: 100%; }
        .btn-sync:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(251, 191, 36, 0.3); background: #fff; }

        .section-label { font-size: 0.7rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 2px; margin-bottom: 25px; display: block; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="profile-container">
            <h1 class="fw-800 display-5 mb-5">Institutional Identity<span class="text-warning">.</span></h1>

            <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div class="alert alert-success border-0 rounded-4 p-3 mb-5 shadow-sm">
                    <i class="bi bi-shield-check-fill me-2"></i> Node synchronization complete. Profile records are now live.
                </div>
            <?php endif; ?>

            <div class="identity-panel">
                <div class="d-flex align-items-center gap-5 mb-5">
                    <div class="profile-avatar-node">
                        <i class="bi bi-person-bounding-box"></i>
                    </div>
                    <div>
                        <h2 class="fw-800 mb-1"><?php echo htmlspecialchars($myProfile['name']); ?></h2>
                        <div class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-800" style="font-size: 0.65rem;">
                            <i class="bi bi-patch-check-fill me-1"></i> NIET VERIFIED STUDENT
                        </div>
                        <p class="text-muted small mt-3 mb-0 fw-bold">Active since: <?php echo date('M Y', strtotime($myProfile['created_at'] ?? 'now')); ?></p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="stat-node">
                            <div class="stat-label">Wallet Assets</div>
                            <div class="fw-800 fs-4 text-warning">₹<?php echo number_format($myProfile['wallet_balance'] ?? 0, 2); ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-node">
                            <div class="stat-label">Active Hub</div>
                            <div class="fw-800 fs-4"><?php echo $my_ads; ?> Ads</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-node">
                            <div class="stat-label">Node Trust</div>
                            <div class="fw-800 fs-4 text-success">9.8 / 10</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="identity-panel">
                <span class="section-label">Identity Configuration</span>
                <form action="update_profile.php" method="POST" class="row g-4">
                    <div class="col-md-12">
                        <label class="form-label small fw-bold text-muted">LEGAL NAME</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($myProfile['name']); ?>" required>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">NIET ERP IDENTIFIER</label>
                        <input type="text" name="erp_id" class="form-control" value="<?php echo htmlspecialchars($myProfile['erp_id']); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">ACADEMIC BRANCH</label>
                        <select name="branch" class="form-select">
                            <option value="M.Tech INT" <?php if($myProfile['branch']=='M.Tech INT') echo 'selected'; ?>>Integrated M.Tech (M.Tech INT)</option>
                            <option value="CSE" <?php if($myProfile['branch']=='CSE') echo 'selected'; ?>>Computer Science (CSE)</option>
                            <option value="CSE-AI" <?php if($myProfile['branch']=='CSE-AI') echo 'selected'; ?>>CSE - Artificial Intelligence</option>
                            <option value="IT" <?php if($myProfile['branch']=='IT') echo 'selected'; ?>>Information Technology (IT)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">CURRENT ACADEMIC YEAR</label>
                        <select name="year" class="form-select">
                            <option value="1st" <?php if($myProfile['year']=='1st') echo 'selected'; ?>>1st Year</option>
                            <option value="2nd" <?php if($myProfile['year']=='2nd') echo 'selected'; ?>>2nd Year</option>
                            <option value="3rd" <?php if($myProfile['year']=='3rd') echo 'selected'; ?>>3rd Year</option>
                            <option value="4th" <?php if($myProfile['year']=='4th') echo 'selected'; ?>>4th Year</option>
                        </select>
                    </div>

                    <div class="col-md-12 mt-5">
                        <button type="submit" class="btn btn-sync shadow-lg">PUSH CHANGES TO CAMPUS NODE</button>
                    </div>
                </form>
            </div>
            
            <div class="identity-panel">
                <span class="section-label">Security Terminal</span>
                <form action="change_password.php" method="POST" class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">NEW ACCESS KEY (PASSWORD)</label>
                        <input type="password" name="new_pass" class="form-control" placeholder="••••••••">
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-outline-warning w-100 rounded-pill py-3 fw-bold border-2">UPDATE KEY</button>
                    </div>
                </form>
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