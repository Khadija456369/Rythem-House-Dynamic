<?php
session_start();
require_once 'includes/db_config.php';

$error_admin    = '';
$error_customer = '';
$active_tab     = (isset($_GET['tab']) && $_GET['tab'] === 'customer') ? 'customer' : 'admin';

// ── ADMIN LOGIN
if (isset($_POST['admin_login'])) {
    $active_tab = 'admin';
    $username   = trim($_POST['username'] ?? '');
    $password   = trim($_POST['password'] ?? '');
    if (empty($username) || empty($password)) {
        $error_admin = 'Username and password are required.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['admin_id']        = $user['id'];
                $_SESSION['admin_username']  = $user['username'];
                $_SESSION['admin_logged_in'] = true;
                header('Location: admin/dashboard.php');
                exit;
            } else { $error_admin = 'Incorrect password.'; }
        } else { $error_admin = 'Admin account not found.'; }
        $stmt->close();
    }
}

// ── CUSTOMER LOGIN
if (isset($_POST['customer_login'])) {
    $active_tab = 'customer';
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (empty($email) || empty($password)) {
        $error_customer = 'Email and password are required.';
    } else {
        $stmt = $conn->prepare("SELECT id, first_name, last_name, email, password FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows === 1) {
            $cust = $result->fetch_assoc();
            if (password_verify($password, $cust['password'])) {
                $_SESSION['customer_id']         = $cust['id'];
                $_SESSION['customer_name']        = $cust['first_name'] . ' ' . $cust['last_name'];
                $_SESSION['customer_email']       = $cust['email'];
                $_SESSION['customer_logged_in']   = true;
                header('Location: customer_dashboard.php');
                exit;
            } else { $error_customer = 'Incorrect password.'; }
        } else { $error_customer = 'No account found with this email.'; }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>AURUM — Sign In</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root{--gold:#d4af37;--gold2:#c39e2a;--dark:#0f172a;--dark2:#1e293b;}
*{box-sizing:border-box;}
body{font-family:'Montserrat',sans-serif;background:linear-gradient(135deg,var(--dark) 0%,var(--dark2) 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
.auth-card{background:#fff;border-radius:20px;box-shadow:0 24px 80px rgba(0,0,0,.45);width:100%;max-width:440px;overflow:hidden;}
.brand-header{background:linear-gradient(135deg,var(--dark) 0%,var(--dark2) 100%);padding:30px 40px 22px;text-align:center;}
.brand-logo{width:52px;height:52px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;box-shadow:0 0 0 6px rgba(212,175,55,.2);}
.brand-logo i{color:var(--dark);font-size:22px;}
.brand-name{font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:700;color:#fff;letter-spacing:4px;margin:0;}
.brand-sub{color:rgba(255,255,255,.4);font-size:10px;letter-spacing:3px;text-transform:uppercase;margin-top:3px;}
.tab-switcher{display:grid;grid-template-columns:1fr 1fr;border-bottom:1px solid #f0f0f0;}
.tab-btn{padding:14px;background:none;border:none;font-family:'Montserrat',sans-serif;font-size:11px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#bbb;cursor:pointer;border-bottom:2.5px solid transparent;transition:all .25s;}
.tab-btn.active{color:var(--dark);border-bottom-color:var(--gold);}
.tab-btn i{margin-right:5px;}
.card-body{padding:30px 36px;}
.form-label{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--dark);margin-bottom:6px;display:block;}
.form-control{border:1.5px solid #e8e8e8;border-radius:10px;padding:11px 14px;font-size:14px;width:100%;outline:none;transition:border-color .25s,box-shadow .25s;}
.form-control:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(212,175,55,.12);}
.input-icon{position:relative;}
.input-icon i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#ccc;font-size:13px;pointer-events:none;}
.input-icon .form-control{padding-left:38px;}
.btn-gold{width:100%;padding:13px;background:var(--gold);color:var(--dark);border:none;border-radius:10px;font-family:'Montserrat',sans-serif;font-weight:700;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;transition:all .3s;margin-top:4px;}
.btn-gold:hover{background:var(--gold2);transform:translateY(-2px);box-shadow:0 10px 28px rgba(212,175,55,.35);}
.btn-outline-gold{width:100%;padding:12px;background:transparent;color:var(--dark);border:1.5px solid var(--gold);border-radius:10px;font-family:'Montserrat',sans-serif;font-weight:700;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;text-decoration:none;display:block;text-align:center;transition:all .3s;}
.btn-outline-gold:hover{background:var(--gold);color:var(--dark);transform:translateY(-2px);}
.alert{border-radius:10px;font-size:13px;padding:10px 14px;margin-bottom:16px;}
.divider{display:flex;align-items:center;gap:12px;margin:18px 0;color:#ccc;font-size:10px;letter-spacing:1px;text-transform:uppercase;}
.divider::before,.divider::after{content:'';flex:1;height:1px;background:#ebebeb;}
.card-footer-links{padding:14px 36px 22px;text-align:center;border-top:1px solid #f5f5f5;}
.card-footer-links a{color:var(--gold);font-weight:600;font-size:12px;text-decoration:none;}
.card-footer-links a:hover{color:var(--gold2);text-decoration:underline;}
.tab-pane{display:none;}
.tab-pane.active{display:block;}
@media(max-width:480px){.card-body,.card-footer-links{padding-left:22px;padding-right:22px;}}
</style>
</head>
<body>

<div class="auth-card">
  <!-- Brand -->
  <div class="brand-header">
    <div class="brand-logo"><i class="fa-solid fa-gem"></i></div>
    <h1 class="brand-name">AURUM</h1>
    <p class="brand-sub">Luxe Cosmetics &amp; Jewelry</p>
  </div>

  <!-- Tabs -->
  <div class="tab-switcher">
    <button class="tab-btn <?= $active_tab==='admin'?'active':'' ?>" onclick="switchTab('admin')" id="tab-admin">
      <i class="fa-solid fa-lock"></i> Admin
    </button>
    <button class="tab-btn <?= $active_tab==='customer'?'active':'' ?>" onclick="switchTab('customer')" id="tab-customer">
      <i class="fa-solid fa-user"></i> Customer
    </button>
  </div>

  <div class="card-body">

    <!-- ADMIN PANE -->
    <div class="tab-pane <?= $active_tab==='admin'?'active':'' ?>" id="pane-admin">
      <p style="font-size:11px;color:#bbb;text-align:center;margin-bottom:18px;letter-spacing:.5px;">Restricted — Admin access only</p>
      <?php if($error_admin): ?>
        <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-1"></i><?= htmlspecialchars($error_admin) ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <div class="input-icon">
            <i class="fa-solid fa-user"></i>
            <input type="text" name="username" class="form-control" placeholder="Admin username" required autocomplete="off">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="input-icon">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
          </div>
        </div>
        <button type="submit" name="admin_login" class="btn-gold">
          <i class="fa-solid fa-sign-in-alt me-2"></i>Login to Admin Panel
        </button>
      </form>
    </div>

    <!-- CUSTOMER PANE -->
    <div class="tab-pane <?= $active_tab==='customer'?'active':'' ?>" id="pane-customer">
      <p style="font-size:11px;color:#bbb;text-align:center;margin-bottom:18px;letter-spacing:.5px;">Sign in to your AURUM account</p>
      <?php if($error_customer): ?>
        <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-1"></i><?= htmlspecialchars($error_customer) ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <div class="input-icon">
            <i class="fa-solid fa-envelope"></i>
            <input type="email" name="email" class="form-control" placeholder="your@email.com" required autocomplete="email">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <div class="input-icon">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" class="form-control" placeholder="Your password" required>
          </div>
        </div>
        <button type="submit" name="customer_login" class="btn-gold">
          <i class="fa-solid fa-sign-in-alt me-2"></i>Sign In
        </button>
      </form>
      <div class="divider">new here?</div>
      <a href="register.php" class="btn-outline-gold">
        <i class="fa-solid fa-user-plus me-2"></i>Create an Account
      </a>
    </div>

  </div>

  <div class="card-footer-links">
    <a href="index.php"><i class="fa-solid fa-arrow-left me-1"></i>Back to Store</a>
  </div>
</div>

<script>
function switchTab(tab){
  ['admin','customer'].forEach(t=>{
    document.getElementById('tab-'+t).classList.toggle('active', t===tab);
    document.getElementById('pane-'+t).classList.toggle('active', t===tab);
  });
}
</script>
</body>
</html>
