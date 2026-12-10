<?php
session_start();
require_once 'includes/db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout_submit'])) {
    $name         = trim($_POST['cust_name']         ?? '');
    $phone        = trim($_POST['cust_phone']        ?? '');
    $address      = trim($_POST['cust_address']      ?? '');
    $city         = trim($_POST['cust_city']         ?? '');
    $postal       = trim($_POST['cust_postal']       ?? '');
    $instructions = trim($_POST['cust_instructions'] ?? '');
    $payment      = trim($_POST['payment_method']    ?? 'COD');
    $cartData     = json_decode($_POST['cart_data']  ?? '[]', true);

    $errors = [];
    if (empty($name))        $errors[] = 'Full name is required.';
    if (strlen($phone) < 10) $errors[] = 'Please enter a valid phone number.';
    if (empty($address))     $errors[] = 'Street address is required.';
    if (empty($city))        $errors[] = 'City is required.';
    if (empty($cartData))    $errors[] = 'Your cart is empty.';

    if (empty($errors)) {
        $total = 0;
        foreach ($cartData as $item) $total += floatval($item['price']) * intval($item['qty'] ?? 1);
        $total_pkr = $total * 278;
        $qty_total = array_sum(array_column($cartData, 'qty'));
        $full_rmk  = 'Payment: ' . $payment . ($instructions ? ' | Note: ' . $instructions : '');

        $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_email, customer_address, work_phone, cell_phone, date_of_birth, category, quantity, remarks, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $dob = '2000-01-01'; $cat = 'Mixed';
        $stmt->bind_param("sssssssisi", $name, $city, $address, $postal, $phone, $dob, $cat, $qty_total, $full_rmk, $total_pkr);

        if ($stmt->execute()) {
            $orderId = $conn->insert_id;
            foreach ($cartData as $item) {
                $is = $conn->prepare("INSERT INTO order_items (order_id, product_name, product_price, quantity) VALUES (?, ?, ?, ?)");
                $pN = $item['name']; $pP = floatval($item['price']) * 278; $pQ = intval($item['qty'] ?? 1);
                $is->bind_param("isdi", $orderId, $pN, $pP, $pQ);
                $is->execute(); $is->close();
            }
            $stmt->close();
            header("Location: checkout.php?success=1&order=" . $orderId . "&pay=" . urlencode($payment));
            exit;
        }
        $stmt->close();
        $errors[] = 'Something went wrong. Please try again.';
    }
}

$showSuccess = isset($_GET['success']) && $_GET['success'] == '1';
$orderId     = intval($_GET['order'] ?? 0);
$payMethod   = htmlspecialchars($_GET['pay'] ?? 'COD');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AURUM | <?= $showSuccess ? 'Order Confirmed' : 'Checkout' ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --gold:    #c9a84c;
    --gold-lt: #e8cc80;
    --gold-dk: #9a700a;
    --dark:    #0e0e1a;
    --dark2:   #1a1a2e;
    --cream:   #faf7f2;
    --border:  #ede8df;
    --muted:   #9a9a9a;
    --white:   #ffffff;
}

html { scroll-behavior: smooth; }
body {
    background: var(--cream);
    font-family: 'Montserrat', sans-serif;
    color: var(--dark2);
    min-height: 100vh;
    overflow-x: hidden;
}

body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
    pointer-events: none;
    z-index: 0;
    opacity: 0.4;
}

.topbar {
    position: sticky; top: 0; z-index: 100;
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-bottom: 1px solid var(--border);
    padding: 0 40px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.topbar-logo {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.35rem;
    font-weight: 700;
    letter-spacing: 6px;
    text-transform: uppercase;
    color: var(--dark2);
    text-decoration: none;
}
.topbar-logo em { color: var(--gold); font-style: normal; }

.topbar-steps {
    display: flex;
    align-items: center;
    gap: 0;
}
.step {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.68rem;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    font-weight: 600;
    color: var(--muted);
    padding: 0 20px;
    position: relative;
}
.step.active { color: var(--dark2); }
.step.done   { color: var(--gold); }
.step-num {
    width: 22px; height: 22px;
    border-radius: 50%;
    border: 1.5px solid currentColor;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.65rem;
    font-weight: 700;
    flex-shrink: 0;
}
.step.done .step-num { background: var(--gold); border-color: var(--gold); color: #fff; }
.step-sep { color: var(--border); font-size: 0.7rem; }

.back-btn {
    display: flex; align-items: center; gap-8px;
    font-size: 0.72rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    text-decoration: none;
    gap: 8px;
    transition: color 0.2s;
    font-weight: 500;
}
.back-btn:hover { color: var(--gold); }

.page-grid {
    display: grid;
    grid-template-columns: 1fr 400px;
    min-height: calc(100vh - 64px);
    position: relative;
    z-index: 1;
}

.form-panel {
    padding: 56px 64px 80px;
    background: var(--cream);
}
.panel-label {
    font-size: 0.6rem;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--gold);
    font-weight: 600;
    margin-bottom: 10px;
}
.panel-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2.6rem;
    font-weight: 600;
    color: var(--dark2);
    line-height: 1.1;
    margin-bottom: 40px;
}
.panel-title em { font-style: italic; color: var(--gold); }

.form-section {
    margin-bottom: 36px;
}
.form-section-title {
    font-size: 0.62rem;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: var(--muted);
    font-weight: 600;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 10px;
}
.form-section-title i { color: var(--gold); font-size: 0.75rem; }

.field-row { display: grid; gap: 16px; margin-bottom: 16px; }
.field-row.cols-2 { grid-template-columns: 1fr 1fr; }
.field-row.cols-3 { grid-template-columns: 2fr 1fr; }

.field-wrap { display: flex; flex-direction: column; gap: 6px; }
.field-label {
    font-size: 0.68rem;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    font-weight: 600;
}
.field-label .req { color: var(--gold); }

.field-input {
    width: 100%;
    border: 1.5px solid var(--border);
    border-radius: 0;
    padding: 14px 16px;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.88rem;
    color: var(--dark2);
    background: #fff;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    -webkit-appearance: none;
}
.field-input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(201,168,76,0.1);
}
.field-input::placeholder { color: #c8c2b8; font-size: 0.82rem; }
textarea.field-input { resize: none; line-height: 1.6; }

.error-banner {
    background: #fff8f8;
    border-left: 3px solid #e05252;
    border-radius: 0 8px 8px 0;
    padding: 14px 18px;
    margin-bottom: 28px;
    font-size: 0.8rem;
    color: #b03030;
}
.error-banner div + div { margin-top: 4px; }

.pay-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.pay-card {
    position: relative;
    border: 1.5px solid var(--border);
    background: #fff;
    padding: 20px 16px;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
    text-align: center;
}
.pay-card:hover { border-color: var(--gold-lt); }
.pay-card.active {
    border-color: var(--gold);
    background: #fffdf5;
}
.pay-card.active::after {
    content: '✓';
    position: absolute;
    top: 8px; right: 10px;
    font-size: 0.7rem;
    color: var(--gold);
    font-weight: 700;
}
.pay-icon {
    font-size: 1.4rem;
    color: var(--gold);
    margin-bottom: 8px;
    display: block;
}
.pay-name {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--dark2);
    letter-spacing: 0.5px;
}
.pay-sub { font-size: 0.68rem; color: var(--muted); margin-top: 3px; }

.submit-wrap { margin-top: 40px; }
.btn-place-order {
    width: 100%;
    background: var(--dark2);
    color: var(--gold);
    border: none;
    padding: 18px 32px;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    cursor: pointer;
    transition: background 0.25s, color 0.25s, transform 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    position: relative;
    overflow: hidden;
}
.btn-place-order::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, var(--gold), var(--gold-lt));
    opacity: 0;
    transition: opacity 0.3s;
}
.btn-place-order:hover { color: #fff; transform: translateY(-1px); }
.btn-place-order:hover::before { opacity: 1; }
.btn-place-order span, .btn-place-order i { position: relative; z-index: 1; }
.btn-place-order:active { transform: translateY(0); }

.back-to-cart {
    display: block;
    text-align: center;
    margin-top: 16px;
    font-size: 0.72rem;
    color: var(--muted);
    text-decoration: none;
    letter-spacing: 1px;
    transition: color 0.2s;
}
.back-to-cart:hover { color: var(--gold); }

.trust-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 28px;
    margin-top: 28px;
    padding-top: 24px;
    border-top: 1px solid var(--border);
}
.trust-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.65rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: var(--muted);
    font-weight: 600;
}
.trust-item i { color: var(--gold); font-size: 0.85rem; }

.summary-panel {
    background: var(--dark2);
    padding: 56px 40px 80px;
    position: relative;
    overflow: hidden;
}
.summary-panel::before {
    content: '';
    position: absolute;
    top: -120px; right: -80px;
    width: 320px; height: 320px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(201,168,76,0.12), transparent 70%);
    pointer-events: none;
}
.summary-panel::after {
    content: '';
    position: absolute;
    bottom: -60px; left: -40px;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(201,168,76,0.08), transparent 70%);
    pointer-events: none;
}

.summary-label {
    font-size: 0.58rem;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--gold);
    font-weight: 600;
    margin-bottom: 8px;
}
.summary-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.6rem;
    font-weight: 600;
    color: #fff;
    margin-bottom: 36px;
    line-height: 1.2;
}

.cart-list { list-style: none; margin-bottom: 32px; }
.cart-list li {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 0;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    position: relative; z-index: 1;
}
.cart-list li:first-child { border-top: 1px solid rgba(255,255,255,0.06); }
.item-img {
    width: 52px; height: 52px;
    border-radius: 4px;
    object-fit: cover;
    background: rgba(255,255,255,0.06);
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    color: rgba(255,255,255,0.3);
    font-size: 1.2rem;
    overflow: hidden;
}
.item-img img { width: 100%; height: 100%; object-fit: cover; }
.item-info { flex: 1; min-width: 0; }
.item-name {
    font-size: 0.82rem;
    font-weight: 600;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 3px;
}
.item-qty {
    font-size: 0.68rem;
    color: rgba(255,255,255,0.4);
    letter-spacing: 0.5px;
}
.item-price {
    font-size: 0.84rem;
    font-weight: 700;
    color: var(--gold-lt);
    white-space: nowrap;
}

.totals-section { position: relative; z-index: 1; }
.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    font-size: 0.8rem;
    color: rgba(255,255,255,0.55);
    border-bottom: 1px solid rgba(255,255,255,0.05);
}
.total-row.grand {
    border-bottom: none;
    border-top: 1px solid rgba(201,168,76,0.3);
    margin-top: 6px;
    padding-top: 16px;
}
.total-row.grand .label { color: #fff; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.5px; }
.total-row.grand .val { color: var(--gold-lt); font-size: 1.2rem; font-weight: 800; font-family: 'Cormorant Garamond', serif; }

.empty-summary {
    text-align: center;
    padding: 40px 0;
    color: rgba(255,255,255,0.3);
    font-size: 0.82rem;
}
.empty-summary i { font-size: 2rem; margin-bottom: 12px; display: block; color: rgba(201,168,76,0.3); }

.success-page {
    min-height: calc(100vh - 64px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    position: relative; z-index: 1;
}
.success-card {
    background: #fff;
    max-width: 560px;
    width: 100%;
    padding: 64px 56px;
    text-align: center;
    position: relative;
    box-shadow: 0 24px 80px rgba(0,0,0,0.1);
}

.success-card::before, .success-card::after {
    content: '';
    position: absolute;
    width: 40px; height: 40px;
    border-color: var(--gold);
    border-style: solid;
}
.success-card::before { top: 16px; left: 16px; border-width: 1.5px 0 0 1.5px; }
.success-card::after  { bottom: 16px; right: 16px; border-width: 0 1.5px 1.5px 0; }

.success-ring {
    width: 100px; height: 100px;
    border-radius: 50%;
    border: 2px solid rgba(201,168,76,0.2);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 32px;
    position: relative;
    animation: ringAppear 0.6s ease forwards;
}
.success-ring::before {
    content: '';
    position: absolute;
    inset: 6px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold), var(--gold-lt));
    animation: scaleIn 0.5s 0.15s cubic-bezier(0.175,0.885,0.32,1.275) both;
}
.success-ring i {
    font-size: 2rem;
    color: #fff;
    position: relative; z-index: 1;
    animation: scaleIn 0.4s 0.3s ease both;
}
@keyframes ringAppear { from { transform: scale(0.5); opacity: 0; } to { transform: scale(1); opacity: 1; } }
@keyframes scaleIn   { from { transform: scale(0); opacity: 0; } to { transform: scale(1); opacity: 1; } }

.success-tag {
    font-size: 0.58rem;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: var(--gold);
    font-weight: 600;
    margin-bottom: 12px;
    animation: fadeUp 0.5s 0.5s ease both;
}
.success-heading {
    font-family: 'Cormorant Garamond', serif;
    font-size: 2.4rem;
    font-weight: 600;
    color: var(--dark2);
    line-height: 1.15;
    margin-bottom: 20px;
    animation: fadeUp 0.5s 0.6s ease both;
}
.success-heading em { font-style: italic; color: var(--gold); }

.order-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--cream);
    border: 1px solid var(--border);
    padding: 8px 20px;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--dark2);
    margin-bottom: 16px;
    letter-spacing: 1px;
    animation: fadeUp 0.5s 0.7s ease both;
}
.order-chip span { color: var(--gold); }

.success-meta {
    font-size: 0.8rem;
    color: var(--muted);
    line-height: 1.8;
    margin-bottom: 40px;
    animation: fadeUp 0.5s 0.8s ease both;
}

.success-actions {
    display: flex;
    gap: 12px;
    justify-content: center;
    animation: fadeUp 0.5s 0.9s ease both;
}
.btn-ghost {
    flex: 1;
    padding: 14px 20px;
    border: 1.5px solid var(--border);
    background: transparent;
    color: var(--dark2);
    font-family: 'Montserrat', sans-serif;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-decoration: none;
    transition: 0.2s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-ghost:hover { border-color: var(--gold); color: var(--gold); }
.btn-filled {
    flex: 1;
    padding: 14px 20px;
    background: var(--gold);
    border: 1.5px solid var(--gold);
    color: #fff;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    text-decoration: none;
    transition: 0.2s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
}
.btn-filled:hover { background: var(--gold-dk); border-color: var(--gold-dk); color: #fff; }

@keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }

@media (max-width: 900px) {
    .page-grid { grid-template-columns: 1fr; }
    .summary-panel { order: -1; padding: 32px 24px; }
    .summary-title { font-size: 1.2rem; margin-bottom: 20px; }
    .cart-list { margin-bottom: 16px; }
    .form-panel { padding: 36px 24px 60px; }
    .panel-title { font-size: 2rem; margin-bottom: 28px; }
    .topbar { padding: 0 20px; }
    .topbar-steps { display: none; }
    .success-card { padding: 48px 28px; }
    .success-heading { font-size: 1.9rem; }
    .success-actions { flex-direction: column; }
}
@media (max-width: 500px) {
    .field-row.cols-2, .field-row.cols-3 { grid-template-columns: 1fr; }
    .pay-grid { grid-template-columns: 1fr 1fr; }
    .trust-row { gap: 14px; flex-wrap: wrap; justify-content: center; }
    .form-panel { padding: 28px 16px 60px; }
    .summary-panel { padding: 28px 16px; }
    .success-card::before, .success-card::after { display: none; }
}
</style>
</head>
<body>

<nav class="topbar">
    <a href="index.php" class="topbar-logo">AU<em>RUM</em></a>
    <?php if (!$showSuccess): ?>
    <div class="topbar-steps">
        <div class="step done">
            <div class="step-num"><i class="fa fa-check" style="font-size:0.55rem;"></i></div>
            <span>Bag</span>
        </div>
        <div class="step-sep">—</div>
        <div class="step active">
            <div class="step-num">2</div>
            <span>Details</span>
        </div>
        <div class="step-sep">—</div>
        <div class="step">
            <div class="step-num">3</div>
            <span>Confirm</span>
        </div>
    </div>
    <?php endif; ?>
    <a href="index.php" class="back-btn"><i class="fa fa-arrow-left" style="font-size:0.65rem;"></i> Back to Store</a>
</nav>

<?php if ($showSuccess): ?>

<div class="success-page">
    <div class="success-card">
        <div class="success-ring"><i class="fa fa-check"></i></div>
        <div class="success-tag">Order Confirmed</div>
        <h1 class="success-heading">Thank you<br>for your order<em>.</em></h1>
        <?php if ($orderId): ?>
        <div class="order-chip">
            <i class="fa fa-receipt" style="color:var(--gold);font-size:0.75rem;"></i>
            Order <span>#<?= $orderId ?></span> has been placed
        </div>
        <?php endif; ?>
        <p class="success-meta">
            Payment method: <strong><?= $payMethod ?></strong><br>
            We'll prepare your order and reach out shortly.<br>
            <em style="color:var(--gold);">AURUM</em> — Luxe Cosmetics &amp; Jewelry ✨
        </p>
        <div class="success-actions">
            <a href="index.php" class="btn-ghost" onclick="clearAurumCart()">
                <i class="fa-solid fa-bag-shopping"></i> View Bag
            </a>
            <a href="index.php" class="btn-filled" onclick="clearAurumCart()">
                Continue Shopping <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>
<script>
function clearAurumCart() { localStorage.removeItem('aurum_cart'); }
clearAurumCart();
</script>

<?php else: ?>

<div class="page-grid">

    
    <div class="form-panel">
        <div class="panel-label">Step 2 of 3</div>
        <h1 class="panel-title">Delivery<br><em>Details</em></h1>

        <?php if (!empty($errors)): ?>
        <div class="error-banner">
            <?php foreach ($errors as $e): ?>
            <div><i class="fa fa-circle-exclamation" style="margin-right:8px;"></i><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form method="POST" id="coForm">
            <input type="hidden" name="checkout_submit" value="1">
            <input type="hidden" name="cart_data" id="cart_data_hidden">
            <input type="hidden" name="payment_method" id="pay_method_val" value="COD">

            
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-user"></i> Personal Information
                </div>
                <div class="field-row">
                    <div class="field-wrap">
                        <label class="field-label">Full Name <span class="req">*</span></label>
                        <input type="text" name="cust_name" class="field-input" placeholder="e.g. Ayesha Khan" required value="<?= htmlspecialchars($_POST['cust_name'] ?? '') ?>">
                    </div>
                </div>
                <div class="field-row">
                    <div class="field-wrap">
                        <label class="field-label">Phone Number <span class="req">*</span></label>
                        <input type="tel" name="cust_phone" class="field-input" placeholder="03XX-XXXXXXX" required value="<?= htmlspecialchars($_POST['cust_phone'] ?? '') ?>">
                    </div>
                </div>
            </div>

            
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-location-dot"></i> Delivery Address
                </div>
                <div class="field-row">
                    <div class="field-wrap">
                        <label class="field-label">Street Address <span class="req">*</span></label>
                        <input type="text" name="cust_address" class="field-input" placeholder="House #, Street, Area" required value="<?= htmlspecialchars($_POST['cust_address'] ?? '') ?>">
                    </div>
                </div>
                <div class="field-row cols-3">
                    <div class="field-wrap">
                        <label class="field-label">City <span class="req">*</span></label>
                        <input type="text" name="cust_city" class="field-input" placeholder="e.g. Karachi" required value="<?= htmlspecialchars($_POST['cust_city'] ?? '') ?>">
                    </div>
                    <div class="field-wrap">
                        <label class="field-label">Postal Code</label>
                        <input type="text" name="cust_postal" class="field-input" placeholder="74200" value="<?= htmlspecialchars($_POST['cust_postal'] ?? '') ?>">
                    </div>
                </div>
                <div class="field-row">
                    <div class="field-wrap">
                        <label class="field-label">Delivery Note <span style="color:var(--muted);font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
                        <textarea name="cust_instructions" class="field-input" rows="2" placeholder="e.g. Call before delivery, leave with guard..."><?= htmlspecialchars($_POST['cust_instructions'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-credit-card"></i> Payment Method
                </div>
                <div class="pay-grid">
                    <div class="pay-card active" id="payCOD" onclick="selectPay('COD')">
                        <i class="fa fa-money-bill-wave pay-icon"></i>
                        <div class="pay-name">Cash on Delivery</div>
                        <div class="pay-sub">Pay when received</div>
                    </div>
                    <div class="pay-card" id="payOnline" onclick="selectPay('Online')">
                        <i class="fa fa-credit-card pay-icon"></i>
                        <div class="pay-name">Online Payment</div>
                        <div class="pay-sub">Bank / EasyPaisa / JazzCash</div>
                    </div>
                </div>
            </div>

            
            <div class="submit-wrap">
                <button type="submit" class="btn-place-order" onclick="prepareCart()">
                    <span>Place Order</span>
                    <i class="fa fa-arrow-right"></i>
                </button>
                <a href="index.php" class="back-to-cart">← Return to shopping bag</a>

                <div class="trust-row">
                    <div class="trust-item"><i class="fa fa-lock"></i> Secure Checkout</div>
                    <div class="trust-item"><i class="fa fa-truck"></i> Fast Delivery</div>
                    <div class="trust-item"><i class="fa fa-star"></i> Genuine Products</div>
                </div>
            </div>
        </form>
    </div>

    
    <div class="summary-panel">
        <div class="summary-label">Your Selection</div>
        <div class="summary-title">Order Summary</div>

        <ul class="cart-list" id="summaryList">
            <li class="empty-summary">
                <i class="fa-solid fa-bag-shopping"></i>
                <div>Loading your items…</div>
            </li>
        </ul>

        <div class="totals-section" id="totalsSection" style="display:none;">
            <div class="total-row">
                <span class="label">Subtotal</span>
                <span class="val" id="subtotalVal">—</span>
            </div>
            <div class="total-row">
                <span class="label">Shipping</span>
                <span class="val" style="color:rgba(255,255,255,0.4);">FREE</span>
            </div>
            <div class="total-row grand">
                <span class="label">Total</span>
                <span class="val" id="grandTotal">—</span>
            </div>
        </div>
    </div>
</div>

<script>

function selectPay(method) {
    document.getElementById('pay_method_val').value = method;
    document.getElementById('payCOD').classList.toggle('active', method === 'COD');
    document.getElementById('payOnline').classList.toggle('active', method === 'Online');
}

function prepareCart() {
    var raw = localStorage.getItem('aurum_cart') || '[]';
    document.getElementById('cart_data_hidden').value = raw;
}

function renderSummary() {
    var cart = [];
    try { cart = JSON.parse(localStorage.getItem('aurum_cart') || '[]'); } catch(e) {}
    var list = document.getElementById('summaryList');
    var totals = document.getElementById('totalsSection');

    if (!cart || cart.length === 0) {
        list.innerHTML = '<li class="empty-summary"><i class="fa-solid fa-bag-shopping"></i><div>Your bag is empty.</div></li>';
        totals.style.display = 'none';
        return;
    }

    var html = '';
    var subtotal = 0;
    cart.forEach(function(item) {
        var qty   = parseInt(item.qty) || 1;
        var price = parseFloat(item.price) || 0;
        var pkr   = price * 278;
        var lineTotal = pkr * qty;
        subtotal += lineTotal;
        var imgHtml = item.image
            ? '<div class="item-img"><img src="' + item.image + '" alt=""></div>'
            : '<div class="item-img"><i class="fa-solid fa-sparkles"></i></div>';
        html += '<li>' + imgHtml +
            '<div class="item-info">' +
                '<div class="item-name">' + (item.name || 'Product') + '</div>' +
                '<div class="item-qty">Qty: ' + qty + '</div>' +
            '</div>' +
            '<div class="item-price">PKR ' + lineTotal.toLocaleString() + '</div>' +
        '</li>';
    });
    list.innerHTML = html;
    document.getElementById('subtotalVal').textContent = 'PKR ' + subtotal.toLocaleString();
    document.getElementById('grandTotal').textContent  = 'PKR ' + subtotal.toLocaleString();
    totals.style.display = 'block';
}

document.addEventListener('DOMContentLoaded', renderSummary);
</script>
<?php endif; ?>

</body>
</html>
