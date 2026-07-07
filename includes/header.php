<?php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aether | The New Frontier</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header style="position: sticky; top: 0; z-index: 1000; background-color: rgba(5, 5, 5, 0.9); backdrop-filter: blur(10px); border-bottom: 1px solid var(--border); margin-bottom: var(--space-section);">
        <div class="container">
            <nav class="navbar" style="border-bottom: none; margin-bottom: 0;">
                <a href="index.php" class="navbar-brand">AETHER</a>
                <div class="navbar-nav">
                <a href="store.php" style="margin-right: 10px; font-weight: 500;">Store</a>
                <a href="about.php" style="margin-right: 10px; font-weight: 500;">About</a>
                <a href="contact.php" style="margin-right: 10px; font-weight: 500;">Contact</a>
                
                <?php if (is_logged_in()): ?>
                    <a href="orders.php" style="margin-right: 10px; font-weight: 500;">Orders</a>
                <?php endif; ?>
                
                <a href="cart.php" style="margin-right: var(--space-gap); font-weight: 500; display: flex; align-items: center; gap: 6px;" title="View Cart">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                    <span id="cart-count" style="background: var(--text-primary); color: var(--background); border-radius: 50%; padding: 2px 6px; font-size: 12px; font-weight: 700;"><?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?></span>
                </a>
                
                <?php if (is_admin()): ?>
                    <a href="admin.php" class="btn btn-secondary">Admin Dashboard</a>
                <?php endif; ?>
                
                <?php if (is_logged_in()): ?>
                    <a href="profile.php" class="btn btn-secondary">Profile</a>
                    <a href="logout.php" class="btn">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-secondary">Login</a>
                    <a href="register.php" class="btn">Register</a>
                <?php endif; ?>
            </div>
        </nav>
        
        <?php $warning = get_warning(); if ($warning): ?>
            <script>
                alert(<?= json_encode($warning) ?>);
            </script>
        <?php endif; ?>
        
        </div>
    </header>
