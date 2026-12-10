<?php
session_start();
require_once 'includes/db_config.php';

// Already logged in → redirect
if (!empty($_SESSION['customer_logged_in'])) {
    header('Location: customer_dashboard.php'); exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name']  ?? '');
    $email      = trim($_POST['email']      ?? '');
    $phone      = trim($_POST['phone']      ?? '');
    $password   = $_POST['password']        ?? '';
    $confirm    = $_POST['confirm_password'] ?? '';
    $address    = trim($_POST['address']    ?? '');

    // Validation
    if (!$first_name || !$last_name || !$email || !$phone || !$password) {
        $error = 'All required fields must be filled.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check duplicate email
        $chk = $conn->prepare("SELECT id FROM customers WHERE email = ?");
        $chk->bind_param("s", $email);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $error = 'This email is already registered. Please log in.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $conn->prepare("INSERT INTO customers (first_name, last_name, email, phone, password, address) VALUES (?,?,?,?,?,?)");
            $ins->bind_param("ssssss", $first_name, $last_name, $email, $phone, $hash, $address);
            if ($ins->execute()) {
                $new_id = $conn->insert_id;
                // Auto-login after registration
                $_SESSION['customer_id']         = $new_id;
                $_SESSION['customer_name']        = $first_name . ' ' . $last_name;
                $_SESSION['customer_email']       = $email;
                $_SESSION['customer_logged_in']   = true;
                header('Location: customer_dashboard.php');
                exit;
            } else {
                $error = 'Registration failed. Please try again.';
            }
            $ins->close();
        }
        $chk->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>AURUM — Create Account</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root{--gold:#d4af37;--gold2:#c39e2a;--dark:#0f172a;--dark2:#1e293b;}
*{box-sizing:border-box;}
body{font-family:'Montserrat',sans-serif;background:linear-gradient(135deg,var(--dark) 0%,var(--dark2) 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px 16px;}
.auth-card{background:#fff;border-radius:20px;box-shadow:0 24px 80px rgba(0,0,0,.45);width:100%;max-width:480px;overflow:hidden;}
.brand-header{background:linear-gradient(135deg,var(--dark) 0%,var(--dark2) 100%);padding:28px 40px 20px;text-align:center;}
.brand-logo{width:48px;height:48px;background:var(--gold);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;box-shadow:0 0 0 5px rgba(212,175,55,.2);}
.brand-logo i{color:var(--dark);font-size:20px;}
.brand-name{font-family:'Cormorant Garamond',serif;font-size:32px;font-weight:700;color:#fff;letter-spacing:4px;margin:0;}
.brand-sub{color:rgba(255,255,255,.4);font-size:10px;letter-spacing:3px;text-transform:uppercase;margin-top:3px;}
.section-title{font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--dark);margin:22px 0 14px;padding-bottom:8px;border-bottom:1px solid #f0f0f0;}
.card-body{padding:28px 36px;}
.form-label{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--dark);margin-bottom:5px;display:block;}
.form-control{border:1.5px solid #e8e8e8;border-radius:10px;padding:11px 14px;font-size:14px;width:100%;outline:none;transition:border-color .25s,box-shadow .25s;}
.form-control:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(212,175,55,.12);}
.input-icon{position:relative;}
.input-icon i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#ccc;font-size:13px;pointer-events:none;}
.input-icon .form-control{padding-left:38px;}
.btn-gold{width:100%;padding:14px;background:var(--gold);color:var(--dark);border:none;border-radius:10px;font-family:'Montserrat',sans-serif;font-weight:700;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer;transition:all .3s;margin-top:6px;}
.btn-gold:hover{background:var(--gold2);transform:translateY(-2px);box-shadow:0 10px 28px rgba(212,175,55,.35);}
.alert{border-radius:10px;font-size:13px;padding:10px 14px;margin-bottom:16px;}
.card-footer-links{padding:14px 36px 22px;text-align:center;border-top:1px solid #f5f5f5;}
.card-footer-links a{color:var(--gold);font-weight:600;font-size:12px;text-decoration:none;}
.card-footer-links a:hover{color:var(--gold2);text-decoration:underline;}
.optional-badge{font-size:9px;font-weight:400;color:#bbb;margin-left:4px;text-transform:lowercase;letter-spacing:0;}
@media(max-width:480px){.card-body,.card-footer-links{padding-left:20px;padding-right:20px;}}
</style>
</head>
<body>

<div class="auth-card">
  <!-- Brand -->
  <div class="brand-header">
    <div class="brand-logo"><i class="fa-solid fa-gem"></i></div>
    <h1 class="brand-name">AURUM</h1>
    <p class="brand-sub">Create Your Account</p>
  </div>

  <div class="card-body">

    <?php if($error): ?>
      <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation me-1"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">

      <!-- Personal Info -->
      <div class="section-title"><i class="fa-solid fa-user me-2" style="color:var(--gold)"></i>Personal Information</div>
      <div class="row g-3 mb-3">
        <div class="col-6">
          <label class="form-label">First Name *</label>
          <input type="text" name="first_name" class="form-control" placeholder="Ayesha" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
        </div>
        <div class="col-6">
          <label class="form-label">Last Name *</label>
          <input type="text" name="last_name" class="form-control" placeholder="Khan" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Email Address *</label>
        <div class="input-icon">
          <i class="fa-solid fa-envelope"></i>
          <input type="email" name="email" class="form-control" placeholder="your@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Phone Number *</label>
        <div class="input-icon">
          <i class="fa-solid fa-phone"></i>
          <input type="tel" name="phone" class="form-control" placeholder="03XX-XXXXXXX" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Address <span class="optional-badge">(optional)</span></label>
        <div class="input-icon">
          <i class="fa-solid fa-location-dot"></i>
          <input type="text" name="address" class="form-control" placeholder="Your delivery address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
        </div>
      </div>

      <!-- Security -->
      <div class="section-title"><i class="fa-solid fa-lock me-2" style="color:var(--gold)"></i>Account Security</div>
      <div class="mb-3">
        <label class="form-label">Password * <span class="optional-badge">(min 6 chars)</span></label>
        <div class="input-icon">
          <i class="fa-solid fa-lock"></i>
          <input type="password" name="password" class="form-control" placeholder="Create a password" required>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password *</label>
        <div class="input-icon">
          <i class="fa-solid fa-shield-halved"></i>
          <input type="password" name="confirm_password" class="form-control" placeholder="Re-enter password" required>
        </div>
      </div>

      <button type="submit" class="btn-gold">
        <i class="fa-solid fa-user-plus me-2"></i>Create My Account
      </button>
    </form>

  </div>

  <div class="card-footer-links">
    Already have an account?
    <a href="login.php?tab=customer" class="ms-1"><i class="fa-solid fa-sign-in-alt me-1"></i>Sign In</a>
    &nbsp;·&nbsp;
    <a href="index.php"><i class="fa-solid fa-arrow-left me-1"></i>Back to Store</a>
  </div>
</div>

</body>
</html>
