<?php
require_once 'includes/db_config.php';

$products = [];
$result = $conn->query("SELECT * FROM products WHERE is_active = 1 ORDER BY id ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AURUM | Luxe Cosmetics & Jewelry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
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

.logo {
    font-size: 28px;
    margin-bottom: 10px;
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

.footer-col a {
    color: #ddd;
    text-decoration: none;
    transition: 0.3s;
}

.footer-col a:hover {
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
        <a class="navbar-brand logo-img-wrap" href="#" onclick="showPage('home')">
            <img src="assets/images/logo1.png" alt="AURUM" width="100">
        </a>

        <div class="d-flex align-items-center gap-3 d-lg-none ms-auto">
            <a href="#" class="position-relative text-dark" onclick="showPage('cart')">
                <i class="fa-solid fa-bag-shopping fs-5"></i>
                <span id="cart-count" class="badge rounded-pill bg-gold" style="position:absolute;top:-6px;right:-8px;font-size:0.65rem;min-width:18px;height:18px;display:flex;align-items:center;justify-content:center;padding:0 4px;">0</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation" style="box-shadow:none;padding:6px 4px;">
                <span style="display:block;width:22px;height:2px;background:#1a1a2e;margin:5px 0;border-radius:2px;"></span>
                <span style="display:block;width:22px;height:2px;background:#1a1a2e;margin:5px 0;border-radius:2px;"></span>
                <span style="display:block;width:22px;height:2px;background:#1a1a2e;margin:5px 0;border-radius:2px;"></span>
            </button>
        </div>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link px-3" href="#" onclick="showPage('home')">Home</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#" onclick="showPage('shop')">Categories</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#" onclick="showPage('about')">Our Story</a></li>
                <li class="nav-item"><a class="nav-link px-3" href="#" onclick="new bootstrap.Modal(document.getElementById('contactModal')).show(); return false;">Contact</a></li>
            </ul>
            <div class="nav-icons d-none d-lg-flex gap-4 align-items-center">
                <div class="search-wrapper">
                    <input type="text" id="searchInput" placeholder="Search..." onkeyup="searchProducts()">
                    <i class="fa fa-search"></i>
                </div>
                <a href="#" class="position-relative text-dark" onclick="showPage('cart')">
                    <i class="fa-solid fa-bag-shopping fs-4"></i>
                    <span id="cart-count-desktop" class="badge rounded-pill bg-gold">0</span>
                </a>
                <a href="login.php" class="text-dark" title="Admin Login">
                    <i class="fa-solid fa-user-shield fs-4"></i>
                </a>
            </div>
        </div>
    </div>
</nav>

<div id="home-page" class="page-content">
    <header id="home-carousel" class="carousel slide carousel-fade pointer-event" data-bs-ride="carousel" data-bs-interval="3500">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="slide-overlay" style="background-image: url('https://glam.ph/cdn/shop/articles/shutterstock_1408306232.jpg?v=1730275754');"></div>
                <div class="carousel-caption-custom">
                    <p class="hero-eyebrow">Premium Collection 2026</p>
                    <h1 class="display-1 fw-bold cormorant">Define Your <span class="text-gold-gradient">Glow</span></h1>
                    <p class="fs-5 opacity-75 hero-sub">Premium makeup curated for the bold and the beautiful.</p>
                    <button class="btn btn-gold-outline px-5 py-3 mt-3" onclick="showPage('shop')">Explore Cosmetics</button>
                </div>
            </div>
            <div class="carousel-item">
                <div class="slide-overlay" style="background-image: url('https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?q=80&w=1600');"></div>
                <div class="carousel-caption-custom">
                    <p class="hero-eyebrow">Handcrafted Treasures</p>
                    <h1 class="display-1 fw-bold cormorant">Pure <span class="text-gold-gradient">Elegance</span></h1>
                    <p class="fs-5 opacity-75 hero-sub">Handcrafted kundan and gold plated jewelry pieces.</p>
                    <button class="btn btn-gold-outline px-5 py-3 mt-3" onclick="filterCategory('Jewelry')">View Jewelry</button>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#home-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#home-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </header>

    <section class="py-5 container text-center">
        <div class="section-label" data-aos="fade-up">Our World</div>
        <h2 class="cormorant section-title mb-5" data-aos="fade-up">Featured Categories</h2>
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up" onclick="filterCategory('Makeup')">
                <div class="category-card" style="background-image: url('https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=700&h=500&fit=crop')">
                    <div class="cat-overlay">
                        <span class="cat-eyebrow">Explore</span>
                        <h3 class="cormorant">Luxury Cosmetics</h3>
                        <span class="cat-cta">Shop Now &rarr;</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100" onclick="filterCategory('Jewelry')">
                <div class="category-card" style="background-image: url('https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=700&h=500&fit=crop')">
                    <div class="cat-overlay">
                        <span class="cat-eyebrow">Discover</span>
                        <h3 class="cormorant">Handcraft Jewelry</h3>
                        <span class="cat-cta">Shop Now &rarr;</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="our-story-home py-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="story-img-wrap">
                        <img src="https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?w=700&h=550&fit=crop" class="img-fluid rounded-4 shadow-lg story-main-img" alt="Our Story">
                        <div class="story-badge">
                            <span class="story-badge-num">2018</span>
                            <span class="story-badge-text">Est.</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <div class="section-label">Who We Are</div>
                    <h2 class="cormorant display-4 mb-3">Our Story</h2>
                    <div class="gold-divider mb-4"></div>
                    <p class="text-muted lh-lg mb-3">AURUM was born from a deep love for beauty and artistry. Founded in 2018, we set out to create a space where luxury cosmetics and handcrafted jewelry meet.</p>
                    <p class="text-muted lh-lg mb-4">From rich, long-lasting lipsticks to delicately crafted gold earrings — every AURUM piece is chosen with intention, elegance, and you in mind.</p>
                    <button class="btn btn-dark-aurum px-4 py-2" onclick="showPage('about')">Read Full Story &rarr;</button>
                </div>
            </div>
        </div>
    </section>
</div>

<div id="shop-page" class="page-content" style="display:none;">
    <div class="shop-hero text-center py-5">
        <div class="section-label">Discover</div>
        <h2 class="cormorant display-3">Our Categories</h2>
        <div class="gold-divider mx-auto mt-3"></div>
    </div>
    <div class="container mt-5 pt-4">
        <div class="d-flex justify-content-center mb-4 gap-3 flex-wrap">
            <button class="btn filter-btn active-filter rounded-pill px-4" onclick="filterCategory('all'); setActiveFilter(this)">All</button>
            <button class="btn filter-btn rounded-pill px-4" onclick="filterCategory('Makeup'); setActiveFilter(this)">Makeup</button>
            <button class="btn filter-btn rounded-pill px-4" onclick="filterCategory('Jewelry'); setActiveFilter(this)">Jewelry</button>
        </div>
        <div class="row g-4" id="products-grid">
            <?php foreach ($products as $product): ?>
            <div class="col-md-4 col-sm-6 product-card" data-category="<?= htmlspecialchars($product['category']) ?>" data-id="<?= $product['id'] ?>">
                <div class="prod-card">
                    <div class="prod-img-wrap">
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="prod-img">
                        <div class="prod-hover-overlay">
                            <button class="btn btn-outline-light btn-sm px-4 me-2" onclick="addToCart(<?= $product['id'] ?>, '<?= addslashes(htmlspecialchars($product['name'])) ?>', <?= $product['price'] ?>, '<?= addslashes(htmlspecialchars($product['image_url'])) ?>')">Add to Bag</button>
                            <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-outline-light btn-sm px-4">View Details</a>
                        </div>
                    </div>
                    <div class="prod-body">
                        <span class="prod-category-tag <?= $product['category'] === 'Jewelry' ? 'jewelry-tag' : '' ?>"><?= htmlspecialchars($product['category']) ?></span>
                        <h5 class="prod-title cormorant"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="prod-desc"><?= htmlspecialchars($product['description']) ?></p>
                        <div class="prod-price">PKR <?= number_format($product['price'] * 278, 0) ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div id="about-page" class="page-content" style="display:none;">
    <div class="about-hero text-center py-5">
        <div class="section-label">Who We Are</div>
        <h1 class="cormorant display-3 fw-bold">Our Story</h1>
        <div class="gold-divider mx-auto mt-3"></div>
    </div>
    <div class="container pb-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="section-label">Exclusively Yours</div>
            <h2 class="cormorant fw-bold" style="font-size:2.5rem;">Our Signature Products</h2>
            <div class="gold-divider mx-auto mt-3 mb-4"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($products as $p): ?>
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="sig-card">
                    <div class="sig-img-wrap">
                        <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="sig-img">
                        <div class="sig-img-label <?= $p['category'] === 'Jewelry' ? 'jewelry-label' : '' ?>"><?= htmlspecialchars($p['category']) ?></div>
                    </div>
                    <div class="sig-body">
                        <h4 class="cormorant sig-title"><?= htmlspecialchars($p['name']) ?></h4>
                        <p class="sig-desc"><?= htmlspecialchars($p['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold" style="color:var(--gold)">PKR <?= number_format($p['price'] * 278, 0) ?></span>
                            <button class="btn btn-gold btn-sm px-3" onclick="addToCart(<?= $p['id'] ?>, '<?= addslashes(htmlspecialchars($p['name'])) ?>', <?= $p['price'] ?>, '<?= addslashes(htmlspecialchars($p['image_url'])) ?>')">Add to Bag</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div id="contact-page" class="page-content" style="display:none;">
    <div class="container py-5">
        <div class="text-center mb-5">
            <div class="section-label">Say Hello</div>
            <h2 class="cormorant display-4">Get In Touch</h2>
            <div class="gold-divider mx-auto mt-3"></div>
        </div>
        <div class="bg-white p-5 shadow rounded-4 max-width-700 mx-auto">
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
                $name    = trim($_POST['contactName'] ?? '');
                $email   = trim($_POST['contactEmail'] ?? '');
                $message = trim($_POST['contactMsg'] ?? '');
                $errors  = [];

                if (empty($name))                              $errors[] = 'Name required';
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
                if (empty($message))                           $errors[] = 'Message required';

                if (empty($errors)) {
                    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $name, $email, $message);
                    if ($stmt->execute()) {
                        echo '<div class="alert alert-success">Message sent successfully! We will get back to you soon.</div>';
                        echo '<script>localStorage.setItem("aurum_goto", "contact");</script>';
                    }
                    $stmt->close();
                } else {
                    foreach ($errors as $err) {
                        echo '<div class="alert alert-danger">' . htmlspecialchars($err) . '</div>';
                    }
                }
            }
            ?>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="contactName" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="contactEmail" class="form-control" placeholder="Email" required>
                    </div>
                    <div class="col-12">
                        <textarea name="contactMsg" class="form-control" rows="4" placeholder="How can we help?" required></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="contact_submit" class="btn btn-dark w-100 py-3">Send Message</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="cart-page" class="page-content" style="display:none;">
    <div class="container py-5" style="max-width:780px;">
        <div class="section-label text-center">Your Selection</div>
        <h2 class="cormorant text-center mb-4" style="font-size:2.4rem;">Your Bag</h2>
        <div class="bg-white shadow rounded-4 p-4">
            <div id="cart-items" class="mb-3"></div>
            <div style="border-top:2px solid #f0ece5;padding-top:18px;margin-top:8px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span style="font-family:Montserrat,sans-serif;font-size:0.82rem;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:#999;">Order Total</span>
                    <span id="cart-total" style="font-family:Montserrat,sans-serif;font-size:1.4rem;font-weight:700;color:#b8860b;">PKR 0</span>
                </div>
                <button class="btn btn-gold w-100 py-3" style="font-family:Montserrat,sans-serif;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;font-size:0.85rem;border-radius:40px;" onclick="goToCheckout()">Proceed to Checkout <i class="fa fa-arrow-right ms-2"></i></button>
                <button class="btn w-100 mt-2 py-2" style="font-family:Montserrat,sans-serif;font-size:0.8rem;color:#999;border:none;background:none;" onclick="showPage('shop')">← Continue Shopping</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title cormorant fs-3" id="modalProductName"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-4">
                    <div class="col-md-5">
                        <img id="modalProductImg" src="" alt="" class="img-fluid rounded-3 w-100" style="object-fit:cover;height:300px;">
                    </div>
                    <div class="col-md-7">
                        <span id="modalProductCat" class="prod-category-tag mb-2 d-inline-block"></span>
                        <h3 class="cormorant" id="modalProductTitle"></h3>
                        <p class="text-muted" id="modalProductDesc"></p>
                        <div class="fs-3 fw-bold mb-3" style="color:var(--gold)" id="modalProductPrice"></div>
                        <button class="btn btn-gold px-5 py-2" id="modalAddToCart">Add to Bag</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title cormorant fs-3">Get In Touch</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
                    $name    = trim($_POST['contactName'] ?? '');
                    $email   = trim($_POST['contactEmail'] ?? '');
                    $message = trim($_POST['contactMsg'] ?? '');
                    $errors  = [];

                    if (empty($name))                              $errors[] = 'Name required';
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
                    if (empty($message))                           $errors[] = 'Message required';

                    if (empty($errors)) {
                        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
                        $stmt->bind_param("sss", $name, $email, $message);
                        if ($stmt->execute()) {
                            echo '<div class="alert alert-success">Message sent successfully! We will get back to you soon.</div>';
                            echo '<script>localStorage.setItem("aurum_goto", "contact");</script>';
                        }
                        $stmt->close();
                    } else {
                        foreach ($errors as $err) {
                            echo '<div class="alert alert-danger">' . htmlspecialchars($err) . '</div>';
                        }
                    }
                }
                ?>
                <div id="contactMessages"></div>
                <form id="contactForm" method="POST">
                    <div class="mb-3">
                        <input type="text" name="contactName" class="form-control" placeholder="Your Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="contactEmail" class="form-control" placeholder="Your Email" required>
                    </div>
                    <div class="mb-3">
                        <textarea name="contactMsg" class="form-control" rows="3" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" name="contact_submit" class="btn btn-gold w-100 py-2">Send Message</button>
                </form>
            </div>
            
            <script>
            document.getElementById('contactForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const messagesDiv = document.getElementById('contactMessages');
                
                fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(html => {
                    // Hide form
                    document.getElementById('contactForm').style.display = 'none';
                    
                    // Show unique success message
                    messagesDiv.innerHTML = `
                        <div style="text-align:center; padding: 30px 20px;">
                            <div style="font-size:3rem; margin-bottom:15px;">✓</div>
                            <h5 style="color: var(--gold); font-weight:700; margin-bottom:10px;">Message Received!</h5>
                            <p style="color:#666; margin-bottom:5px;">Thank you for reaching out to AURUM.</p>
                            <p style="color:#999; font-size:0.9rem;">We'll get back to you shortly.</p>
                        </div>
                    `;
                    
                    // Auto close modal after 3 seconds
                    setTimeout(() => {
                        bootstrap.Modal.getInstance(document.getElementById('contactModal')).hide();
                        document.getElementById('contactForm').style.display = 'block';
                        messagesDiv.innerHTML = '';
                    }, 3000);
                })
                .catch(error => {
                    messagesDiv.innerHTML = '<div class="alert alert-danger">Error sending message. Please try again.</div>';
                });
            });
            </script>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="footer-container">

        <div class="footer-col">
            <h2 style="color: white; font-family: 'Cormorant Garamond', serif; font-size: 32px; margin-bottom: 10px;">AURUM</h2>
            <p>
              AURUM — Since 2024, a modern luxury brand where beauty meets gold-standard craftsmanship. Born to redefine elegance, AURUM blends timeless style with contemporary trends, offering cosmetics and jewelry that inspire confidence and sophistication
            </p>
            <p>📍 ST-21,BlockA,NorthNazimabad,Karachi, Pakistan</p>
            <p>📞 +92 3711190646</p>
            <p>✉ info@AURUM.com</p>

            <div class="social">
                <a href="https://facebook.com" target="_blank" class="social-circle"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com" target="_blank" class="social-circle"><i class="fab fa-instagram"></i></a>
                <a href="https://twitter.com" target="_blank" class="social-circle"><i class="fab fa-twitter"></i></a>
                <a href="https://youtube.com" target="_blank" class="social-circle"><i class="fab fa-youtube"></i></a>
                <a href="https://linkedin.com" target="_blank" class="social-circle"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>

        <div class="footer-col">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="#" onclick="showPage('home'); return false;">Home</a></li>
                <li><a href="#" onclick="showPage('shop'); return false;">Categories</a></li>
                <li><a href="#" onclick="showPage('about'); return false;">Our Story</a></li>
                <li><a href="#" onclick="new bootstrap.Modal(document.getElementById('contactModal')).show(); return false;">Contact</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h3>Products</h3>
            <ul>
                <li><a href="#" onclick="filterCategory('Makeup'); return false;">Luxury Cosmetics</a></li>
                <li><a href="#" onclick="filterCategory('Jewelry'); return false;">Handcrafted Jewelry</a></li>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
if (localStorage.getItem('aurum_cart_version') !== '3') {
    localStorage.removeItem('aurum_cart');
    localStorage.setItem('aurum_cart_version', '3');
}
</script>
<script src="assets/js/script.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    document.addEventListener('DOMContentLoaded', function() {
        // Handle query parameters from product page links
        var params = new URLSearchParams(window.location.search);
        var page = params.get('page');
        var category = params.get('category');
        var modal = params.get('modal');

        // Open modal if requested
        if (modal === 'contact') {
            var contactModal = document.getElementById('contactModal');
            if (contactModal) {
                setTimeout(function() {
                    new bootstrap.Modal(contactModal).show();
                }, 100);
            }
        }

        // Show specific page
        if (page) {
            showPage(page);
            if (category && page === 'shop') {
                filterCategory(category);
            }
        } else {
            // Check localStorage for previous navigation
            const goTo = localStorage.getItem('aurum_goto');
            if (goTo) {
                localStorage.removeItem('aurum_goto');
                showPage(goTo);
            }
        }

        // Apply search query if present
        var search = params.get('search');
        if (search) {
            var input = document.getElementById('searchInput');
            if (input) {
                input.value = search;
            }
            showPage('shop');
            if (typeof searchProducts === 'function') {
                searchProducts();
            }
        }
    });

    function viewProductModal(id, name, price, category, desc, img) {
        document.getElementById('modalProductName').innerText = name;
        document.getElementById('modalProductTitle').innerText = name;
        document.getElementById('modalProductPrice').innerText = 'PKR ' + Math.round(parseFloat(price) * 278).toLocaleString();
        document.getElementById('modalProductCat').innerText = category;
        document.getElementById('modalProductDesc').innerText = desc;
        document.getElementById('modalProductImg').src = img;
        document.getElementById('modalAddToCart').onclick = function() {
            addToCart(id, name, price);
            bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
        };
        new bootstrap.Modal(document.getElementById('productModal')).show();
    }
</script>
</body>
</html>
