<?php
session_start();
require_once '../includes/db_config.php';
$page_title = 'Edit Product';
include 'header.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) { header('Location: products.php'); exit; }

$product = $conn->query("SELECT * FROM products WHERE id = $id AND is_active = 1")->fetch_assoc();
if (!$product) { header('Location: products.php'); exit; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $category    = $_POST['category'] ?? '';
    $image_url   = trim($_POST['image_url'] ?? '');
    $stock       = intval($_POST['stock'] ?? 0);

    $image_path = $product['image_url']; // default to current image

    if (empty($name) || empty($category) || $price <= 0) {
        $error = 'Name, category and a valid price are required.';
    } else {
        if (!empty($image_url) && filter_var($image_url, FILTER_VALIDATE_URL)) {
            $image_path = $image_url;
        } elseif (!empty($image_url)) {
            $error = 'Please enter a valid image URL.';
        }

        if (empty($error)) {
            $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, category=?, image_url=?, stock=? WHERE id=?");
            $stmt->bind_param("ssdssii", $name, $description, $price, $category, $image_path, $stock, $id);
            if ($stmt->execute()) {
                header('Location: products.php?msg=updated');
                exit;
            } else {
                $error = 'Failed to update product.';
            }
            $stmt->close();
        }
    }

    $product = ['name'=>$name,'description'=>$description,'price'=>$price,'category'=>$category,'image_url'=>$image_path,'stock'=>$stock];
}
?>

<div class="admin-content">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="products.php" class="btn btn-sm btn-outline-secondary"><i class="fa fa-arrow-left"></i></a>
        <div>
            <h4 class="mb-0 fw-bold">Edit Product #<?= $id ?></h4>
            <p class="text-muted mb-0" style="font-size:0.85rem;">Update product details</p>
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
                    <input type="text" name="name" class="form-control" required
                           value="<?= htmlspecialchars($product['name']) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Category *</label>
                    <select name="category" class="form-select" required>
                        <option value="Makeup"  <?= $product['category'] === 'Makeup'  ? 'selected' : '' ?>>Makeup</option>
                        <option value="Jewelry" <?= $product['category'] === 'Jewelry' ? 'selected' : '' ?>>Jewelry</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Price (USD) *</label>
                    <div class="input-group">
                        <span class="input-group-text" style="font-size:0.8rem;font-weight:700;">PKR</span>
                        <input type="number" name="price" class="form-control" step="0.01" min="0" required
                               value="<?= htmlspecialchars($product['price']) ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control" min="0"
                           value="<?= htmlspecialchars($product['stock']) ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Image URL</label>
                    <input type="url" name="image_url" class="form-control" placeholder="https://example.com/image.jpg"
                           value="<?= htmlspecialchars($product['image_url']) ?>"
                           oninput="previewImage(this.value)">
                    <small class="text-muted">Enter a direct web image URL. The image will be used from the provided URL.</small>
                </div>
                <div class="col-12" id="preview-box">
                    <label class="form-label fw-semibold" style="font-size:0.82rem;">Current Image</label><br>
                    <img id="preview-img" src="<?= htmlspecialchars(str_starts_with($product['image_url'], 'http') ? $product['image_url'] : '../' . $product['image_url']) ?>"
                         alt="Preview" style="height:160px;object-fit:cover;border-radius:8px;border:1px solid #e8e0d0;">
                </div>
                <div class="col-12 d-flex gap-2 pt-2">
                    <button type="submit" class="btn px-5" style="background:var(--gold);color:white;">
                        <i class="fa fa-save me-2"></i> Save Changes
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
    const img = document.getElementById('preview-img');
    if (url) {
        img.src = url;
    }
}
</script>
</body>
</html>
