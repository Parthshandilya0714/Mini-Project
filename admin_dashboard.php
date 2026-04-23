<?php
session_start();
include('db.php');
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
}
$u_id = $_SESSION['user_id'];
$capital_flow_query = $conn->query("SELECT SUM(amount) as total FROM transactions");
$market_volume = $capital_flow_query->fetch_assoc()['total'] ?? 0;
$total_students = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'")->fetch_assoc()['count'];
$pending_count = $conn->query("SELECT COUNT(*) as count FROM products WHERE status = 'Pending'")->fetch_assoc()['count'];
$live_assets = $conn->query("SELECT COUNT(*) as count FROM products WHERE status = 'Active'")->fetch_assoc()['count'];
$chart_query = $conn->query("SELECT category, COUNT(*) as count FROM products GROUP BY category");
$categories = []; $counts = [];
while($row = $chart_query->fetch_assoc()){
    $categories[] = $row['category'];
    $counts[] = $row['count'];
}

$alerts_query = $conn->query("SELECT p.*, u.name as student_name FROM products p 
                              JOIN users u ON p.student_id = u.user_id 
                              WHERE p.status = 'Pending' ORDER BY p.p_id DESC LIMIT 4");

$admin_name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Intelligence Terminal | AeroMart Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root[data-theme='dark'] {
            --bg: #020617; --card: #0f172a; --text: #f8fafc; --muted: #94a3b8; 
            --border: rgba(255,255,255,0.06); --accent: #fbbf24; --chart-grid: rgba(255,255,255,0.05);
        }
        :root[data-theme='light'] {
            --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --muted: #64748b; 
            --border: rgba(0,0,0,0.08); --accent: #f59e0b; --chart-grid: rgba(0,0,0,0.05);
        }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s ease; }
        .main-content { margin-left: 280px; padding: 50px; }

       
        .stat-link { text-decoration: none; color: inherit; display: block; }
        .stat-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 30px; padding: 30px; transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative; overflow: hidden; height: 100%;
        }
        .stat-card:hover { transform: translateY(-10px); border-color: var(--accent); box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .stat-card i { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.03; }

        .glass-panel {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 35px; padding: 35px; height: 100%; box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        }

        
        .alert-node {
            background: rgba(255, 255, 255, 0.02); border: 1px solid var(--border);
            border-radius: 20px; padding: 18px; margin-bottom: 12px; transition: 0.3s;
        }
        .alert-node:hover { background: rgba(251, 191, 36, 0.05); border-color: var(--accent); }
        
        .initials-avatar {
            width: 45px; height: 45px; border-radius: 15px;
            background: var(--accent); color: #000; font-weight: 800;
            display: flex; align-items: center; justify-content: center;
        }

        .pulse-red { width: 10px; height: 10px; background: #ef4444; border-radius: 50%; box-shadow: 0 0 10px #ef4444; animation: blink 1.5s infinite; }
        @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-start mb-5">
            <div>
                <h1 class="fw-800 display-5 mb-1">Intelligence Terminal<span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small uppercase tracking-widest">Master Node Status: <span class="text-success">● Verified & Operational</span></p>
            </div>
            <div class="text-end">
                <span class="badge border p-2 px-4 rounded-pill fw-800 text-warning mb-2" style="background: var(--card); border-color: var(--border) !important;">
                    <i class="bi bi-shield-lock-fill me-2"></i>ROOT: <?php echo strtoupper($admin_name); ?>
                </span>
                <div class="small fw-bold text-muted"><?php echo date('l, d M Y'); ?></div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <a href="manage_users.php" class="stat-link">
                    <div class="stat-card text-center shadow-sm">
                        <h6 class="text-muted small fw-800 uppercase tracking-tighter">Student Entities</h6>
                        <h2 class="fw-800 display-6 my-2"><?php echo $total_students; ?></h2>
                        <i class="bi bi-people-fill"></i>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="manage_listings.php" class="stat-link">
                    <div class="stat-card text-center shadow-sm">
                        <h6 class="text-muted small fw-800 uppercase tracking-tighter">Awaiting Audit</h6>
                        <h2 class="fw-800 display-6 my-2 text-warning"><?php echo $pending_count; ?></h2>
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center shadow-sm">
                    <h6 class="text-muted small fw-800 uppercase tracking-tighter">Live Node Assets</h6>
                    <h2 class="fw-800 display-6 my-2 text-info"><?php echo $live_assets; ?></h2>
                    <i class="bi bi-box-seam-fill"></i>
                </div>
            </div>
            <div class="col-md-3">
                <a href="admin_transactions.php" class="stat-link">
                    <div class="stat-card text-center shadow-sm">
                        <h6 class="text-muted small fw-800 uppercase tracking-tighter">Global Capital Flow</h6>
                        <h2 class="fw-800 display-6 my-2 text-success">₹<?php echo number_format($market_volume, 0); ?></h2>
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                </a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="glass-panel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-800 mb-0">Market Analytics Node</h5>
                        <div class="small text-muted fw-bold">By Category</div>
                    </div>
                    <div style="height: 350px;"><canvas id="inventoryChart"></canvas></div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="glass-panel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="pulse-red"></div>
                            <h5 class="fw-800 mb-0">Security Feed</h5>
                        </div>
                        <span class="badge bg-danger rounded-pill px-3 py-1 fw-800" style="font-size: 0.6rem;">REAL-TIME</span>
                    </div>

                    <div class="feed-container">
                        <?php if($alerts_query->num_rows > 0): ?>
                            <?php while($alert = $alerts_query->fetch_assoc()): ?>
                                <div class="alert-node d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="initials-avatar"><?php echo substr($alert['student_name'], 0, 2); ?></div>
                                        <div>
                                            <div class="fw-800 small"><?php echo htmlspecialchars($alert['student_name']); ?></div>
                                            <div class="text-muted" style="font-size: 0.7rem;">Uploaded: <b><?php echo htmlspecialchars($alert['title']); ?></b></div>
                                        </div>
                                    </div>
                                    <a href="manage_listings.php" class="btn btn-warning btn-sm rounded-pill fw-800 px-3 shadow-sm" style="font-size: 0.65rem;">AUDIT</a>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div class="text-center py-5 opacity-50">
                                <i class="bi bi-shield-check display-1"></i>
                                <p class="mt-3 fw-bold">All nodes are synchronized.<br>No pending threats.</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button class="btn btn-outline-warning w-100 mt-4 rounded-pill fw-800 py-3" onclick="window.location.href='manage_listings.php'">
                        OPEN FULL MODERATION HUB
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
       
        const ctx = document.getElementById('inventoryChart').getContext('2d');
        const accentColor = getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#fbbf24';
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($categories); ?>,
                datasets: [{
                    label: 'Active Listings',
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: accentColor,
                    borderRadius: 12,
                    barThickness: 35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        grid: { color: 'rgba(148, 163, 184, 0.1)' },
                        ticks: { color: '#94a3b8', font: { weight: 'bold' } } 
                    },
                    x: { 
                        grid: { display: false },
                        ticks: { color: '#94a3b8', font: { weight: 'bold' } } 
                    }
                }
            }
        });

        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>