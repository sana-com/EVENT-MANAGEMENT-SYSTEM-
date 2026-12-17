<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arora Events | Symposium & Experience Hub</title>
    <link rel="stylesheet" href="/event-management/assets/css/style.css">
</head>
<body>

    <nav class="luxury-navbar">
        <a href="/event-management/index.php" class="brand">ARORA EVENTS</a>
        <ul class="nav-links">
            <li><a href="/event-management/index.php">Schedules</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="/event-management/dashboard.php">My Registrations</a></li>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li><a href="/event-management/admin/admin_dashboard.php" style="color: #6B2C2C; font-weight: bold;">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="/event-management/logout.php" class="btn-outline" style="padding: 0.4rem 1rem; font-size: 0.9rem;">Logout</a></li>
            <?php else: ?>
                <li><a href="/event-management/login.php">Sign In</a></li>
                <li><a href="/event-management/register.php" class="btn-luxury" style="padding: 0.4rem 1.2rem; font-size: 0.9rem;">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="container">