<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? 'Restaurant' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/public/css/main.css">
    <style>
        #sidebar { position: fixed; top: 0; left: -280px; width: 280px; height: 100vh; background: #343a40; transition: left 0.3s ease; z-index: 1050; padding-top: 1rem; }
        #sidebar.active { left: 0; }
        #sidebar .nav-link { color: #fff; padding: 0.75rem 1.5rem; }
        #sidebar .nav-link:hover { background: #495057; }
        #overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1040; display: none; }
        #overlay.active { display: block; }
        @media (min-width: 769px) { #mobileNav { display: none; } }
        @media (max-width: 768px) { #desktopNav { display: none; } }
    </style>
</head>
<body>

<!-- MOBILE SIDEBAR -->
<div id="mobileNav">
    <button id="sidebarToggle" class="btn btn-dark position-fixed top-0 start-0 m-3 z-3">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div id="sidebar">
        <div class="p-3 text-center border-bottom">
            <h5 class="text-white">Restaurant</h5>
        </div>
        <nav class="nav flex-column">
            
            <?php if (in_array($_SESSION['role'] ?? '', ['staff', 'admin'])): ?>
                <a class="nav-link" href="<?= Utility::pathToQuery('/order/viewOrders') ?>">View Orders</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a class="nav-link" href="<?= Utility::pathToQuery('/menu') ?>">Menu</a>
                <a class="nav-link" href="<?= Utility::pathToQuery('/order/cart') ?>">Cart (<?= count($_SESSION['cart'] ?? []) ?>)</a>
                <a class="nav-link" href="<?= Utility::pathToQuery('/home/about') ?>">About Us</a>
                <?php if (isset($_SESSION['user_id'])): ?>
    <a class="nav-link" href="<?= Utility::pathToQuery('/order/myBookings') ?>">My Bookings</a>
<?php endif; ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>

                    <a class="nav-link" href="<?= Utility::pathToQuery('/admin') ?>">Admin</a>
                <?php endif; ?>
                <a class="nav-link" href="<?= Utility::pathToQuery('/auth/logout') ?>">Logout</a>
            <?php else: ?>
                <a class="nav-link" href="<?= Utility::pathToQuery('/auth/login') ?>">Login</a>
                <a class="nav-link" href="<?= Utility::pathToQuery('/auth/register') ?>">Register</a>
            <?php endif; ?>
        </nav>
    </div>
    <div id="overlay"></div>
</div>

<!-- DESKTOP NAVBAR -->
<nav id="desktopNav" class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= Utility::pathToQuery('/') ?>">Restaurant</a>
        <div class="navbar-nav ms-auto">
           
            <?php if (in_array($_SESSION['role'] ?? '', ['staff', 'admin'])): ?>
                <a class="nav-link" href="<?= Utility::pathToQuery('/order/viewOrders') ?>">View Orders</a>
            <?php endif; ?>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a class="nav-link" href="<?= Utility::pathToQuery('/menu') ?>">Menu</a>
                <a class="nav-link" href="<?= Utility::pathToQuery('/order/cart') ?>">Cart (<?= count($_SESSION['cart'] ?? []) ?>)</a>
                <a class="nav-link" href="<?= Utility::pathToQuery('/home/about') ?>">About Us</a>
                <?php if (isset($_SESSION['user_id'])): ?>
    <a class="nav-link" href="<?= Utility::pathToQuery('/order/myBookings') ?>">My Bookings</a>
<?php endif; ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a class="nav-link" href="<?= Utility::pathToQuery('/admin') ?>">Admin</a>
                <?php endif; ?>
                <a class="nav-link" href="<?= Utility::pathToQuery('/auth/logout') ?>">Logout</a>
            <?php else: ?>
                <a class="nav-link" href="<?= Utility::pathToQuery('/auth/login') ?>">Login</a>
                <a class="nav-link" href="<?= Utility::pathToQuery('/auth/register') ?>">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container mt-4">
    <?php include Config::get('base_path') . 'app/views/common/flash_message.php'; ?>
    <?= $contents ?? '' ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    });
    document.getElementById('overlay')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.remove('active');
        document.getElementById('overlay').classList.remove('active');
    });
</script>
</body>
</html>