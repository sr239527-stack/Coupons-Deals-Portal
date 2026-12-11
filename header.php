<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Coupons & Deals Portal';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | DealNest</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php"><span class="brand-mark">%</span> DealNest</a>
        <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button>
        <nav class="main-nav">
            <a href="index.php">Home</a>
            <a href="deals.php">Deals</a>
            <a href="categories.php">Categories</a>
            <?php if (is_logged_in()): ?>
                <a href="add_coupon.php">Add Coupon</a>
                <?php if (is_admin()): ?><a href="admin.php">Admin</a><?php endif; ?>
                <span class="nav-user">Hi, <?= e($_SESSION['user_name'] ?? 'User') ?></span>
                <a class="nav-button" href="logout.php">Logout</a>
            <?php else: ?>
                <a href="about.php">About / Contact</a>
                <a href="login.php">Login</a>
                <a class="nav-button" href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
<div class="container">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
