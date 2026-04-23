<?php
if(!isset($_SESSION)) { session_start(); }
include('db.php'); 

$u_id = $_SESSION['user_id'] ?? 0;
$role = $_SESSION['role'] ?? 'student';
$name = $_SESSION['name'] ?? 'Guest';

$unread_count = 0;
if ($u_id > 0) {
    $msg_check = $conn->query("SELECT COUNT(*) as total FROM messages WHERE receiver_id = $u_id AND is_read = 0");
    if($msg_check) {
        $unread_count = $msg_check->fetch_assoc()['total'];
    }
}
$current_page = basename($_SERVER['PHP_SELF']);
?>

<style>
    :root[data-theme='light'] {
        --side-bg: #ffffff; --side-text: #0f172a; --side-muted: #64748b;
        --side-border: rgba(0,0,0,0.06); --side-hover: rgba(251, 191, 36, 0.1);
    }
    :root[data-theme='dark'] {
        --side-bg: #0f172a; --side-text: #f8fafc; --side-muted: #94a3b8;
        --side-border: rgba(255,255,255,0.05); --side-hover: rgba(251, 191, 36, 0.05);
    }

    #sidebar { 
        width: 280px; height: 100vh; position: fixed; left: 0; top: 0;
        background: var(--side-bg); padding: 45px 25px; 
        color: var(--side-text); border-right: 1px solid var(--side-border);
        display: flex; flex-direction: column; z-index: 1100; transition: 0.4s;
    }

    .brand-section h2 { font-weight: 800; letter-spacing: -1.5px; margin-bottom: 50px; }

    .nav-link { 
        color: var(--side-muted); border-radius: 16px; margin-bottom: 6px; 
        padding: 14px 20px; transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        font-weight: 700; display: flex; align-items: center; text-decoration: none;
    }

    .nav-link:hover { background: var(--side-hover); color: #fbbf24 !important; transform: translateX(8px); }
    .nav-link.active { background: rgba(251, 191, 36, 0.12); color: #fbbf24 !important; }

    /* --- Chat Notification Badge --- */
    .notif-badge {
        background: #ef4444; color: #fff; font-size: 0.65rem; font-weight: 900;
        padding: 4px 8px; border-radius: 50px; margin-left: auto;
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
    }

    .nav-section-label { font-size: 0.6rem; font-weight: 800; color: var(--side-muted); letter-spacing: 1.5px; padding: 20px 18px 10px; text-transform: uppercase; opacity: 0.6; }

    .bottom-controls { margin-top: auto; padding-top: 25px; border-top: 1px solid var(--side-border); }
    
    .theme-btn {
        width: 100%; background: var(--side-hover); border: 1px solid var(--side-border);
        color: var(--side-text); border-radius: 15px; padding: 12px;
        font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; gap: 10px;
        transition: 0.3s; margin-bottom: 20px;
    }
    .theme-btn:hover { border-color: #fbbf24; color: #fbbf24; }

    .user-profile-box {
        background: var(--side-hover); border-radius: 24px; padding: 18px;
        display: flex; align-items: center; gap: 12px;
    }
    .status-dot { width: 8px; height: 8px; background: #10b981; border-radius: 50%; box-shadow: 0 0 10px #10b981; }
</style>

<div id="sidebar" class="shadow-lg">
    <div class="brand-section">
        <h2 class="mb-0">AeroMart<span class="text-warning">.</span></h2>
        <p class="text-muted small fw-bold tracking-widest uppercase opacity-50" style="font-size: 0.6rem;">Institutional Gateway</p>
    </div>

    <nav class="nav flex-column">
        <a href="<?php echo ($role == 'admin') ? 'admin_dashboard.php' : 'dashboard.php'; ?>" 
           class="nav-link <?php echo ($current_page == 'dashboard.php' || $current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">
            <i class="bi bi-cpu-fill me-3"></i> Dashboard
        </a>

        <a href="marketplace.php" class="nav-link <?php echo ($current_page == 'marketplace.php') ? 'active' : ''; ?>">
            <i class="bi bi-shop-window me-3"></i> Marketplace
        </a>

        <a href="chat.php" class="nav-link <?php echo ($current_page == 'chat.php') ? 'active' : ''; ?>">
            <i class="bi bi-chat-left-dots-fill me-3"></i> AeroTalk
            <?php if($unread_count > 0): ?>
                <span class="notif-badge"><?php echo $unread_count; ?></span>
            <?php endif; ?>
        </a>

        <?php if($role == 'admin'): ?>
            <div class="nav-section-label">Moderation Hub</div>
            <a href="manage_listings.php" class="nav-link <?php echo ($current_page == 'manage_listings.php') ? 'active' : ''; ?>">
                <i class="bi bi-shield-lock-fill me-3"></i> Asset Security
            </a>
            <a href="manage_users.php" class="nav-link <?php echo ($current_page == 'manage_users.php') ? 'active' : ''; ?>">
                <i class="bi bi-people-fill me-3"></i> Node Registry
            </a>

            <div class="nav-section-label">Financial Oversight</div>
            <a href="admin_transactions.php" class="nav-link <?php echo ($current_page == 'admin_transactions.php') ? 'active' : ''; ?>">
                <i class="bi bi-cash-stack me-3"></i> Financial Ledger
            </a>

        <?php else: ?>
            <div class="nav-section-label">Inventory</div>
            <a href="wallet.php" class="nav-link <?php echo ($current_page == 'wallet.php') ? 'active' : ''; ?>">
                <i class="bi bi-wallet2 me-3"></i> AeroWallet
            </a>
            <a href="my_ads.php" class="nav-link <?php echo ($current_page == 'my_ads.php') ? 'active' : ''; ?>">
                <i class="bi bi-collection-fill me-3"></i> My Assets
            </a>
            <a href="profile.php" class="nav-link <?php echo ($current_page == 'profile.php') ? 'active' : ''; ?>">
                <i class="bi bi-person-badge-fill me-3"></i> My Identity
            </a>
        <?php endif; ?>
    </nav>

    <div class="bottom-controls">
        <button class="theme-btn" onclick="togglePlatformTheme()">
            <i id="theme-icon-sidebar" class="bi bi-moon-stars-fill"></i>
            <span id="theme-text-sidebar">Switch Interface</span>
        </button>

        <div class="user-profile-box">
            <div class="status-dot"></div>
            <div class="flex-grow-1 overflow-hidden">
                <span class="fw-bold d-block text-truncate small"><?php echo $name; ?></span>
                <span class="text-muted" style="font-size: 0.65rem; font-weight: 800; text-transform: uppercase;">
                    <?php echo $role; ?> Node
                </span>
            </div>
            <a href="logout.php" class="text-danger ms-2"><i class="bi bi-power fs-5"></i></a>
        </div>
    </div>
</div>

<script>
    function applySavedTheme() {
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
        
        const icon = document.getElementById('theme-icon-sidebar');
        const text = document.getElementById('theme-text-sidebar');

        if (icon && text) {
            if (savedTheme === 'light') {
                icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                text.innerText = "Light Protocol";
            } else {
                icon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
                text.innerText = "Dark Protocol";
            }
        }
    }

    function togglePlatformTheme() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        applySavedTheme(); 
    }

    applySavedTheme();
</script>