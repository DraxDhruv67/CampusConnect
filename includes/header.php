<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CampusConnect</title>
    <link rel="stylesheet" href="/campusconnect/assets/css/style.css">
</head>
<body>

<nav>
    <h2>CampusConnect</h2>

    <a href="/campusconnect/index.php">Home</a>
    <a href="/campusconnect/services.php">Services</a>

    <?php if (isset($_SESSION['user_id'])): ?>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="/campusconnect/admin/dashboard.php">Admin</a>
        <?php else: ?>
            <a href="/campusconnect/user/dashboard.php">Dashboard</a>
        <?php endif; ?>

        <a href="/campusconnect/logout.php">Logout</a>

    <?php else: ?>

        <a href="/campusconnect/login.php">Login</a>
        <a href="/campusconnect/register.php">Register</a>

    <?php endif; ?>
</nav>

<div class="container">