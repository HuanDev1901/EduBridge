<?php
if (!isset($content) || !is_string($content)) {
    throw new InvalidArgumentException('The admin layout requires a valid content view.');
}

$baseUrl = rtrim(_LINK, '/');
$dashboardData = $sub ?? [];
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
$isDashboardPage = strpos($requestUri, '/quan-ly.html') !== false;
$isClassTeacherPage = strpos($requestUri, '/quan-ly-lop-giao-vien.html') !== false;
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduBridge Admin</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/app/public/vendor/bootstrap-jquery/bootstrap.min.css">
    <script src="<?php echo rtrim(_LINK, '/'); ?>/app/public/vendor/bootstrap-jquery/jquery.min.js"></script>
    <style>
        :root {
            --admin-primary: #5b4ff5;
            --admin-primary-dark: #4338ca;
            --admin-bg: #f5f7fb;
            --admin-sidebar: #151b2b;
            --admin-muted: #7d8495;
        }

        body {
            margin: 0;
            background: var(--admin-bg);
            color: #1f2937;
            font-family: Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        .admin-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1040;
            width: 260px;
            padding: 24px 18px;
            overflow-y: auto;
            background: var(--admin-sidebar);
            color: #fff;
            transition: transform .25s ease, width .25s ease, padding .25s ease;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 10px 28px;
            color: #fff;
            text-decoration: none;
            font-size: 20px;
            font-weight: 700;
        }

        .admin-sidebar.collapsed .admin-brand {
            justify-content: center;
            padding-right: 0;
            padding-left: 0;
        }

        .admin-sidebar.collapsed {
            width: 84px;
            padding-right: 12px;
            padding-left: 12px;
        }

        .brand-mark {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border-radius: 12px;
            background: var(--admin-primary);
            font-size: 18px;
        }

        .sidebar-label {
            padding: 12px 12px 8px;
            color: #7d8495;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .admin-sidebar.collapsed .sidebar-label,
        .admin-sidebar.collapsed .brand-text,
        .admin-sidebar.collapsed .sidebar-link>span:last-child {
            display: none;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
            padding: 11px 12px;
            border-radius: 10px;
            color: #aeb5c5;
            text-decoration: none;
            transition: .2s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(91, 79, 245, .18);
            color: #fff;
        }

        .sidebar-link.active {
            box-shadow: inset 3px 0 0 #7367ff;
        }

        .admin-sidebar.collapsed .sidebar-link {
            justify-content: center;
            padding-right: 0;
            padding-left: 0;
        }

        .sidebar-icon {
            width: 20px;
            text-align: center;
            font-size: 18px;
        }

        .admin-main {
            min-height: 100vh;
            margin-left: 260px;
            transition: margin-left .25s ease;
        }

        .admin-main.expanded {
            margin-left: 84px;
        }

        .admin-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
            padding: 0 28px;
            border-bottom: 1px solid #e8ebf2;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(12px);
        }

        .admin-content {
            padding: 28px;
        }

        .mobile-menu {
            display: none;
            border: 0;
            background: transparent;
            font-size: 24px;
        }

        .desktop-collapse {
            display: grid;
            width: 38px;
            height: 38px;
            place-items: center;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #fff;
            color: #4b5563;
            font-size: 20px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .notification-button {
            position: relative;
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #fff;
        }

        .notification-dot {
            position: absolute;
            top: 7px;
            right: 8px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ef4444;
        }

        .user-avatar {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border-radius: 12px;
            background: #e6e3ff;
            color: var(--admin-primary);
            font-weight: 700;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 1035;
            display: none;
            background: rgba(15, 23, 42, .55);
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                width: 260px;
                padding: 24px 18px;
                transform: translateX(-100%);
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .admin-sidebar.collapsed {
                width: 260px;
                padding: 24px 18px;
            }

            .admin-sidebar.collapsed .admin-brand {
                justify-content: flex-start;
                padding: 4px 10px 28px;
            }

            .admin-sidebar.collapsed .brand-text,
            .admin-sidebar.collapsed .sidebar-link>span:last-child {
                display: inline;
            }

            .admin-sidebar.collapsed .sidebar-label {
                display: block;
            }

            .admin-sidebar.collapsed .sidebar-link {
                justify-content: flex-start;
                padding: 11px 12px;
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-main.expanded {
                margin-left: 0;
            }

            .mobile-menu {
                display: block;
            }

            .desktop-collapse {
                display: none;
            }

            .sidebar-overlay.show {
                display: block;
            }
        }

        @media (max-width: 575.98px) {

            .admin-topbar,
            .admin-content {
                padding-right: 16px;
                padding-left: 16px;
            }

            .admin-topbar {
                height: 64px;
            }

            .topbar-title {
                display: none;
            }
        }
    </style>
</head>

<body>
    <aside class="admin-sidebar" id="adminSidebar">
        <a class="admin-brand" href="<?php echo $baseUrl; ?>/quan-ly.html">
            <span class="brand-mark">E</span>
            <span class="brand-text">EduBridge</span>
        </a>

        <div class="sidebar-label">Tổng quan</div>
        <a class="sidebar-link <?php echo $isDashboardPage ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/quan-ly.html">
            <span class="sidebar-icon">⌂</span>
            <span class="sidebar-text">Dashboard</span>
        </a>

        <div class="sidebar-label">Quản lý</div>
        <a class="sidebar-link <?php echo $isClassTeacherPage ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/quan-ly-lop-giao-vien.html">
            <span class="sidebar-icon">♙</span>
            <span class="sidebar-text">Quản lý lớp</span>
        </a>
        <a class="sidebar-link" href="<?php echo $baseUrl; ?>/quan-ly-rap-phim.html">
            <span class="sidebar-icon">▦</span>
            <span class="sidebar-text">Rạp phim</span>
        </a>
        <a class="sidebar-link" href="<?php echo $baseUrl; ?>/quan-ly-phim.html">
            <span class="sidebar-icon">▶</span>
            <span class="sidebar-text">Phim</span>
        </a>
        <a class="sidebar-link" href="<?php echo $baseUrl; ?>/quan-ly-suat-chieu.html">
            <span class="sidebar-icon">◷</span>
            <span class="sidebar-text">Suất chiếu</span>
        </a>
        <a class="sidebar-link" href="<?php echo $baseUrl; ?>/quan-ly-bap-nuoc.html">
            <span class="sidebar-icon">◉</span>
            <span class="sidebar-text">Bắp nước</span>
        </a>
        <a class="sidebar-link" href="<?php echo $baseUrl; ?>/quan-ly-voucher.html">
            <span class="sidebar-icon">◇</span>
            <span class="sidebar-text">Voucher</span>
        </a>

        <div class="sidebar-label">Hệ thống</div>
        <a class="sidebar-link" href="<?php echo $baseUrl; ?>/tra-cuu-ve.html">
            <span class="sidebar-icon">⌕</span>
            <span class="sidebar-text">Tra cứu vé</span>
        </a>
        <a class="sidebar-link" href="<?php echo $baseUrl; ?>/dang-xuat.html">
            <span class="sidebar-icon">↪</span>
            <span class="sidebar-text">Đăng xuất</span>
        </a>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="mobile-menu" id="mobileMenu" type="button" aria-label="Mở menu">☰</button>
                <button class="desktop-collapse" id="desktopCollapse" type="button" aria-label="Thu sidebar">‹</button>
                <div class="topbar-title">
                    <div class="fw-semibold">Dashboard quản trị</div>
                    <small class="text-secondary">Chào mừng bạn quay lại</small>
                </div>
            </div>
            <div class="topbar-actions">
                <button class="notification-button" type="button" aria-label="Thông báo">
                    <span>♢</span>
                    <span class="notification-dot"></span>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <span class="user-avatar">A</span>
                    <div class="d-none d-sm-block">
                        <div class="fw-semibold small">Quản trị viên</div>
                        <div class="text-secondary small">Administrator</div>
                    </div>
                </div>
            </div>
        </header>

        <div class="admin-content">
            <?php $this->view($content, $dashboardData); ?>
        </div>
    </main>

    <script src="<?php echo $baseUrl; ?>/app/public/vendor/bootstrap-jquery/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('adminSidebar');
        const adminMain = document.querySelector('.admin-main');
        const overlay = document.getElementById('sidebarOverlay');
        const menuButton = document.getElementById('mobileMenu');
        const collapseButton = document.getElementById('desktopCollapse');

        function setCollapsed(collapsed) {
            sidebar.classList.toggle('collapsed', collapsed);
            adminMain.classList.toggle('expanded', collapsed);
            collapseButton.textContent = collapsed ? '›' : '‹';
            collapseButton.setAttribute('aria-label', collapsed ? 'Mở sidebar' : 'Thu sidebar');
            localStorage.setItem('adminSidebarCollapsed', collapsed ? '1' : '0');
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
        }

        menuButton.addEventListener('click', function() {
            sidebar.classList.add('open');
            overlay.classList.add('show');
        });

        collapseButton.addEventListener('click', function() {
            setCollapsed(!sidebar.classList.contains('collapsed'));
        });

        overlay.addEventListener('click', closeSidebar);
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                closeSidebar();
            }
        });

        if (localStorage.getItem('adminSidebarCollapsed') === '1') {
            setCollapsed(true);
        }
    </script>
</body>

</html>