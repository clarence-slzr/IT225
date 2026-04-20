<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liza's Bakeshop | <?= ucfirst($_SESSION['role'] ?? 'Staff') ?> Dashboard</title>

    <!-- Preconnect for Performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300..700;1,400&family=Playfair+Display:ital,wght@0,400..700;1,400&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Existing CSS (preserved) -->
    <link rel="stylesheet" href="/lizas-bakeshop/assets/css/style.css">

    <style>
        /* ============================================
           DESIGN SYSTEM TOKENS (Aligned with index.php)
           ============================================ */
        :root {
            /* Colors - Primary Palette */
            --primary: #C17A4D;
            --primary-light: #D4946A;
            --primary-dark: #A5643C;
            --secondary: #5C3E2B;
            --secondary-light: #7A5540;
            --secondary-dark: #3D281C;

            /* Colors - Background */
            --bg-primary: #FEFAF5;
            --bg-secondary: #FFF9F0;
            --bg-tertiary: #F5F2EE;
            --bg-dark: #1E1C19;
            --sidebar-bg: #2D2A26;

            /* Colors - Text */
            --text-primary: #2D2A26;
            --text-secondary: #6C5B4C;
            --text-tertiary: #8E7E6E;
            --text-light: #B6AA9A;
            --text-inverse: #FFFFFF;

            /* Colors - UI Elements */
            --border-light: #EAE2D9;
            --border-medium: #D4C9BD;
            --success: #2E7D64;
            --success-light: #E9F6EF;
            --warning: #C27E3A;
            --warning-light: #FFF0E0;
            --error: #D9534F;
            --error-light: #FEF3F2;

            /* Typography Scale */
            --text-xs: 0.75rem;
            --text-sm: 0.875rem;
            --text-base: 1rem;
            --text-lg: 1.125rem;
            --text-xl: 1.25rem;
            --text-2xl: 1.5rem;
            --text-3xl: 1.875rem;

            /* Spacing Scale */
            --space-xs: 0.25rem;
            --space-sm: 0.5rem;
            --space-md: 1rem;
            --space-lg: 1.5rem;
            --space-xl: 2rem;
            --space-2xl: 3rem;

            /* Shadows */
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.02), 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 8px rgba(0, 0, 0, 0.04), 0 2px 4px rgba(0, 0, 0, 0.03);
            --shadow-lg: 0 12px 24px rgba(0, 0, 0, 0.06);

            /* Border Radius */
            --radius-sm: 0.5rem;
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
            --radius-xl: 1.5rem;
            --radius-full: 9999px;

            /* Transitions */
            --transition-fast: 150ms ease;
            --transition-base: 200ms ease;

            /* Sidebar Width */
            --sidebar-width: 280px;
            --sidebar-collapsed: 80px;
        }

        /* ============================================
           BASE STYLES
           ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: var(--text-base);
            line-height: 1.6;
            color: var(--text-primary);
            background: var(--bg-primary);
            min-height: 100vh;
        }

        /* ============================================
           APP LAYOUT
           ============================================ */
        .app-container {
            display: flex;
            min-height: 100vh;
        }

        /* ============================================
           SIDEBAR
           ============================================ */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: var(--text-inverse);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            box-shadow: var(--shadow-lg);
            transition: transform var(--transition-base);
        }

        /* Sidebar User Profile */
        .sidebar-user {
            padding: var(--space-xl) var(--space-lg) var(--space-lg);
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: var(--radius-full);
            object-fit: cover;
            border: 3px solid var(--primary);
            margin-bottom: var(--space-md);
            box-shadow: var(--shadow-md);
        }

        .user-name {
            font-family: 'Playfair Display', serif;
            font-size: var(--text-lg);
            font-weight: 600;
            color: white;
            margin-bottom: var(--space-xs);
            line-height: 1.3;
        }

        .user-role {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: var(--space-xs) var(--space-md);
            border-radius: var(--radius-full);
            font-size: var(--text-xs);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .user-role.cashier {
            background: var(--success);
        }

        /* Sidebar Navigation */
        .sidebar-nav {
            flex: 1;
            padding: var(--space-lg) var(--space-md);
            overflow-y: auto;
        }

        .nav-section {
            margin-bottom: var(--space-lg);
        }

        .nav-section-title {
            font-size: var(--text-xs);
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-tertiary);
            padding: var(--space-sm) var(--space-md);
            margin-bottom: var(--space-xs);
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: var(--space-md);
            padding: var(--space-md) var(--space-lg);
            color: var(--text-light);
            text-decoration: none;
            border-radius: var(--radius-lg);
            transition: all var(--transition-fast);
            font-size: var(--text-sm);
            font-weight: 500;
            margin-bottom: var(--space-xs);
        }

        .nav-item i {
            width: 24px;
            font-size: var(--text-lg);
            text-align: center;
        }

        .nav-item:hover {
            background: rgba(193, 122, 77, 0.15);
            color: white;
        }

        .nav-item.active {
            background: var(--primary);
            color: white;
        }

        .nav-item.logout {
            margin-top: var(--space-xl);
            color: var(--error);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: var(--space-lg);
            border-radius: 0;
        }

        .nav-item.logout:hover {
            background: var(--error);
            color: white;
        }

        /* ============================================
           MAIN CONTENT
           ============================================ */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: var(--space-xl) var(--space-2xl);
            background: var(--bg-primary);
            min-height: 100vh;
            transition: margin-left var(--transition-base);
        }

        /* Page Title */
        .page-title {
            margin-bottom: var(--space-xl);
        }

        .page-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: var(--text-2xl);
            color: var(--secondary);
            margin-bottom: var(--space-xs);
        }

        .page-title .breadcrumb {
            display: flex;
            align-items: center;
            gap: var(--space-sm);
            font-size: var(--text-sm);
            color: var(--text-tertiary);
        }

        .breadcrumb a {
            color: var(--primary);
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }

        .breadcrumb i {
            font-size: var(--text-xs);
            color: var(--border-medium);
        }

        /* ============================================
           MOBILE MENU TOGGLE (CSS-only)
           ============================================ */
        .sidebar-toggle {
            display: none;
        }

        .menu-toggle-label {
            display: none;
            position: fixed;
            top: var(--space-md);
            left: var(--space-md);
            z-index: 100;
            background: var(--primary);
            color: white;
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-md);
        }

        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 40;
        }

        /* ============================================
           RESPONSIVE DESIGN
           ============================================ */

        /* Tablet and Mobile */
        @media (max-width: 1024px) {
            .main-content {
                padding: var(--space-lg);
            }
        }

        @media (max-width: 768px) {
            .app-container {
                display: block;
            }

            .menu-toggle-label {
                display: flex;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar-toggle:checked~.sidebar {
                transform: translateX(0);
            }

            .sidebar-toggle:checked~.overlay {
                display: block;
            }

            .main-content {
                margin-left: 0;
                padding-top: 80px;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .main-content {
                padding: 70px var(--space-md) var(--space-md);
            }

            .user-avatar {
                width: 60px;
                height: 60px;
            }

            .user-name {
                font-size: var(--text-base);
            }
        }

        /* ============================================
           UTILITY CLASSES
           ============================================ */
        .text-center {
            text-align: center;
        }

        .text-primary {
            color: var(--primary);
        }

        .hidden {
            display: none;
        }
    </style>
</head>

<body>
    <!-- Mobile Menu Toggle (CSS-only) -->
    <input type="checkbox" id="sidebar-toggle" class="sidebar-toggle" hidden>
    <label for="sidebar-toggle" class="menu-toggle-label">
        <i class="fas fa-bars"></i>
    </label>
    <label for="sidebar-toggle" class="overlay"></label>

    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-user">
                <img src="/lizas-bakeshop/assets/images/liza-logo.jpg" alt="User Avatar" class="user-avatar">
                <div class="user-name">
                    <?= htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Staff') ?>
                </div>
                <span class="user-role <?= $_SESSION['role'] == 'cashier' ? 'cashier' : '' ?>">
                    <?= $_SESSION['role'] == 'admin' ? 'Administrator' : 'Cashier' ?>
                </span>
            </div>

            <nav class="sidebar-nav">
                <!-- Dashboard - Common for both roles -->
                <a href="/lizas-bakeshop/dashboard.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>

                <?php if (isAdmin()): ?>
                    <!-- Admin Section -->
                    <div class="nav-section">
                        <div class="nav-section-title">Management</div>

                        <a href="/lizas-bakeshop/admin/charts.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'charts.php' ? 'active' : '' ?>">
                            <i class="fas fa-chart-pie"></i> Analytics
                        </a>

                        <a href="/lizas-bakeshop/admin/products.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : '' ?>">
                            <i class="fas fa-bread-slice"></i> Products
                        </a>

                        <a href="/lizas-bakeshop/admin/inventory.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'inventory.php' ? 'active' : '' ?>">
                            <i class="fas fa-boxes"></i> Inventory
                        </a>

                        <a href="/lizas-bakeshop/admin/orders.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : '' ?>">
                            <i class="fas fa-shopping-cart"></i> Orders
                        </a>

                        <a href="/lizas-bakeshop/admin/sales-report.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'sales-report.php' ? 'active' : '' ?>">
                            <i class="fas fa-chart-bar"></i> Sales Report
                        </a>

                        <a href="/lizas-bakeshop/admin/users.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : '' ?>">
                            <i class="fas fa-users"></i> Users
                        </a>
                    </div>

                <?php elseif (isCashier()): ?>
                    <!-- Cashier Section -->
                    <div class="nav-section">
                        <div class="nav-section-title">Operations</div>

                        <a href="/lizas-bakeshop/cashier/pos.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'pos.php' ? 'active' : '' ?>">
                            <i class="fas fa-cash-register"></i> Create Order
                        </a>

                        <a href="/lizas-bakeshop/cashier/shift.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'shift.php' ? 'active' : '' ?>">
                            <i class="fas fa-clock"></i> Cashier Shift
                        </a>

                        <a href="/lizas-bakeshop/cashier/refund.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'refund.php' ? 'active' : '' ?>">
                            <i class="fas fa-undo-alt"></i> Refund
                        </a>

                        <a href="/lizas-bakeshop/cashier/order-history.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'order-history.php' ? 'active' : '' ?>">
                            <i class="fas fa-history"></i> Order History
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Logout - Common for both -->
                <a href="/lizas-bakeshop/actions/auth/logout.php" class="nav-item logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="main-content">
            <!-- Page Title (can be overridden by individual pages) -->
            <?php if (!isset($hide_page_title)): ?>
                <div class="page-title">
                    <h1><?= $page_title ?? 'Dashboard' ?></h1>
                    <div class="breadcrumb">
                        <a href="/lizas-bakeshop/dashboard.php">Home</a>
                        <i class="fas fa-chevron-right"></i>
                        <span><?= $page_title ?? 'Dashboard' ?></span>
                    </div>
                </div>
            <?php endif; ?>