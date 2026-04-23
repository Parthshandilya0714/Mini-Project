<?php
session_start();
// Security Protocol: Destroying institutional session nodes
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Securing Node | AeroMart</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        /* --- Platinum Theme Engine --- */
        :root[data-theme='dark'] {
            --bg: #020617; --card: rgba(15, 23, 42, 0.7); --text: #ffffff;
            --accent: #fbbf24; --border: rgba(255, 255, 255, 0.08);
        }
        :root[data-theme='light'] {
            --bg: #f8fafc; --card: rgba(255, 255, 255, 0.9); --text: #0f172a;
            --accent: #f59e0b; --border: rgba(0, 0, 0, 0.1);
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: 0.4s;
        }

        /* Terminal Logout Card */
        .logout-terminal {
            background: var(--card);
            backdrop-filter: blur(25px);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 60px;
            width: 100%;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 40px 100px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Security Animation */
        .shield-pulse {
            font-size: 4rem;
            color: var(--accent);
            margin-bottom: 30px;
            display: inline-block;
            animation: pulseShield 2s infinite ease-in-out;
        }

        @keyframes pulseShield {
            0% { transform: scale(1); filter: drop-shadow(0 0 0px var(--accent)); }
            50% { transform: scale(1.1); filter: drop-shadow(0 0 20px var(--accent)); }
            100% { transform: scale(1); filter: drop-shadow(0 0 0px var(--accent)); }
        }

        .status-log {
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.8rem;
            color: var(--accent);
            opacity: 0.7;
            margin-top: 20px;
            letter-spacing: 1px;
            height: 20px;
        }

        /* Institutional Progress Bar */
        .progress-node {
            height: 4px;
            background: var(--border);
            border-radius: 10px;
            margin-top: 40px;
            overflow: hidden;
            position: relative;
        }
        .progress-node::after {
            content: '';
            position: absolute;
            left: 0; top: 0; height: 100%; width: 0%;
            background: var(--accent);
            border-radius: 10px;
            animation: loadProgress 3s forwards linear;
        }

        @keyframes loadProgress {
            0% { width: 0%; }
            100% { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="logout-terminal">
        <div class="shield-pulse">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        
        <h2 class="fw-800 mb-2">Securing Node<span class="text-warning">.</span></h2>
        <p class="text-muted small fw-bold tracking-widest text-uppercase">Institutional Disconnection Protocol</p>
        
        <div class="progress-node"></div>
        
        <div class="status-log" id="terminal-log">
            > Initializing terminal shutdown...
        </div>
    </div>

    <script>
        // High-End Simulated Terminal Logs
        const logs = [
            "> Clearing active session tokens...",
            "> Encrypting institutional data nodes...",
            "> Disconnecting from NIET campus network...",
            "> Disconnection successful. Node secured."
        ];
        
        let logIndex = 0;
        const logElement = document.getElementById('terminal-log');
        
        const logInterval = setInterval(() => {
            if (logIndex < logs.length) {
                logElement.innerText = logs[logIndex];
                logIndex++;
            } else {
                clearInterval(logInterval);
            }
        }, 700);

        // Sync with Dashboard Theme Setting
        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        };

        // Redirect to Landing Page after 3.2 seconds
        setTimeout(() => {
            window.location.href = "index.php";
        }, 3200);
    </script>
</body>
</html>