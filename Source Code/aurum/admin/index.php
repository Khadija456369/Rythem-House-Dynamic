<?php
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

require_once '../includes/db_config.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, username, password FROM admin_users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid username or password!';
            }
        } else {
            $error = 'Invalid username or password!';
        }
        $stmt->close();
    } else {
        $error = 'Please enter username and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURUM Admin - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --gold: #c5a059; }
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; display: flex; align-items: center; font-family: 'Montserrat', sans-serif; }
        .login-card { background: white; border-radius: 16px; padding: 50px 40px; box-shadow: 0 25px 60px rgba(0,0,0,0.3); max-width: 420px; width: 100%; }
        .brand-title { font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; color: var(--gold); letter-spacing: 5px; text-align: center; margin-bottom: 5px; }
        .brand-sub { text-align: center; font-size: 0.7rem; letter-spacing: 4px; text-transform: uppercase; color: #999; margin-bottom: 35px; }
        .form-control { border: 1.5px solid #e8e0d0; padding: 12px 16px; border-radius: 8px; }
        .form-control:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(197,160,89,0.1); }
        .btn-login { background: linear-gradient(135deg, var(--gold), #b08a40); color: white; border: none; padding: 13px; border-radius: 8px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; font-size: 0.8rem; }
        .btn-login:hover { background: linear-gradient(135deg, #b08a40, #8b6914); color: white; }
        .admin-badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(197,160,89,0.1); border-radius: 30px; padding: 6px 16px; margin-bottom: 25px; font-size: 0.75rem; color: var(--gold); font-weight: 600; letter-spacing: 1px; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="login-card">
                <div class="text-center">
                    <div class="brand-title">AURUM</div>
                    <div class="brand-sub">Luxe Cosmetics & Jewelry</div>
                    <span class="admin-badge">
                        <i>🔐</i> Admin Panel
                    </span>
                </div>
                
                <?php if (!empty($error)): ?>
                <div class="alert alert-danger" style="font-size:0.85rem;"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label" style="font-size:0.8rem;font-weight:600;letter-spacing:1px;">USERNAME</label>
                        <input type="text" name="username" class="form-control" placeholder="Enter username" required
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label" style="font-size:0.8rem;font-weight:600;letter-spacing:1px;">PASSWORD</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>
                    <button type="submit" class="btn btn-login w-100">Login to Admin Panel</button>
                </form>
                
                <p class="text-center mt-4 mb-0" style="font-size:0.75rem;color:#999;">
                    Default: admin / password<br>
                    <a href="../index.php" style="color:var(--gold);">← Back to Website</a>
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
