<?php
session_start();
include('db.php');


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php"); exit();
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$type_filter = isset($_GET['type']) ? $_GET['type'] : '';

$total_volume = $conn->query("SELECT SUM(amount) as total FROM transactions")->fetch_assoc()['total'] ?? 0;
$recharge_count = $conn->query("SELECT COUNT(*) as count FROM transactions WHERE t_type = 'Recharge'")->fetch_assoc()['count'];
$purchase_count = $conn->query("SELECT COUNT(*) as count FROM transactions WHERE t_type = 'Purchase'")->fetch_assoc()['count'];

$query = "SELECT t.*, 
          u1.name as s_name, u1.erp_id as s_erp,
          u2.name as r_name, u2.erp_id as r_erp,
          p.title as p_title
          FROM transactions t
          LEFT JOIN users u1 ON t.sender_id = u1.user_id
          LEFT JOIN users u2 ON t.receiver_id = u2.user_id
          LEFT JOIN products p ON t.p_id = p.p_id
          WHERE (u1.name LIKE '%$search%' OR u2.name LIKE '%$search%' OR u1.erp_id LIKE '%$search%' OR u2.erp_id LIKE '%$search%')";

if ($type_filter) { $query .= " AND t.t_type = '$type_filter'"; }
$query .= " ORDER BY t.timestamp DESC";
$logs = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Financial Ledger | Master Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root[data-theme='dark'] { --bg: #020617; --card: #0f172a; --text: #f8fafc; --border: rgba(255,255,255,0.06); --accent: #fbbf24; }
        :root[data-theme='light'] { --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --border: rgba(0,0,0,0.08); --accent: #f59e0b; }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s ease; }
        .main-content { margin-left: 280px; padding: 50px; }

        .stat-node {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 30px; padding: 30px; position: relative; overflow: hidden;
        }
        .stat-node i { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.03; }

        .search-terminal {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 20px; padding: 20px; margin-bottom: 30px;
        }
        .form-control, .form-select {
            background: rgba(255,255,255,0.02); border: 1px solid var(--border);
            color: var(--text); border-radius: 12px; padding: 12px;
        }
        .form-control:focus { background: rgba(255,255,255,0.05); color: var(--text); border-color: var(--accent); box-shadow: none; }
        .ledger-panel { background: var(--card); border: 1px solid var(--border); border-radius: 40px; padding: 40px; }
        .table { color: var(--text) !important; vertical-align: middle; border-color: var(--border); }
        .table thead th { font-size: 0.7rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 1.5px; border: none; padding-bottom: 25px; }
        
        .t-pill { font-size: 0.65rem; font-weight: 800; padding: 6px 14px; border-radius: 50px; text-transform: uppercase; }
        .type-Purchase { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
        .type-Recharge { background: rgba(16, 185, 129, 0.1); color: #10b981; }
        
        .amount-node { font-weight: 800; font-size: 1.1rem; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <header class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-800 display-5 mb-1">Financial Ledger<span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small uppercase tracking-widest">Global Node Audit Hub | Real-time Stream</p>
            </div>
            <button class="btn btn-outline-warning rounded-pill px-4 fw-800" onclick="window.print()">
                <i class="bi bi-printer-fill me-2"></i> EXPORT AUDIT
            </button>
        </header>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-node">
                    <span class="small fw-800 text-muted uppercase">Global Trade Volume</span>
                    <h2 class="fw-800 text-warning mt-2">₹<?php echo number_format($total_volume, 2); ?></h2>
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-node">
                    <span class="small fw-800 text-muted uppercase">Successful Deals</span>
                    <h2 class="fw-800 mt-2"><?php echo $purchase_count; ?></h2>
                    <i class="bi bi-cart-check-fill"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-node">
                    <span class="small fw-800 text-muted uppercase">Node Recharges</span>
                    <h2 class="fw-800 text-success mt-2"><?php echo $recharge_count; ?></h2>
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
            </div>
        </div>

        <form class="search-terminal shadow-sm d-flex gap-3 align-items-center">
            <div class="flex-grow-1">
                <input type="text" name="search" class="form-control" placeholder="Search by Student Name or ERP ID..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div style="width: 200px;">
                <select name="type" class="form-select">
                    <option value="">All Protocols</option>
                    <option value="Purchase" <?php if($type_filter=='Purchase') echo 'selected'; ?>>Purchases Only</option>
                    <option value="Recharge" <?php if($type_filter=='Recharge') echo 'selected'; ?>>Recharges Only</option>
                </select>
            </div>
            <button type="submit" class="btn btn-warning rounded-3 px-4 fw-800 py-2">AUDIT</button>
            <?php if($search || $type_filter): ?>
                <a href="admin_transactions.php" class="btn btn-outline-secondary rounded-3 px-3 py-2"><i class="bi bi-x-lg"></i></a>
            <?php endif; ?>
        </form>

        <div class="ledger-panel shadow-lg">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>TIMESTAMP</th>
                            <th>TRANSACTION ENTITIES</th>
                            <th>TYPE</th>
                            <th>ASSET NODE</th>
                            <th class="text-end">VALUATION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($logs->num_rows > 0): ?>
                            <?php while($row = $logs->fetch_assoc()): ?>
                            <tr class="border-bottom border-secondary border-opacity-10">
                                <td class="small opacity-50 fw-bold">
                                    <?php echo date('d M Y', strtotime($row['timestamp'])); ?><br>
                                    <span class="text-muted"><?php echo date('H:i:s', strtotime($row['timestamp'])); ?></span>
                                </td>
                                <td>
                                    <div class="fw-800">
                                        <?php if(!$row['sender_id']): ?>
                                            <span class="text-success">SYSTEM NODE</span>
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($row['s_name']); ?>
                                        <?php endif; ?>
                                        <i class="bi bi-arrow-right mx-2 text-warning"></i>
                                        <?php echo htmlspecialchars($row['r_name']); ?>
                                    </div>
                                    <div class="small text-muted" style="font-size: 0.65rem;">
                                        ERP: <?php echo $row['s_erp'] ?? 'SYSTEM'; ?> → <?php echo $row['r_erp']; ?>
                                    </div>
                                </td>
                                <td><span class="t-pill type-<?php echo $row['t_type']; ?>"><?php echo $row['t_type']; ?></span></td>
                                <td class="small fw-bold text-muted"><?php echo $row['p_title'] ?? 'Balance Sync'; ?></td>
                                <td class="text-end amount-node <?php echo ($row['t_type']=='Recharge')?'text-success':'text-warning'; ?>">
                                    ₹<?php echo number_format($row['amount'], 2); ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 opacity-50">
                                    <i class="bi bi-shield-slash display-4 mb-3 d-block"></i>
                                    <h5 class="fw-800">No matching transaction protocols found.</h5>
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