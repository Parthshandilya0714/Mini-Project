<?php
session_start();
include('db.php');
$error = "";

// MASTER ADMIN CREDENTIALS
$master_admin_email = "admin@niet.co.in";
$master_admin_key = "NIET2026"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Data Cleaning (Trim spaces and lowercase for exact match)
    $email = mysqli_real_escape_string($conn, strtolower(trim($_POST['email'])));
    $password = $_POST['password']; // Don't trim password as spaces can be part of it
    $admin_key = trim($_POST['admin_key'] ?? ""); 

    // --- STEP 1: THE MASTER BYPASS ---
    if ($email === $master_admin_email && $admin_key === $master_admin_key) {
        $_SESSION['user_id'] = 999; 
        $_SESSION['name'] = "Master Admin";
        $_SESSION['role'] = 'admin';
        header("Location: admin_dashboard.php");
        exit();
    }

    // --- STEP 2: DATABASE AUTHENTICATION ---
    // Fetch user by email
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // 3. Password Verification Protocol
        // password_verify tabhi kaam karega jab DB mein password hashed ho
        if (password_verify($password, $user['password'])) {
            
            // Success: Initializing Session Nodes
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['erp_id'] = $user['erp_id'] ?? 'N/A';

            // Automatic Routing based on Authority
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();

        } else {
            // Diagnostic Error for Password
            $error = "Authentication Failed: The password provided does not match our records.";
        }
    } else {
        // Diagnostic Error for Email
        $error = "Access Denied: Institutional email [ $email ] is not registered.";
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Authenticate | AeroMart Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root[data-theme='dark'] { --bg: #020617; --card: rgba(15, 23, 42, 0.7); --text: #fff; --border: rgba(255,255,255,0.08); --accent: #fbbf24; }
        :root[data-theme='light'] { --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --border: rgba(0,0,0,0.1); --accent: #f59e0b; }
        body { background: radial-gradient(circle at top right, var(--bg), #000); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text); transition: 0.4s; padding: 20px; }
        .login-card { background: var(--card); backdrop-filter: blur(30px); border: 1px solid var(--border); border-radius: 40px; padding: 50px; width: 100%; max-width: 480px; box-shadow: 0 40px 100px rgba(0, 0, 0, 0.4); }
        .form-control { background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border); color: var(--text); border-radius: 16px; padding: 15px 20px; }
        .form-control:focus { border-color: var(--accent); background: rgba(255,255,255,0.05); color: var(--text); box-shadow: none; }
        .btn-premium { background: var(--accent); color: #000; font-weight: 800; border-radius: 50px; padding: 16px; border: none; transition: 0.3s; text-transform: uppercase; letter-spacing: 1px; }
        .btn-premium:hover { background: #f59e0b; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(251, 191, 36, 0.3); }
        #admin-key-section { display: none; animation: slideDown 0.4s ease; }
        @keyframes slideDown { from { height: 0; opacity: 0; } to { height: 80px; opacity: 1; } }
        .theme-float { position: fixed; top: 30px; right: 30px; cursor: pointer; padding: 12px; background: var(--card); border: 1px solid var(--border); border-radius: 15px; color: var(--accent); }
    </style>
</head>
<body>

    <div class="theme-float" onclick="toggleAuthTheme()">
        <i id="auth-theme-icon" class="bi bi-moon-stars-fill fs-5"></i>
    </div>

    <div class="login-card shadow-lg">
        <div class="text-center mb-5">
            <h1 class="fw-800">AeroMart<span class="text-warning">.</span></h1>
            <p class="text-muted small fw-bold text-uppercase tracking-widest">Institutional Access Terminal</p>
        </div>

        <?php if($error): ?>
            <div class="alert alert-danger border-0 rounded-4 py-3 small text-center mb-4 shadow-sm">
                <i class="bi bi-shield-lock-fill me-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted text-uppercase">Institutional Email</label>
                <input type="email" name="email" id="emailInput" class="form-control" placeholder="username@niet.co.in" required oninput="toggleAdminKey()">
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold text-muted text-uppercase">Access Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <div class="mb-4" id="admin-key-section">
                <label class="form-label small fw-bold text-warning text-uppercase">
                    <i class="bi bi-shield-shaded me-1"></i> Admin Security Key
                </label>
                <input type="text" name="admin_key" class="form-control border-warning" placeholder="Enter System Key">
            </div>

            <button type="submit" class="btn btn-premium w-100 shadow mt-2">Authenticate Access</button>
            
            <div class="text-center mt-4">
                <p class="small text-muted">New student? <a href="register.php" class="text-warning fw-bold text-decoration-none">Initialize Node</a></p>
            </div>
        </form>
    </div>

    <script>
        function toggleAdminKey() {
            const email = document.getElementById('emailInput').value.toLowerCase().trim();
            const adminField = document.getElementById('admin-key-section');
            adminField.style.display = (email === "admin@niet.co.in") ? "block" : "none";
        }

        function toggleAuthTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('auth-theme-icon');
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('theme', next);
            icon.classList.replace(next === 'light' ? 'bi-moon-stars-fill' : 'bi-sun-fill', next === 'light' ? 'bi-sun-fill' : 'bi-moon-stars-fill');
        }

        window.onload = () => {
            const saved = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', saved);
            if(saved === 'light') document.getElementById('auth-theme-icon').classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
            toggleAdminKey();
        };
    </script>
</body>
</html>