<!--
views/includes/header.php
The main header template that's included at the top of each page
-->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo htmlspecialchars(generateCsrfToken(), ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') . ' - ' . SITE_NAME : SITE_NAME; ?></title>

    <!-- Place these lines in the <head> section of your HTML -->
    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <link rel="alternate icon" href="/logo.ico"> <!-- Fallback for browsers that don't support SVG favicons -->

    <!-- Consolidated CSS (includes grid, badges, breadcrumbs) -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/responsive.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/modal.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/project-view.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/deliverable-view.css">

    <!-- Core JS libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.0/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>

    <!-- App JS utilities -->
    <script src="<?php echo BASE_URL; ?>/assets/js/config.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/utils.js"></script>
    <script src="<?php echo BASE_URL; ?>/assets/js/modal.js"></script>
</head>
<body>
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="<?php echo BASE_URL; ?>" class="nav-brand"><img src="/logo.svg" /> <?php echo SITE_NAME; ?></a>
                <button class="nav-toggle" id="navToggle">☰</button>
                <ul class="nav-links" id="navLinks">
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?php echo BASE_URL; ?>/projects.php">Projects</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/tickets.php">My Tickets</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/reports.php">Reports</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/profile.php">Profile</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>/login.php">Login</a></li>
                        <li><a href="<?php echo BASE_URL; ?>/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    
    <main class="main">
        <div class="container">
            <?php
            // Display flash messages
            if (isset($_SESSION['success_message'])) {
                echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message'], ENT_QUOTES, 'UTF-8') . '</div>';
                unset($_SESSION['success_message']);
            }

            if (isset($_SESSION['error_message'])) {
                echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error_message'], ENT_QUOTES, 'UTF-8') . '</div>';
                unset($_SESSION['error_message']);
            }
            ?>