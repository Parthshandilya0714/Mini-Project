<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AeroMart Platinum | NIET's Institutional Economy Protocol</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&family=Inter:wght@400;700;800&family=Space+Mono&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <style>
        :root {
            --accent: #fbbf24;
            --accent-glow: rgba(251, 191, 36, 0.15);
        }

        :root[data-theme='dark'] {
            --bg: #020202;
            --navbar: rgba(2, 2, 2, 0.85);
            --card: rgba(15, 23, 42, 0.5);
            --text-main: #ffffff;
            --text-muted: #888899;
            --border: rgba(255, 255, 255, 0.08);
        }

        :root[data-theme='light'] {
            --bg: #fdfdfd;
            --navbar: rgba(253, 253, 253, 0.85);
            --card: rgba(255, 255, 255, 0.8);
            --text-main: #000000;
            --text-muted: #666677;
            --border: rgba(0, 0, 0, 0.06);
        }

        body {
            background-color: var(--bg);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.4s ease;
            overflow-x: hidden;
        }

        /* --- 1. Realistic Light Theme Splash Screen --- */
        #splash-screen {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: #ffffff; /* Light Theme Splash */
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s;
        }
        .splash-loader-hub {
            text-align: center;
        }
        .splash-logo {
            font-size: 5.5rem; font-weight: 900; letter-spacing: -5px;
            color: #111; margin-bottom: 20px;
            animation: splashEntrance 1.2s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }
        .splash-terminal {
            font-family: 'Space Mono', monospace; font-size: 0.85rem;
            color: #666; letter-spacing: 3px; text-transform: uppercase;
        }
        .cursor { animation: blink 0.8s infinite; color: #fbbf24; }
        @keyframes blink { 50% { opacity: 0; } }

        /* --- 2. Side Marginal Moving Tickers (Unique) --- */
        .marginal-ticker {
            position: fixed; top: 0; height: 100%; width: 40px;
            display: flex; flex-direction: column; align-items: center; justify-content: space-around;
            z-index: 1000; pointer-events: none; opacity: 0.2;
            font-family: 'Space Mono', monospace; font-size: 0.65rem;
            text-transform: uppercase; color: var(--accent);
            writing-mode: vertical-rl;
        }
        .ticker-left { left: 10px; border-right: 1px solid var(--border); }
        .ticker-right { right: 10px; border-left: 1px solid var(--border); transform: rotate(180deg); }
        
        .moving-text {
            animation: tickerMove 15s linear infinite;
        }
        @keyframes tickerMove {
            0% { transform: translateY(100%); }
            100% { transform: translateY(-100%); }
        }

        /* --- Elite Navbar --- */
        .navbar {
            backdrop-filter: blur(25px);
            background: var(--navbar);
            border-bottom: 1px solid var(--border);
            padding: 24px 0;
            z-index: 1050;
        }

        /* --- Hero Section & Spatial UI --- */
        .hero-section {
            padding: 240px 0 150px;
            position: relative;
            background: radial-gradient(circle at 75% 30%, var(--accent-glow), transparent 45%);
        }

        .hero-title {
            font-size: clamp(3.5rem, 8vw, 6.2rem);
            font-weight: 900; line-height: 0.9; letter-spacing: -5px;
            margin-bottom: 40px;
        }

        .text-gradient {
            background: linear-gradient(135deg, #fbbf24 0%, #ff8c00 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        /* --- 3. VeraEaty Style Moving Spatial Terminal --- */
        .spatial-node-wrap {
            position: relative; perspective: 1800px;
            height: 600px;
        }

        .terminal-layer {
            position: absolute; border-radius: 35px;
            backdrop-filter: blur(25px); border: 1px solid var(--border);
            transition: 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            animation: floatNode 6s ease-in-out infinite; /* Moving state */
        }

        /* Core Hub (The Base) */
        .layer-core {
            width: 320px; height: 620px; background: #000;
            z-index: 1; transform: rotateY(-25deg) rotateX(15deg);
            border: 12px solid #111; box-shadow: 0 60px 120px rgba(0,0,0,0.5);
        }

        /* Floating Live Price Node */
        .layer-price {
            width: 240px; height: 180px; background: var(--card);
            top: 40px; left: -100px; z-index: 2;
            transform: translateZ(140px) rotateY(-25deg);
            padding: 25px; animation-delay: -2s;
        }

        /* Floating Activity Signal */
        .layer-activity {
            width: 270px; height: 140px; background: rgba(251, 191, 36, 0.1);
            bottom: 100px; right: -70px; z-index: 3;
            transform: translateZ(220px) rotateY(-25deg);
            padding: 20px; border-color: var(--accent); animation-delay: -4s;
        }

        @keyframes floatNode {
            0%, 100% { transform: translateY(0) translateZ(140px) rotateY(-25deg); }
            50% { transform: translateY(-25px) translateZ(160px) rotateY(-20deg); }
        }

        /* Action Buttons */
        .btn-platinum {
            background: var(--accent); color: #000;
            font-weight: 800; padding: 22px 60px;
            border-radius: 100px; border: none;
            box-shadow: 0 20px 40px rgba(251, 191, 36, 0.3);
            transition: 0.3s;
        }
        .btn-platinum:hover { transform: translateY(-5px) scale(1.05); background: #ffffff; }

        .bento-item {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 40px; padding: 50px;
            transition: 0.5s ease;
        }
        .bento-item:hover { transform: translateY(-10px); border-color: var(--accent); }

    </style>
</head>
<body>

    <div id="splash-screen">
        <div class="splash-loader-hub">
            <div class="splash-logo">AeroMart<span style="color: #888;">.</span></div>
            <div class="splash-terminal">Verifying Institutional Node <span class="cursor">█</span></div>
        </div>
    </div>

    <div class="marginal-ticker ticker-left">
        <div class="moving-text">Protocol: Verified // NIET-CSE-AI Node // AES-256 Active // ERP Loop Sync</div>
    </div>
    <div class="marginal-ticker ticker-right">
        <div class="moving-text">Signal Hub: Online // 1.2K+ Peers // pID-Registry v4 // AJAX Signaling</div>
    </div>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand fw-800" href="#">AeroMart Platinum<span class="text-warning">.</span></a>
            <div class="ms-auto d-flex align-items-center gap-4">
                <div class="theme-toggle" onclick="toggleMainTheme()" style="cursor: pointer; color: var(--accent);">
                    <i id="main-theme-icon" class="bi bi-moon-stars-fill"></i>
                </div>
                <a href="login.php" class="nav-link fw-700 d-none d-md-block" style="color: var(--text-main);">Login</a>
                <a href="register.php" class="btn btn-warning rounded-pill px-4 fw-800">Establish Node</a>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="d-flex align-items-center gap-3 mb-5">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">NIET EXCLUSIVE NETWORK</span>
                        <div class="bg-success rounded-circle" style="width: 10px; height: 10px; box-shadow: 0 0 15px #198754; animation: pulse 2s infinite;"></div>
                        <span class="small fw-900 opacity-75">1,248 Nodes Verified</span>
                    </div>
                    <h1 class="hero-title">
                        Engineered for <br>
                        <span class="text-gradient">Internal Economy.</span>
                    </h1>
                    <p class="lead text-muted mb-5 fs-3 fw-600" style="max-width: 680px; line-height: 1.3;">
                        NIET's premier institutional node for peer-to-peer asset exchange. 
                        Verify, trade, and scale academic resources within 
                        a secured institutional loop.
                    </p>
                    
                    <div class="d-flex flex-wrap gap-3">
                        <a href="register.php" class="btn btn-platinum">Establish Node <i class="bi bi-plus-circle-fill ms-2"></i></a>
                        <a href="#protocol" class="btn btn-outline-secondary rounded-pill px-5 py-3 fw-800">View Protocol</a>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block" data-aos="zoom-in" data-aos-delay="200">
                    <div class="spatial-node-wrap">
                        <div class="terminal-layer layer-core" style="animation: none;">
                            <div class="p-5 mt-5 text-center">
                                <i class="bi bi-cpu text-warning display-3"></i>
                                <h5 class="fw-900 mt-4 text-white">Node v4.0</h5>
                                <div class="mt-5 p-3 bg-white bg-opacity-5 rounded-4 border border-white border-opacity-10 text-start">
                                    <div class="small opacity-50 fw-bold">Encryption Status</div>
                                    <div class="fw-800 text-warning">AES-256 Active</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="terminal-layer layer-price shadow-lg">
                            <p class="small text-muted mb-3 fw-bold">Institutional Analytics</p>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="small fw-800 text-white">Market Vol.</span>
                                <span class="small text-warning">₹450K+</span>
                            </div>
                            <div class="progress" style="height: 6px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                                <div class="progress-bar bg-warning" style="width: 82%;"></div>
                            </div>
                            <p class="mt-4 small opacity-50 fw-bold">Node ID: NIET_AI_01</p>
                        </div>

                        <div class="terminal-layer layer-activity shadow-lg">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-patch-check-fill text-success"></i>
                                <span class="small fw-800 text-white">Live Trade Signal</span>
                            </div>
                            <p class="small mb-1"><strong>Parth Shandilya</strong> listed:</p>
                            <p class="small text-warning fw-900 mb-0">Drafter v2 (Verified)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="protocol" class="container py-5 mb-5">
        <div class="row g-4">
            <div class="col-lg-4" data-aos="fade-up">
                <div class="bento-item h-100">
                    <div class="mb-4 text-warning display-6"><i class="bi bi-shield-lock-fill"></i></div>
                    <h4 class="fw-900">Domain Locked</h4>
                    <p class="text-muted small fw-600">Strict @niet.co.in authentication ensures that ONLY verified campus nodes can access the registry.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="bento-item h-100">
                    <div class="mb-4 text-warning display-6"><i class="bi bi-robot"></i></div>
                    <h4 class="fw-900">Smart Pricing AI</h4>
                    <p class="text-muted small fw-600">Our pricing engine uses historical valuation data to suggest fair market rates based on asset condition.</p>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="bento-item h-100">
                    <div class="mb-4 text-warning display-6"><i class="bi bi-lightning-charge-fill"></i></div>
                    <h4 class="fw-900">AeroTalk Hub</h4>
                    <p class="text-muted small fw-600">Real-time asynchronous communication powered by AJAX signals. Experience flicker-free peer negotiation.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="container py-5 text-center border-top border-white border-opacity-10">
        <p class="text-muted small text-uppercase tracking-widest fw-bold">&copy; 2026 AeroMart Node v4.0 // NIET Internal Innovation Ledger</p>
    </footer>

    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // Unique Splash Sequence
        window.addEventListener('load', () => {
            const splash = document.getElementById('splash-screen');
            setTimeout(() => {
                splash.style.opacity = '0';
                setTimeout(() => { splash.style.visibility = 'hidden'; }, 800);
            }, 2500); // Premium wait time for name reveal
        });

        // Theme Toggle Logic
        function toggleMainTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('main-theme-icon');
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            if(newTheme === 'light') icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
            else icon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
        }

        window.onload = () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            const icon = document.getElementById('main-theme-icon');
            if(savedTheme === 'light') icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
        };
    </script>
</body>
</html>