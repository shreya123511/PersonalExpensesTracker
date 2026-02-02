<?php
// Start a session if one hasn't been started yet
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is logged in
$is_logged_in = isset($_SESSION['user_id']);

// Get the name of the current file (e.g. "index.php")
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- The title seen in the browser tab -->
    <title>MeroKhata | Simple Money Tracker</title>

    <!-- Link to our CSS file for styling -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Google Fonts for better-looking text -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons and Charts libraries -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <?php
    /**
     * SIDEBAR NAVIGATION
     * We only show this menu if the user is logged in AND not on the login/signup pages.
     */
    if ($is_logged_in && $current_page !== 'login.php' && $current_page !== 'signup.php'): ?>
        <aside class="sidebar">
            <div class="brand">
                <i class="ph ph-briefcase-metal" style="font-size: 24px; color: var(--primary);"></i>
                <div class="brand-text">MeroKhata</div>
            </div>

            <nav>
                <!-- These links change color based on which page you are on -->
                <a href="index.php" class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                    <i class="ph ph-squares-four"></i> <span>Dashboard</span>
                </a>
                <a href="history.php" class="nav-item <?php echo ($current_page == 'history.php') ? 'active' : ''; ?>">
                    <i class="ph ph-arrows-left-right"></i> <span>History</span>
                </a>
                <a href="dreams.php" class="nav-item <?php echo ($current_page == 'dreams.php') ? 'active' : ''; ?>">
                    <i class="ph ph-flag-banner"></i> <span>My Dreams</span>
                </a>
                <a href="limits.php" class="nav-item <?php echo ($current_page == 'limits.php') ? 'active' : ''; ?>">
                    <i class="ph ph-target"></i> <span>Money Limits</span>
                </a>
                <a href="search.php" class="nav-item <?php echo ($current_page == 'search.php') ? 'active' : ''; ?>">
                    <i class="ph ph-magnifying-glass"></i> <span>Find Items</span>
                </a>
            </nav>
            <div style="margin-top: auto; padding: 24px; border-top: 1px solid var(--border);">
                <!-- Log out safely -->
                <a href="logout.php" class="nav-item" style="color: var(--danger);">
                    <i class="ph ph-sign-out"></i> <span>Sign Out</span>
                </a>
            </div>
        </aside>

        <!-- The main area where all the page content goes -->
        <main class="main-content">
        <?php endif; ?>