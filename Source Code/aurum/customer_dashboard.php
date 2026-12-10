<?php
session_start();
require_once 'includes/db_config.php';

// Must be logged in as customer
if (empty($_SESSION['customer_logged_in'])) {
    header('Location: login.php?tab=customer'); exit;
}

$cust_id   = (int)$_SESSION['customer_id'];
$cust_name = $_SESSION['customer_name'];

// Fetch customer info
$cust = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$cust->bind_param("i", $cust_id);
$cust->execute();
$customer = $cust->get_result()->fetch_assoc();

// Fetch customer orders (by email match in orders table)
$email   = $customer['email'];
$orders  = [];
$ord_res = $conn->prepare("SELECT * FROM orders WHERE customer_email = ? ORDER BY created_at DESC");
$ord_res->bind_param("s", $email);
$ord_res->execute();
$orders = $ord_res->get_result()->fetch_all(MYSQLI_ASSOC);

// LOGOUT
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php?tab=customer'); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>AURUM — My Account</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root{--gold:#d4af37;--gold2:#c39e2a;--dark:#0f172a;--dark2:#1e293b;}
body{font-family:'Montserrat',sans-serif;background:#f8f7f4;min-height:100vh;}
/* Topbar */
.topbar{background:linear-gradient(135deg,var(--dark),var(--dark2));padding:0 32px;display:flex;align-items:center;justify-content:space-between;height:64px;}
.topbar-brand{font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:700;color:#fff;letter-spacing:3px;text-decoration:none;}
.topbar-brand:hover{color:var(--gold);}
.topbar-right{display:flex;align-items:center;gap:16px;}
.topbar-name{color:rgba(255,255,255,.75);font-size:12px;font-weight:600;letter-spacing:.5px;}
.topbar-btn{background:var(--gold);color:var(--dark);border:none;border-radius:8px;padding:7px 16px;font-family:'Montserrat',sans-serif;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;cursor:pointer;text-decoration:none;transition:all .25s;}
.topbar-btn:hover{background:var(--gold2);color:var(--dark);}
/* Hero bar */
.hero-bar{background:linear-gradient(135deg,#1a0f2e,#2d1b5e);padding:32px;color:#fff;display:flex;align-items:center;gap:20px;}
.hero-avatar{width:64px;height:64px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:700;color:var(--dark);flex-shrink:0;box-shadow:0 0 0 4px rgba(212,175,55,.25);}
.hero-title{font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:700;margin:0;}
.hero-sub{font-size:12px;color:rgba(255,255,255,.5);margin:2px 0 0;letter-spacing:.5px;}
/* Content */
.content{max-width:960px;margin:0 auto;padding:32px 20px;}
/* Cards */
.dash-card{background:#fff;border-radius:16px;box-shadow:0 2px 20px rgba(0,0,0,.06);padding:24px;margin-bottom:24px;}
.dash-card-title{font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:700;color:var(--dark);margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid #f0f0f0;display:flex;align-items:center;gap:10px;}
.dash-card-title i{color:var(--gold);font-size:16px;}
/* Info grid */
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.info-item label{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#aaa;display:block;margin-bottom:3px;}
.info-item span{font-size:14px;color:var(--dark);font-weight:500;}
/* Stats */
.stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px;}
.stat-box{background:#fff;border-radius:14px;padding:20px;text-align:center;box-shadow:0 2px 16px rgba(0,0,0,.05);}
.stat-box .num{font-family:'Cormorant Garamond',serif;font-size:30px;font-weight:700;color:var(--dark);line-height:1;}
.stat-box .lbl{font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:#aaa;margin-top:4px;}
/* Orders table */
.orders-table{width:100%;border-collapse:collapse;}
.orders-table th{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#aaa;padding:0 12px 10px;text-align:left;border-bottom:2px solid #f0f0f0;}
.orders-table td{padding:14px 12px;border-bottom:1px solid #f8f8f8;font-size:13px;color:var(--dark);}
.orders-table tr:last-child td{border-bottom:none;}
.status-badge{display:inline-block;padding:3px 10px;border-radius:20px;font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;}
.status-pending{background:#fff3cd;color:#856404;}
.status-processing{background:#cfe2ff;color:#0a58ca;}
.status-shipped{background:#d1ecf1;color:#0c5460;}
.status-delivered{background:#d4edda;color:#155724;}
.status-cancelled{background:#f8d7da;color:#721c24;}
/* Quick actions */
.actions-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.action-btn{display:flex;align-items:center;gap:12px;padding:14px 16px;border:1.5px solid #e8e8e8;border-radius:12px;text-decoration:none;color:var(--dark);transition:all .25s;font-weight:600;font-size:13px;}
.action-btn:hover{border-color:var(--gold);color:var(--dark);background:#fffdf0;}
.action-btn i{width:32px;height:32px;background:linear-gradient(135deg,var(--gold),var(--gold2));border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--dark);font-size:13px;flex-shrink:0;}
@media(max-width:600px){.info-grid,.stats-row,.actions-grid{grid-template-columns:1fr;}.topbar{padding:0 16px;}.content{padding:16px 12px;}}
</style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
  <a href="index.php" class="topbar-brand">AURUM</a>
  <div class="topbar-right">
    <span class="topbar-name"><i class="fa-solid fa-user me-1"></i><?= htmlspecialchars($cust_name) ?></span>
    <a href="?logout=1" class="topbar-btn"><i class="fa-solid fa-sign-out-alt me-1"></i>Sign Out</a>
  </div>
</div>

<!-- Hero -->
<div class="hero-bar">
  <div class="hero-avatar"><?= strtoupper(substr($customer['first_name'],0,1)) ?></div>
  <div>
    <h1 class="hero-title">Welcome, <?= htmlspecialchars($customer['first_name']) ?>!</h1>
    <p class="hero-sub"><?= htmlspecialchars($customer['email']) ?> &nbsp;·&nbsp; Member since <?= date('M Y', strtotime($customer['created_at'])) ?></p>
  </div>
</div>

<div class="content">

  <!-- Stats -->
  <div class="stats-row">
    <div class="stat-box">
      <div class="num"><?= count($orders) ?></div>
      <div class="lbl">Total Orders</div>
    </div>
    <div class="stat-box">
      <div class="num"><?= count(array_filter($orders, fn($o)=>$o['status']==='delivered')) ?></div>
      <div class="lbl">Delivered</div>
    </div>
    <div class="stat-box">
      <div class="num">$<?= number_format(array_sum(array_column($orders,'total_amount')),0) ?></div>
      <div class="lbl">Total Spent</div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">

      <!-- Orders -->
      <div class="dash-card">
        <div class="dash-card-title"><i class="fa-solid fa-box"></i> My Orders</div>
        <?php if(empty($orders)): ?>
          <div style="text-align:center;padding:30px 0;color:#bbb;">
            <i class="fa-solid fa-box-open" style="font-size:36px;margin-bottom:12px;display:block;color:#ddd;"></i>
            <p style="font-size:14px;">You haven't placed any orders yet.</p>
            <a href="index.php" style="background:var(--gold);color:var(--dark);padding:9px 22px;border-radius:8px;text-decoration:none;font-weight:700;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Shop Now</a>
          </div>
        <?php else: ?>
          <div style="overflow-x:auto;">
            <table class="orders-table">
              <thead>
                <tr>
                  <th>Order #</th>
                  <th>Date</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($orders as $ord): ?>
                <tr>
                  <td><strong>#<?= $ord['id'] ?></strong></td>
                  <td><?= date('d M Y', strtotime($ord['created_at'])) ?></td>
                  <td><strong>$<?= number_format($ord['total_amount'],2) ?></strong></td>
                  <td>
                    <span class="status-badge status-<?= $ord['status'] ?>">
                      <?= ucfirst($ord['status']) ?>
                    </span>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

    </div>
    <div class="col-lg-4">

      <!-- Profile -->
      <div class="dash-card">
        <div class="dash-card-title"><i class="fa-solid fa-user"></i> My Profile</div>
        <div class="info-grid">
          <div class="info-item">
            <label>First Name</label>
            <span><?= htmlspecialchars($customer['first_name']) ?></span>
          </div>
          <div class="info-item">
            <label>Last Name</label>
            <span><?= htmlspecialchars($customer['last_name']) ?></span>
          </div>
          <div class="info-item" style="grid-column:1/-1">
            <label>Email</label>
            <span><?= htmlspecialchars($customer['email']) ?></span>
          </div>
          <div class="info-item" style="grid-column:1/-1">
            <label>Phone</label>
            <span><?= htmlspecialchars($customer['phone']) ?></span>
          </div>
          <?php if($customer['address']): ?>
          <div class="info-item" style="grid-column:1/-1">
            <label>Address</label>
            <span><?= htmlspecialchars($customer['address']) ?></span>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="dash-card">
        <div class="dash-card-title"><i class="fa-solid fa-bolt"></i> Quick Actions</div>
        <div class="actions-grid">
          <a href="index.php" class="action-btn">
            <i class="fa-solid fa-store"></i> Visit Store
          </a>
          <a href="index.php#products" class="action-btn">
            <i class="fa-solid fa-gem"></i> New Arrivals
          </a>
          <a href="checkout.php" class="action-btn">
            <i class="fa-solid fa-cart-shopping"></i> Checkout
          </a>
          <a href="?logout=1" class="action-btn" style="color:#dc3545;border-color:#f8d7da;">
            <i class="fa-solid fa-right-from-bracket" style="background:linear-gradient(135deg,#dc3545,#c82333);"></i> Sign Out
          </a>
        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>
