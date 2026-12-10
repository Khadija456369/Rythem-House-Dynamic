<?php

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: index.php');
    exit;
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURUM Admin - <?= $page_title ?? 'Dashboard' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { font-family: 'Montserrat', sans-serif; }
    </style>
</head>
<body>

<div class="admin-sidebar">
    <div class="sidebar-brand">
        <h2 style="color: white; font-family: 'Cormorant Garamond', serif; font-size: 24px; margin: 0; padding: 10px 0;">AURUM</h2>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
            <i class="fa fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="products.php" class="<?= $current_page === 'products.php' || $current_page === 'add_product.php' || $current_page === 'edit_product.php' ? 'active' : '' ?>">
            <i class="fa fa-box"></i> Products
        </a>
        <a href="add_product.php" class="<?= $current_page === 'add_product.php' ? 'active' : '' ?>" style="padding-left:40px;font-size:0.78rem;">
            <i class="fa fa-plus-circle"></i> Add Product
        </a>
        <a href="orders.php" class="<?= $current_page === 'orders.php' ? 'active' : '' ?>">
            <i class="fa fa-shopping-bag"></i> Orders
        </a>
        <a href="messages.php" class="<?= $current_page === 'messages.php' ? 'active' : '' ?>">
            <i class="fa fa-envelope"></i> Messages
        </a>
        <hr style="border-color:rgba(255,255,255,0.1);margin:10px 20px;">
        <a href="../index.php" target="_blank">
            <i class="fa fa-external-link-alt"></i> View Website
        </a>
        <a href="logout.php">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>
