<?php
session_start();
require_once '../includes/db_config.php';
$page_title = 'Products';
include 'header.php';

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("UPDATE products SET is_active = 0 WHERE id = $id");
    header('Location: products.php?msg=deleted');
    exit;
}

$msg = '';
if (isset($_GET['msg'])) {
    $msgs = ['added' => 'Product added successfully!', 'updated' => 'Product updated!', 'deleted' => 'Product deleted!'];
    $msg = $msgs[$_GET['msg']] ?? '';
}

$search = trim($_GET['search'] ?? '');
$cat_filter = $_GET['category'] ?? 'all';

$products = null;

// Build query with prepared statements
$query = "SELECT * FROM products WHERE is_active = 1";
$params = [];
$types = '';

if ($search) {
    $query .= " AND name LIKE ?";
    $params[] = '%' . $search . '%';
    $types .= 's';
}

if ($cat_filter !== 'all') {
    $query .= " AND category = ?";
    $params[] = $cat_filter;
    $types .= 's';
}

$query .= " ORDER BY created_at DESC";

if ($types) {
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("Prepare Error: " . $conn->error);
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $products = $stmt->get_result();
    if (!$products) {
        die("Execute Error: " . $stmt->error);
    }
} else {
    $products = $conn->query($query);
    if (!$products) {
        die("Query Error: " . $conn->error);
    }
}
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Products</h4>
            <p class="text-muted mb-0" style="font-size:0.85rem;">Manage your product catalog</p>
        </div>
        <a href="add_product.php" class="btn" style="background:var(--gold);color:white;font-size:0.83rem;">
            <i class="fa fa-plus me-2"></i> Add Product
        </a>
    </div>

    <?php if ($msg): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= htmlspecialchars($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="bg-white rounded-3 shadow-sm p-3 mb-4">
        <form method="GET" action="products.php" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select form-select-sm">
                    <option value="all" <?= $cat_filter === 'all' ? 'selected' : '' ?>>All Categories</option>
                    <option value="Makeup" <?= $cat_filter === 'Makeup' ? 'selected' : '' ?>>Makeup</option>
                    <option value="Jewelry" <?= $cat_filter === 'Jewelry' ? 'selected' : '' ?>>Jewelry</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-sm w-100" style="background:var(--gold);color:white;">Filter</button>
            </div>
            <div class="col-md-2">
                <a href="products.php" class="btn btn-sm btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>

    <?php if ($search || $cat_filter !== 'all'): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <strong>Active Filters:</strong>
        <?php if ($search): ?> Search: "<?= htmlspecialchars($search) ?>" <?php endif; ?>
        <?php if ($cat_filter !== 'all'): ?> Category: <?= htmlspecialchars($cat_filter) ?> <?php endif; ?>
        <a href="products.php" class="btn btn-sm btn-outline-primary ms-2">Clear Filters</a>
    </div>
    <?php endif; ?>
    
    <div class="bg-white rounded-3 shadow-sm">
        <div class="p-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Products (<?= $products->num_rows ?> found)</h6>
                <small class="text-muted">Showing active products only</small>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:0.85rem;">
                <thead style="background:#f8f9fa;border-bottom:2px solid #e8e0d0;">
                    <tr>
                        <th style="padding:14px 16px;">#</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($products->num_rows === 0): ?>
                    <tr><td colspan="8" class="text-center py-5 text-muted">No products found.</td></tr>
                    <?php endif; ?>
                    <?php while ($p = $products->fetch_assoc()): ?>
                    <tr>
                        <td style="padding:12px 16px;"><?= $p['id'] ?></td>
                        <td>
                            <?php $imageSrc = str_starts_with($p['image_url'], 'http') ? $p['image_url'] : '../' . $p['image_url']; ?>
                            <img src="<?= htmlspecialchars($imageSrc) ?>" alt="" style="width:50px;height:50px;object-fit:cover;border-radius:8px;">
                        </td>
                        <td><strong><?= htmlspecialchars($p['name']) ?></strong><br><small class="text-muted"><?= substr(htmlspecialchars($p['description']), 0, 40) ?>...</small></td>
                        <td><span class="badge" style="background:<?= $p['category'] === 'Jewelry' ? '#8b6914' : 'var(--gold)' ?>;font-size:0.7rem;"><?= $p['category'] ?></span></td>
                        <td><strong>PKR <?= number_format($p['price'] * 278, 0) ?></strong></td>
                        <td><?= $p['stock'] ?></td>
                        <td><?= date('d M Y', strtotime($p['created_at'])) ?></td>
                        <td>
                            <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary me-1" style="font-size:0.75rem;">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                            <a href="products.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" style="font-size:0.75rem;"
                               onclick="return confirm('Delete this product?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
