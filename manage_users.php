<?php
session_start();
include('db.php');

// Security Protocol: Administrative Access Only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
}

// Fetch all registered student nodes
$query = "SELECT * FROM users WHERE role = 'student' ORDER BY user_id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Node Registry | AeroMart Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        /* --- Platinum Theme Engine --- */
        :root[data-theme='dark'] {
            --bg: #030712; --card: #111827; --text: #f9fafb; --muted: #94a3b8; 
            --border: rgba(255,255,255,0.06); --accent: #fbbf24; --pill-bg: rgba(255,255,255,0.05);
        }
        :root[data-theme='light'] {
            --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --muted: #64748b; 
            --border: rgba(0,0,0,0.1); --accent: #f59e0b; --pill-bg: #f1f5f9;
        }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s ease; }
        .main-content { margin-left: 280px; padding: 60px; }

        /* Terminal Search & Export Bar */
        .terminal-controls {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 24px; padding: 20px 30px; margin-bottom: 30px;
        }
        .search-input {
            background: var(--pill-bg); border: 1px solid var(--border);
            color: var(--text); border-radius: 12px; padding: 10px 20px; width: 100%;
        }
        .search-input:focus { border-color: var(--accent); box-shadow: none; outline: none; }

        /* Registry Table Styling */
        .registry-card {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 32px; padding: 35px; overflow: hidden;
        }
        .table { color: var(--text) !important; border-color: var(--border) !important; vertical-align: middle; }
        .table thead th { 
            font-weight: 800; font-size: 0.75rem; color: var(--accent); 
            text-transform: uppercase; letter-spacing: 1.5px; border-bottom: 2px solid var(--border);
            padding: 15px; background: transparent !important;
        }
        .table tbody td { padding: 25px 15px; border-bottom: 1px solid var(--border); background: transparent !important; }

        .branch-pill {
            background: var(--pill-bg) !important; color: var(--text) !important;
            border: 1px solid var(--border) !important; padding: 6px 14px;
            border-radius: 10px; font-size: 0.7rem; font-weight: 700;
        }

        .btn-export {
            background: var(--accent); color: #000; font-weight: 800;
            border-radius: 50px; border: none; padding: 10px 25px; transition: 0.3s;
        }
        .btn-export:hover { transform: scale(1.05); background: #f59e0b; }

        .avatar-node {
            width: 45px; height: 45px; background: rgba(251, 191, 36, 0.1);
            color: var(--accent); border-radius: 14px; 
            display: flex; align-items: center; justify-content: center; font-weight: 800;
        }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h1 class="fw-800 display-6 mb-1">Registry Terminal<span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small text-uppercase tracking-widest">Active Institutional Node Management</p>
            </div>
            <div class="badge bg-warning text-dark p-2 px-4 rounded-pill fw-800 shadow-sm">
                TOTAL NODES: <?php echo $result->num_rows; ?>
            </div>
        </div>

        <div class="terminal-controls shadow-sm d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3 w-50">
                <i class="bi bi-search text-muted"></i>
                <input type="text" id="nodeSearch" class="form-control search-input" placeholder="Filter by Name, ERP, or Branch...">
            </div>
            <button class="btn btn-export shadow-sm" onclick="exportToCSV()">
                <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i>Export Registry (CSV)
            </button>
        </div>

        <div class="registry-card shadow-lg">
            <div class="table-responsive">
                <table class="table" id="registryTable">
                    <thead>
                        <tr>
                            <th>Student Entity</th>
                            <th>Identity Credentials</th>
                            <th class="text-center">Academic Branch</th>
                            <th>Operational Logs</th>
                            <th class="text-end">Command</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar-node"><?php echo strtoupper(substr($row['name'], 0, 1)); ?></div>
                                    <div>
                                        <div class="fw-bold fs-6"><?php echo $row['name']; ?></div>
                                        <span class="badge bg-success text-white py-1 px-2" style="font-size:0.55rem">NODE ACTIVE</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-800 text-warning" style="font-size: 0.8rem;"><?php echo $row['erp_id']; ?></div>
                                <div class="text-muted small"><?php echo $row['email']; ?></div>
                            </td>
                            <td class="text-center">
                                <span class="branch-pill"><?php echo strtoupper($row['branch']); ?></span>
                            </td>
                            <td>
                                <div class="small text-muted fw-bold">YEAR: <?php echo strtoupper($row['year']); ?></div>
                                <div class="text-muted" style="font-size: 0.65rem;">Last Sync: 30 Mar 2026</div>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Manage
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-dark rounded-4 shadow-lg border-0 py-2">
                                        <li><a class="dropdown-item py-2" href="#"><i class="bi bi-shield-shaded me-2"></i> Verify Account</a></li>
                                        <li><hr class="dropdown-divider opacity-10"></li>
                                        <li><a class="dropdown-item py-2 text-danger" href="user_action.php?id=<?php echo $row['user_id']; ?>&do=delete" onclick="return confirm('Confirm terminal node termination?')">
                                            <i class="bi bi-trash-fill me-2"></i> Terminate Node
                                        </a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Live Terminal Filter
        document.getElementById('nodeSearch').addEventListener('keyup', function() {
            let filter = this.value.toUpperCase();
            let rows = document.querySelector("#registryTable tbody").rows;
            for (let i = 0; i < rows.length; i++) {
                let text = rows[i].innerText.toUpperCase();
                rows[i].style.display = text.indexOf(filter) > -1 ? "" : "none";
            }
        });

        // Professional CSV Converter Protocol
        function exportToCSV() {
            let table = document.getElementById("registryTable");
            let rows = Array.from(table.querySelectorAll("tr"));
            
            let csvData = rows.map(row => {
                let cols = Array.from(row.querySelectorAll("td, th"));
                // Clean data: replace line breaks with spaces and remove commas
                return cols.map(c => c.innerText.trim().replace(/\n/g, " ").replace(/,/g, "")).join(",");
            }).join("\n");

            let blob = new Blob([csvData], { type: 'text/csv;charset=utf-8;' });
            let link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.setAttribute("download", "AeroMart_Node_Registry_<?php echo date('Y-m-d'); ?>.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Universal Theme Restore
        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>