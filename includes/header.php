<?php
require_once 'db_config.php';
require_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>NEERAJ SURGICAL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css?v=<?php echo time(); ?>"
</head>
<body class="<?php echo isAdmin() ? 'admin-layout' : ''; ?>">
    <?php if (isAdmin()): ?>
    <!-- Admin Sidebar Layout -->
    <div class="admin-sidebar">
        <div class="admin-nav-header">
            <h2>NEERAJ SURGICAL</h2>
            <p>Admin Panel</p>
        </div>
        <nav class="admin-nav">
            <ul class="admin-nav-menu">
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>admin/" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><i>🏠</i> Admin Dashboard</a></li>
                <li class="admin-nav-item">
                    <a href="<?php echo BASE_URL; ?>admin/admin-approve-accounts.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-approve-accounts.php' ? 'active' : ''; ?>">
                        <i>✅</i> Approve Accounts
                        <?php
                        // Show pending accounts count
                        $pending_count = $conn->query("SELECT COUNT(*) as cnt FROM users WHERE approved = 0 AND email != 'admin@surgicalequipment.com'");
                        if ($pending_count && $pending_count->num_rows > 0) {
                            $count = $pending_count->fetch_assoc()['cnt'];
                            if ($count > 0) {
                                echo '<span class="notification-badge">' . $count . '</span>';
                            }
                        }
                        ?>
                    </a>
                </li>
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>admin/admin-products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-products.php' ? 'active' : ''; ?>"><i>📦</i> Manage Products</a></li>
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>admin/admin-orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-orders.php' ? 'active' : ''; ?>"><i>📋</i> View Orders</a></li>
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>admin/admin-order-tracking.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-order-tracking.php' ? 'active' : ''; ?>"><i>📍</i> Order Tracking</a></li>
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>admin/admin-users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-users.php' ? 'active' : ''; ?>"><i>👥</i> Manage Users</a></li>
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>admin/admin-profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-profile.php' ? 'active' : ''; ?>"><i>👤</i> Admin Profile</a></li>
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>admin/admin-unblock-requests.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-unblock-requests.php' ? 'active' : ''; ?>"><i>🔓</i> Unblock Requests</a></li>
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>admin/admin-categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-categories.php' ? 'active' : ''; ?>"><i>🏷️</i> Manage Categories</a></li>
                <li class="admin-nav-item"><a href="<?php echo BASE_URL; ?>pages/logout.php"><i>🚪</i> Logout</a></li>
            </ul>
        </nav>
    </div>
    <div class="admin-main-content">
        <header>
            <h1><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?></h1>
            <p>Welcome back, Admin</p>
        </header>
        <div class="admin-content">
    <?php else: ?>
    <!-- Regular Header Layout -->
    <header>
        <div class="container">
            <div class="logo">
                <img src="<?php echo BASE_URL; ?>assets/images/logo-ns.svg" alt="Neeraj Surgical" style="height: 60px; margin-right: 15px; display: inline-block;">
                <h1>NEERAJ SURGICAL</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>">Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/products.php">Products</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/price-chart.php">Price Chart</a></li>
                    <li><a href="<?php echo BASE_URL; ?>pages/cart.php">Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?php echo BASE_URL; ?>pages/profile.php">My Profile</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/orders.php">My Orders</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo BASE_URL; ?>pages/login.php">Login</a></li>
                        <li><a href="<?php echo BASE_URL; ?>pages/register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container">
    <?php endif; ?>
