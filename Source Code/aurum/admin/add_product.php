<?php
session_start();
require_once '../includes/db_config.php';
$page_title = 'Add Product';
include 'header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $category    = $_POST['category'] ?? '';
    $image_url   = trim($_POST['image_url'] ?? '');
    $stock       = intval($_POST['stock'] ?? 100);

    $image_path = '';

    if (empty($name) || empty($category) || $price <= 0) {
        $error = 'Name, category and a valid price are required.';
    } else {
        if (!empty($image_url) && filter_var($image_url, FILTER_VALIDATE_URL)) {
            $image_path = $image_url;
        } else {
            $error = 'Please enter a valid image URL.';
        }

        if (empty($error)) {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, image_url, stock) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image_path, $stock);
            if ($stmt->execute()) {
                header('Location: products.php?msg=added');
                exit;
            } else {
                $error = 'Failed to add product. Please try again.';
            }
            $stmt->close();
        }
    }
}
?>

<div class="admin-content">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="products.php" class="btn btn-sm btn-outline-secondary"><i class="fa fa-arrow-left"></i></a>
        <div>
            <h4 class="mb-0 fw-bold">Add New Product</h4>
            <p class="text-muted mb-0" style="font-size:0.85rem;">Fill in the details below</p>
        </div>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="bg-white rounded-3 shadow-sm p-4" style="max-width:750px;">
        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Product Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Ruby Lipstick" required
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Category *</label>
                    <select name="category" class="form-select" required>
                        <option value="">Select...</option>
                        <option value="Makeup"  <?= ($_POST['category'] ?? '') === 'Makeup'  ? 'selected' : '' ?>>Makeup</option>
                        <option value="Jewelry" <?= ($_POST['category'] ?? '') === 'Jewelry' ? 'selected' : '' ?>>Jewelry</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Price (USD) *</label>
                    <div class="input-group">
                        <span class="input-group-text" style="font-size:0.8rem;font-weight:700;">PKR</span>
                        <input type="number" name="price" class="form-control" placeholder="0.00" step="0.01" min="0" required
                               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control" min="0" value="<?= htmlspecialchars($_POST['stock'] ?? '100') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Short product description..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Image URL</label>
                    <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg"
                           value="<?= htmlspecialchars($_POST['image_url'] ?? '') ?>"
                           oninput="previewImage(this.value)" required>
                    <small class="text-muted">Enter a direct web image URL, not a downloadable file link.</small>
                </div>
                <div class="col-12" id="preview-box" style="display:none;">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Image Preview</label><br>
                    <img id="preview-img" src="" alt="Preview" style="height:160px;object-fit:cover;border-radius:8px;border:1px solid #e8e0d0;">
                </div>
                <div class="col-12 d-flex gap-2 pt-2">
                    <button type="submit" class="btn px-5" style="background:var(--gold);color:white;">
                        <i class="fa fa-plus me-2"></i> Add Product
                    </button>
                    <a href="products.php" class="btn btn-outline-secondary px-4">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function previewImage(url) {
    const box = document.getElementById('preview-box');
    const img = document.getElementById('preview-img');
    if (url) {
        img.src = url;
        box.style.display = 'block';
    } else {
        box.style.display = 'none';
    }
}
</script>
</body>
</html>
