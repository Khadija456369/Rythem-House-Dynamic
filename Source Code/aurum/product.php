<?php
require_once 'includes/db_config.php';

$product = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
    }
    $stmt->close();
}

if (!$product) {
    header("Location: index.php");
    exit;
}

$related = [];
$rel_result = $conn->prepare("SELECT * FROM products WHERE category = ? AND id != ? AND is_active = 1 LIMIT 3");
$rel_result->bind_param("si", $product['category'], $product['id']);
$rel_result->execute();
$rel_data = $rel_result->get_result();
while ($r = $rel_data->fetch_assoc()) {
    $related[] = $r;
}
$rel_result->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> | AURUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .detail-img-wrap {
            border-radius: 18px;
            overflow: hidden;
            background: #faf8f5;
            box-shadow: 0 8px 40px rgba(197,160,89,0.13);
        }
        .detail-img-wrap img {
            width: 100%;
            height: 460px;
            object-fit: cover;
            display: block;
        }
        .detail-badge {
            display: inline-block;
            background: var(--blush);
            color: var(--gold);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 5px 16px;
            border-radius: 20px;
            margin-bottom: 14px;
        }
        .detail-badge.jewelry-tag { background: #f0ede6; }
        .detail-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.1;
            margin-bottom: 14px;
        }
        .detail-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gold);
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 18px;
        }
        .detail-desc {
            font-size: 1.05rem;
            color: #7a7a7a;
            line-height: 1.8;
            margin-bottom: 28px;
        }
        .btn-add-detail {
            background: white;
            color: var(--dark);
            border: 2px solid var(--dark);
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-size: 0.82rem;
            padding: 14px 38px;
            border-radius: 40px;
            transition: all 0.3s;
        }
        .btn-add-detail:hover {
            background: var(--dark);
            color: white;
        }
        .btn-add-detail.added {
            background: var(--gold);
            color: white;
            border-color: var(--gold);
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--gold);
            font-family: 'Montserrat', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: none;
            margin-bottom: 32px;
            transition: opacity 0.2s;
        }
        .back-link:hover { opacity: 0.75; color: var(--gold); }
        .detail-divider {
            width: 50px;
            height: 2px;
            background: linear-gradient(90deg, var(--gold), var(--gold-light));
            margin: 18px 0 22px;
        }
        .qty-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }
        .qty-btn {
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 1.5px solid #ddd;
            background: white;
            font-size: 1.1rem;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .qty-btn:hover { border-color: var(--gold); }
        .qty-num {
            font-size: 1.1rem;
            font-weight: 600;
            min-width: 28px;
            text-align: center;
        }
        .related-section { background: #faf8f5; padding: 60px 0; margin-top: 60px; }
        .related-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .toast-custom {
            position: fixed; bottom: 30px; right: 30px;
            background: var(--gold); color: #fff;
            padding: 12px 22px; border-radius: 30px;
            z-index: 9999; font-size: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            font-family: 'Montserrat', sans-serif;
            display: none;
        }
        .footer {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #fff;
            padding: 50px 80px 20px;
        }
        .footer-container {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 40px;
        }
        .footer-col {
            flex: 1;
            min-width: 220px;
        }
        .footer-col p {
            font-size: 14px;
            color: #ccc;
            margin: 8px 0;
        }
        .footer-col h3 {
            margin-bottom: 15px;
            font-size: 18px;
            border-bottom: 2px solid #f59e0b;
            display: inline-block;
            padding-bottom: 5px;
        }
        .footer-col ul {
            list-style: none;
            padding: 0;
        }
        .footer-col ul li {
            margin: 8px 0;
            cursor: pointer;
            color: #ddd;
            transition: 0.3s;
        }
        .footer-col ul li:hover {
            color: #f59e0b;
        }
        .social span {
            margin-right: 10px;
            cursor: pointer;
            font-size: 18px;
        }
        .newsletter {
            display: flex;
            margin-top: 10px;
        }
        .newsletter input {
            padding: 10px;
            border: none;
            outline: none;
            width: 70%;
            border-radius: 5px 0 0 5px;
        }
        .newsletter button {
            padding: 10px 15px;
            border: none;
            background: #f59e0b;
            color: #000;
            cursor: pointer;
            border-radius: 0 5px 5px 0;
        }
        .payments span {
            margin-right: 10px;
            font-size: 20px;
        }
        .footer-bottom {
            border-top: 1px solid #444;
            margin-top: 30px;
            padding-top: 15px;
            display: flex;
            justify-content: center;
            text-align: center;
            font-size: 13px;
            color: #aaa;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top aurum-nav py-3">
    <div class="container">
        <a class="navbar-brand logo-img-wrap" href="index.php">
            <img src="assets/images/logo1.png" alt="AURUM" width="100">
        </a>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php#shop">Categories</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php#about">Our Story</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="index.php#contact">Contact</a></li>
            </ul>
            <div class="nav-icons d-flex gap-4 align-items-center">
                <a href="index.php" class="position-relative text-dark" onclick="goToCart(event)">
                    <i class="fa-solid fa-bag-shopping fs-4"></i>
                    <span id="cart-count" class="badge rounded-pill bg-gold">0</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container py-5">
    <a href="javascript:history.back()" class="back-link">
        <i class="fa fa-arrow-left"></i> Back to Shop
    </a>
    <div class="row g-5 align-items-start">
        
        <div class="col-md-6">
            <div class="detail-img-wrap">
                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
        </div>
        
        <div class="col-md-6">
            <span class="detail-badge <?= $product['category'] === 'Jewelry' ? 'jewelry-tag' : '' ?>"><?= htmlspecialchars($product['category']) ?></span>
            <h1 class="detail-title"><?= htmlspecialchars($product['name']) ?></h1>
            <div class="detail-divider"></div>
            <div class="detail-price">PKR <?= number_format($product['price'] * 278, 0) ?></div>
            <p class="detail-desc"><?= htmlspecialchars($product['description']) ?></p>

            
            <div class="qty-wrap">
                <span style="font-family:'Montserrat',sans-serif;font-size:0.85rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;">Qty:</span>
                <button class="qty-btn" onclick="changeQty(-1)">−</button>
                <span class="qty-num" id="qty-display">1</span>
                <button class="qty-btn" onclick="changeQty(1)">+</button>
            </div>

            <div class="d-flex gap-3 flex-wrap">
                <button class="btn-add-detail" id="addBtn" onclick="addThisToCart()">
                    <i class="fa-solid fa-bag-shopping me-2"></i> Add to Bag
                </button>
                <a href="index.php" onclick="goToCart(event)" class="btn btn-gold px-4 py-2" style="border-radius:40px;font-family:'Montserrat',sans-serif;font-size:0.82rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;">
                    View Bag <i class="fa-solid fa-bag-shopping ms-2"></i>
                </a>
            </div>

            
            <div class="mt-4 pt-3 border-top">
                <div class="d-flex gap-4 flex-wrap" style="font-family:'Montserrat',sans-serif;font-size:0.78rem;color:#999;letter-spacing:0.5px;">
                    <span><i class="fa fa-shield-halved me-1" style="color:var(--gold)"></i> Authentic Product</span>
                    <span><i class="fa fa-truck me-1" style="color:var(--gold)"></i> Free Delivery over PKR 5000</span>
                    <span><i class="fa fa-rotate-left me-1" style="color:var(--gold)"></i> Easy Returns</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($related)): ?>
<div class="related-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">You May Also Like</div>
            <h2 class="related-title cormorant">Related Products</h2>
            <div class="gold-divider mx-auto mt-3"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($related as $rp): ?>
            <div class="col-md-4">
                <div class="prod-card">
                    <div class="prod-img-wrap">
                        <img src="<?= htmlspecialchars($rp['image_url']) ?>" alt="<?= htmlspecialchars($rp['name']) ?>" class="prod-img">
                        <div class="prod-hover-overlay">
                            <button class="btn btn-white-outline btn-sm px-4 me-2" onclick="addToCartSimple(<?= $rp['id'] ?>, '<?= addslashes(htmlspecialchars($rp['name'])) ?>', <?= $rp['price'] ?>, '<?= addslashes(htmlspecialchars($rp['image_url'])) ?>')">Add to Bag</button>
                            <a href="product.php?id=<?= $rp['id'] ?>" class="btn btn-outline-light btn-sm px-4">View Details</a>
                        </div>
                    </div>
                    <div class="prod-body">
                        <span class="prod-category-tag <?= $rp['category'] === 'Jewelry' ? 'jewelry-tag' : '' ?>"><?= htmlspecialchars($rp['category']) ?></span>
                        <h5 class="prod-title cormorant"><?= htmlspecialchars($rp['name']) ?></h5>
                        <p class="prod-desc"><?= htmlspecialchars($rp['description']) ?></p>
                        <div class="prod-price">PKR <?= number_format($rp['price'] * 278, 0) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<footer class="footer">
    <div class="footer-container">
        <div class="footer-col">
            <h2 style="color: white; font-family: 'Cormorant Garamond', serif; font-size: 32px; margin-bottom: 10px;">AURUM</h2>
            <p>AURUM — Since 2024, a modern luxury brand where beauty meets gold-standard craftsmanship. Born to redefine elegance, AURUM blends timeless style with contemporary trends, offering cosmetics and jewelry that inspire confidence and sophistication</p>
            <p>📍 ST-21,BlockA,NorthNazimabad,Karachi, Pakistan</p>
            <p>📞 +92 3711190646</p>
            <p>✉ info@AURUM.com</p>
            <div class="social">
                <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://youtube.com" target="_blank"><i class="fab fa-youtube"></i></a>
                <a href="https://linkedin.com" target="_blank"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=shop">Categories</a></li>
                <li><a href="index.php?page=about">Our Story</a></li>
                <li><a href="#" onclick="window.location='index.php?modal=contact'; return false;">Contact</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Products</h3>
            <ul>
                <li><a href="index.php?page=shop&category=Makeup">Luxury Cosmetics</a></li>
                <li><a href="index.php?page=shop&category=Jewelry">Handcrafted Jewelry</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h3>Newsletter</h3>
            <p>Subscribe to your newsletter to get updates on new products and exclusive offers</p>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> AURUM. All rights reserved.</p>
    </div>
</footer>

<div class="toast-custom" id="toastMsg"></div>

<script>
if (localStorage.getItem('aurum_cart_version') !== '3') {
    localStorage.removeItem('aurum_cart');
    localStorage.setItem('aurum_cart_version', '3');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>

    (function() {
        try {
            var raw = JSON.parse(localStorage.getItem('aurum_cart') || '[]');
            var bad = raw.some(function(i) { return !i.id || isNaN(parseFloat(i.price)); });
            if (bad) localStorage.removeItem('aurum_cart');
        } catch(e) { localStorage.removeItem('aurum_cart'); }
    })();
    let cart = JSON.parse(localStorage.getItem('aurum_cart') || '[]');
    let qty = 1;

    const cartBadge = document.getElementById('cart-count');
    if (cartBadge) cartBadge.innerText = cart.reduce((s, i) => s + i.qty, 0);

    function changeQty(delta) {
        qty = Math.max(1, qty + delta);
        document.getElementById('qty-display').innerText = qty;
    }

    function addThisToCart() {
        const name  = <?= json_encode($product['name']) ?>;
        const price = parseFloat(<?= $product['price'] ?>);
        const img   = <?= json_encode($product['image_url']) ?>;
        const id    = parseInt(<?= $product['id'] ?>);

        const existing = cart.find(i => parseInt(i.id) === id);
        if (existing) {
            existing.qty = (existing.qty || 1) + qty;
        } else {
            cart.push({ id: id, name: name, price: price, image: img, qty: qty });
        }
        localStorage.setItem('aurum_cart', JSON.stringify(cart));
        if (cartBadge) cartBadge.innerText = cart.reduce((s, i) => s + (parseInt(i.qty)||0), 0);

        const btn = document.getElementById('addBtn');
        btn.classList.add('added');
        btn.innerHTML = '<i class="fa fa-check me-2"></i> Added to Bag!';
        showToast(qty + 'x ' + name + ' added to bag!');
        setTimeout(() => {
            btn.classList.remove('added');
            btn.innerHTML = '<i class="fa-solid fa-bag-shopping me-2"></i> Add to Bag';
        }, 2000);
    }

    function addToCartSimple(id, name, price, img) {
        id    = parseInt(id);
        price = parseFloat(price);
        const existing = cart.find(i => parseInt(i.id) === id);
        if (existing) { existing.qty = (existing.qty||1) + 1; }
        else { cart.push({ id: id, name: name, price: price, image: img, qty: 1 }); }
        localStorage.setItem('aurum_cart', JSON.stringify(cart));
        if (cartBadge) cartBadge.innerText = cart.reduce((s,i) => s + (parseInt(i.qty)||0), 0);
        showToast(name + ' added to bag!');
    }

    function goToCart(e) {
        e.preventDefault();
        localStorage.setItem('aurum_goto', 'cart');
        window.location.href = 'index.php#cart';
    }

    function submitNewsletterProduct() {
        var input = document.getElementById('productNewsletterEmail');
        if (!input) return;
        var email = input.value.trim();
        if (!email) {
            showToast('Please enter your Gmail address.');
            return;
        }
        if (email.toLowerCase().includes('gmail')) {
            window.location.href = 'index.php';
        } else {
            showToast('Please enter a Gmail address.');
        }
    }

    function showToast(msg) {
        const t = document.getElementById('toastMsg');
        t.innerText = msg;
        t.style.display = 'block';
        setTimeout(() => t.style.display = 'none', 2500);
    }
</script>
</body>
</html>
