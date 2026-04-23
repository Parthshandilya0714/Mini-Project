<?php
include('db.php');
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, strtolower(trim($_POST['email'])));
    $password = $_POST['password'];
    $erp_id = mysqli_real_escape_string($conn, $_POST['erp_id']);
    $branch = mysqli_real_escape_string($conn, $_POST['branch']);
    $year = mysqli_real_escape_string($conn, $_POST['year']);

    if (!str_ends_with($email, "@niet.co.in")) {
        $message = "<div class='alert alert-danger border-0 rounded-4 shadow-sm small text-center'><i class='bi bi-exclamation-triangle me-2'></i>Institutional Email Required (@niet.co.in)</div>";
    } else {
        $check = $conn->query("SELECT email FROM users WHERE email = '$email'");
        if ($check->num_rows > 0) {
            $message = "<div class='alert alert-warning border-0 rounded-4 shadow-sm small text-center'>Node already exists. <a href='login.php' class='fw-bold text-dark'>Login</a></div>";
        } else {
            $hashed_pass = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO users (name, email, password, erp_id, branch, year, role) 
                    VALUES ('$name', '$email', '$hashed_pass', '$erp_id', '$branch', '$year', 'student')";
            
            if ($conn->query($sql)) {
                $message = "<div class='alert alert-success border-0 rounded-4 shadow-sm small text-center'><i class='bi bi-check-circle me-2'></i>Node Secured! <a href='login.php' class='fw-bold text-dark'>Authenticate Now</a></div>";
            } else {
                $message = "<div class='alert alert-danger small text-center'>System Error: " . $conn->error . "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Registry | AeroMart Institutional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root[data-theme='dark'] { --bg: #020617; --card: rgba(15, 23, 42, 0.7); --text: #fff; --border: rgba(255,255,255,0.08); }
        :root[data-theme='light'] { --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --border: rgba(0,0,0,0.1); }

        body { 
            background: radial-gradient(circle at top right, var(--bg), #000); 
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            font-family: 'Plus Jakarta Sans', sans-serif; color: var(--text); transition: 0.4s; padding: 20px 0;
        }

        .signup-card {
            background: var(--card); backdrop-filter: blur(30px);
            border: 1px solid var(--border); border-radius: 40px;
            padding: 50px; width: 100%; max-width: 550px;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.4);
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.03); border: 1px solid var(--border);
            color: var(--text); border-radius: 16px; padding: 12px 18px; transition: 0.3s;
        }
        .form-control:focus, .form-select:focus { 
            background: rgba(255, 255, 255, 0.05); border-color: #fbbf24; color: var(--text); box-shadow: none; 
        }

        .btn-register {
            background: #fbbf24; color: #000; font-weight: 800;
            border-radius: 50px; padding: 16px; border: none; transition: 0.3s;
            text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-register:hover { background: #f59e0b; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(251, 191, 36, 0.3); }

        .form-label { font-weight: 700; font-size: 0.75rem; color: #94a3b8; margin-left: 5px; text-transform: uppercase; }
        .text-warning { color: #fbbf24 !important; }
    </style>
</head>
<body>

    <div class="signup-card shadow-lg">
        <div class="text-center mb-4">
            <h1 class="fw-800 display-6 mb-1">AeroMart<span class="text-warning">.</span></h1>
            <p class="text-muted small fw-bold tracking-widest text-uppercase">Institutional Node Registration</p>
        </div>

        <?php echo $message; ?>

        <form action="register.php" method="POST" class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Full Identity Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Institutional Email</label>
                <input type="email" name="email" class="form-control" placeholder="name@niet.co.in" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Campus ERP ID</label>
                <input type="text" name="erp_id" class="form-control" placeholder="23010XXX" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Academic Branch</label>
                <select name="branch" class="form-select" required>
                    <option value="" disabled selected>Select Branch</option>
                    <option value="CSE">CSE</option>
                    <option value="CSE(AI)">CSE (AI)</option>
                    <option value="CSE(AIML)">CSE (AI & ML)</option>
                    <option value="CSE(DS)">CSE (Data Science)</option>
                    <option value="IT">IT</option>
                    <option value="CS">CS</option>
                    <option value="ECE">ECE</option>
                    <option value="ME">Mechanical</option>
                    <option value="M.TECH(INT)">M.Tech (Integrated)</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Enrollment Year</label>
                <select name="year" class="form-select" required>
                    <option value="1st">1st Year</option>
                    <option value="2nd">2nd Year</option>
                    <option value="3rd">3rd Year</option>
                    <option value="4th">4th Year</option>
                </select>
            </div>

            <div class="col-md-12">
                <label class="form-label">Security Access Password</label>
                <input type="password" name="password" class="form-control" placeholder="Create a secure password" required>
            </div>

            <div class="col-md-12 mt-4">
                <button type="submit" class="btn btn-register w-100 shadow">Initialize Node</button>
            </div>

            <div class="text-center mt-4">
                <p class="small text-muted">Existing node? <a href="login.php" class="text-warning fw-bold text-decoration-none">Authenticate Hub</a></p>
            </div>
        </form>
    </div>

    <script>
        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>