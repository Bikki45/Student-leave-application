<?php
/**
 * College Leave Application Management System
 * Global Header Component
 */
require_once __DIR__ . '/config.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Online Student Leave Application and Management Portal for Vignan's Foundation for Science, Technology & Research - vignan-leave.com">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' . htmlspecialchars(PORTAL_DOMAIN) : htmlspecialchars(COLLEGE_PORTAL_TITLE) ?></title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Main Navigation Bar with Hamburger Drawer Menu -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="nav-brand">
                <div class="brand-emblem">
                    <?php if (file_exists(__DIR__ . '/images/logo.svg')): ?>
                        <img src="images/logo.svg" alt="College Logo">
                    <?php elseif (file_exists(__DIR__ . '/images/logo.png')): ?>
                        <img src="images/logo.png" alt="College Logo">
                    <?php elseif (file_exists(__DIR__ . '/images/logo.jpg')): ?>
                        <img src="images/logo.jpg" alt="College Logo">
                    <?php else: ?>
                        🎓
                    <?php endif; ?>
                </div>
                <div class="brand-titles">
                    <h1><?= htmlspecialchars(COLLEGE_SHORT_NAME) ?></h1>
                    <span><?= htmlspecialchars(PORTAL_DOMAIN) ?> &bull; Official Student Leave Portal</span>
                </div>
            </a>

            <!-- Right-Side Hamburger Menu Button (Open Side Drawer) -->
            <button class="mobile-menu-btn always-visible" id="mobileMenuBtn" aria-label="Open Navigation Menu" title="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </nav>

    <!-- Side Slide-Out Navigation Drawer Menu (Matching user photo) -->
    <div class="mobile-drawer-overlay" id="mobileDrawerOverlay">
        <div class="mobile-drawer-card" id="mobileDrawerCard">
            
            <!-- Drawer Header -->
            <div class="mobile-drawer-header">
                <a href="index.php" class="drawer-brand">
                    <div class="brand-emblem" style="width: 38px; height: 38px; font-size: 1.15rem;">
                        <?php if (file_exists(__DIR__ . '/images/logo.svg')): ?>
                            <img src="images/logo.svg" alt="College Logo">
                        <?php elseif (file_exists(__DIR__ . '/images/logo.png')): ?>
                            <img src="images/logo.png" alt="College Logo">
                        <?php elseif (file_exists(__DIR__ . '/images/logo.jpg')): ?>
                            <img src="images/logo.jpg" alt="College Logo">
                        <?php else: ?>
                            🎓
                        <?php endif; ?>
                    </div>
                    <div class="drawer-brand-title">
                        <strong><?= htmlspecialchars(COLLEGE_SHORT_NAME) ?></strong>
                        <span><?= htmlspecialchars(PORTAL_DOMAIN) ?></span>
                    </div>
                </a>
                <button class="drawer-close-btn" id="drawerCloseBtn" aria-label="Close Menu" title="Close">&times;</button>
            </div>

            <!-- Drawer Menu List (Vertical Options) -->
            <ul class="drawer-menu-list">
                <li>
                    <a href="index.php" class="<?= ($currentPage == 'index.php') ? 'active' : '' ?>">
                        📝 Apply Student Leave
                    </a>
                </li>
                <li>
                    <a href="track_application.php" class="<?= ($currentPage == 'track_application.php') ? 'active' : '' ?>">
                        🔍 Track Status (Name / Reg No)
                    </a>
                </li>
                <li>
                    <a href="admin/dashboard.php">
                        📊 Counselor &amp; HOD Dashboard
                    </a>
                </li>
                <li>
                    <a href="admin/register.php">
                        ➕ Register New Counselor / HOD
                    </a>
                </li>
                <li>
                    <a href="admin/notifications.php">
                        🔔 In-System Notifications
                    </a>
                </li>
            </ul>

            <!-- Drawer Bottom Action Buttons (Matching Screenshot) -->
            <div class="drawer-bottom-actions">
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
                    <a href="admin/dashboard.php" class="btn-drawer-outline">⚙️ Counselor / HOD Dashboard</a>
                    <a href="admin/logout.php" class="btn-drawer-primary" style="background: #ef4444;" onclick="return confirm('Are you sure you want to log out?');">🚪 Logout</a>
                <?php else: ?>
                    <a href="admin/login.php" class="btn-drawer-outline">Login (Counselor / HOD)</a>
                    <a href="admin/register.php" class="btn-drawer-primary">Register New HOD / Counselor</a>
                <?php endif; ?>
            </div>

        </div>
    </div>
