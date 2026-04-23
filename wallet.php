<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];

// Fetch Current Institutional Liquidity
$wallet_query = $conn->query("SELECT wallet_balance, name FROM users WHERE user_id = $u_id");
$user_data = $wallet_query->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>AeroWallet | Institutional Liquidity</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root[data-theme='dark'] { --bg: #020617; --card: #0f172a; --text: #f8fafc; --border: rgba(255,255,255,0.06); --accent: #fbbf24; }
        :root[data-theme='light'] { --bg: #f8fafc; --card: #ffffff; --text: #0f172a; --border: rgba(0,0,0,0.08); --accent: #f59e0b; }

        body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', sans-serif; transition: 0.3s; }
        .main-content { margin-left: 280px; padding: 50px; }

        /* Liquid Card Header */
        .wallet-hero {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #000; border-radius: 40px; padding: 50px; position: relative; overflow: hidden;
        }
        .wallet-hero::after { content: 'AEROMART'; position: absolute; right: -20px; bottom: -20px; font-size: 8rem; font-weight: 900; opacity: 0.05; }

        /* Payment Method Tabs */
        .payment-node {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 30px; padding: 35px; margin-top: 40px;
        }
        .method-card {
            border: 2px solid var(--border); border-radius: 20px; padding: 20px;
            cursor: pointer; transition: 0.3s; text-align: center; height: 100%;
        }
        .method-card:hover, .method-card.active { border-color: var(--accent); background: rgba(251, 191, 36, 0.05); }
        
        .input-recharge {
            background: rgba(255,255,255,0.02); border: 1px solid var(--border);
            color: var(--text); border-radius: 15px; padding: 15px; font-size: 1.5rem; font-weight: 800; text-align: center;
        }

        .qr-mockup { background: white; padding: 15px; border-radius: 20px; display: inline-block; }
    </style>
</head>
<body>

    <?php include('sidebar.php'); ?>

    <div class="main-content">
        <div class="container" style="max-width: 900px;">
            <header class="mb-5">
                <h1 class="fw-800 display-5">AeroWallet Terminal<span class="text-warning">.</span></h1>
                <p class="text-muted fw-bold small uppercase tracking-widest">Financial Node Status: <span class="text-success">Active Protocol</span></p>
            </header>

            <div class="wallet-hero shadow-lg">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h6 class="fw-800 text-uppercase mb-2 opacity-75">Available Liquidity</h6>
                        <h1 class="display-3 fw-900 mb-0">₹<?php echo number_format($user_data['wallet_balance'], 2); ?></h1>
                        <p class="mt-3 fw-bold small"><i class="bi bi-shield-lock-fill"></i> Secured by AeroMart Encryption Node</p>
                    </div>
                    <div class="col-md-5 text-end">
                        <i class="bi bi-wallet2 display-1 opacity-25"></i>
                    </div>
                </div>
            </div>

            <div class="payment-node shadow-lg">
                <h4 class="fw-800 mb-4">Initialize Fund Transfer</h4>
                
                <form action="process_recharge.php" method="POST">
                    <div class="mb-5 text-center">
                        <label class="small fw-800 text-muted uppercase mb-3 d-block">Input Amount (₹)</label>
                        <input type="number" name="amount" class="input-recharge w-50" placeholder="0.00" required min="10">
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="method-card active" onclick="selectMethod('upi')">
                                <i class="bi bi-qr-code-scan fs-1 text-warning"></i>
                                <h6 class="fw-800 mt-2 mb-0">UPI Protocol</h6>
                                <small class="text-muted">GPay, PhonePe, Paytm</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="method-card" onclick="selectMethod('card')">
                                <i class="bi bi-credit-card-2-front fs-1 text-warning"></i>
                                <h6 class="fw-800 mt-2 mb-0">Debit/Credit</h6>
                                <small class="text-muted">Visa, Master, RuPay</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="method-card" onclick="selectMethod('bank')">
                                <i class="bi bi-bank fs-1 text-warning"></i>
                                <h6 class="fw-800 mt-2 mb-0">Institutional Net</h6>
                                <small class="text-muted">Campus Banking</small>
                            </div>
                        </div>
                    </div>

                    <div id="upi-section" class="mt-5 text-center">
                        <div class="qr-mockup mb-3 shadow">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=AeroMart_Payment" alt="Simulated QR">
                        </div>
                        <p class="text-muted small fw-bold">Scan the Institutional QR to authorize peer-to-peer transfer.</p>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-3 rounded-pill fw-800 mt-5 shadow-lg">
                        AUTHORIZE PROTOCOL & RECHARGE
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function selectMethod(method) {
            document.querySelectorAll('.method-card').forEach(c => c.classList.remove('active'));
            event.currentTarget.classList.add('active');
        }

        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };
    </script>
</body>
</html>