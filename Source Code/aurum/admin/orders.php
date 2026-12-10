<?php
session_start();
require_once '../includes/db_config.php';
$page_title = 'Orders';
include 'header.php';

if (isset($_POST['update_status'])) {
    $oid    = intval($_POST['order_id']);
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status='$status' WHERE id=$oid");
    header('Location: orders.php?msg=updated&status=' . urlencode($_GET['status'] ?? 'all') . '&search=' . urlencode($_GET['search'] ?? ''));
    exit;
}

$msg           = isset($_GET['msg']) ? 'Order status updated successfully!' : '';
$status_filter = $_GET['status'] ?? 'all';
$search        = trim($_GET['search'] ?? '');

$where = "WHERE 1=1";
if ($status_filter !== 'all') $where .= " AND status = '" . $conn->real_escape_string($status_filter) . "'";
if ($search)                   $where .= " AND (customer_name LIKE '%" . $conn->real_escape_string($search) . "%' OR cell_phone LIKE '%" . $conn->real_escape_string($search) . "%')";

$orders = $conn->query("SELECT * FROM orders $where ORDER BY created_at DESC");
$total_count = $orders->num_rows;

$counts = [];
foreach (['pending','processing','shipped','delivered','cancelled'] as $s) {
    $r = $conn->query("SELECT COUNT(*) as c FROM orders WHERE status='$s'");
    $counts[$s] = $r->fetch_assoc()['c'];
}
?>
<style>
.order-card{background:#fff;border-radius:14px;box-shadow:0 2px 16px rgba(0,0,0,0.06);margin-bottom:14px;overflow:hidden;border:1px solid #f0ece5;transition:box-shadow 0.2s;}
.order-card:hover{box-shadow:0 6px 28px rgba(197,160,89,0.13);}
.order-card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;background:#fafaf8;border-bottom:1px solid #f0ece5;flex-wrap:wrap;gap:10px;cursor:pointer;user-select:none;}
.order-card-header:hover{background:#f7f3ed;}
.order-id-badge{background:#1a1a2e;color:#d4af37;border-radius:8px;padding:4px 12px;font-size:0.78rem;font-weight:700;letter-spacing:1px;white-space:nowrap;}
.order-customer-name{font-weight:700;font-size:0.92rem;color:#1a1a2e;}
.order-customer-sub{font-size:0.74rem;color:#999;margin-top:2px;}
.order-amount{font-weight:800;font-size:0.98rem;color:#b8860b;}
.order-date-text{font-size:0.72rem;color:#aaa;}
.status-pill{display:inline-block;padding:4px 14px;border-radius:30px;font-size:0.7rem;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;white-space:nowrap;}
.status-pending{background:#fff8e1;color:#f59e0b;border:1px solid #fde68a;}
.status-processing{background:#e0f2fe;color:#0284c7;border:1px solid #bae6fd;}
.status-shipped{background:#ede9fe;color:#7c3aed;border:1px solid #ddd6fe;}
.status-delivered{background:#dcfce7;color:#16a34a;border:1px solid #bbf7d0;}
.status-cancelled{background:#fee2e2;color:#dc2626;border:1px solid #fecaca;}
.order-card-body{display:none;padding:0 20px 20px;}
.order-card-body.open{display:block;}
.items-table{width:100%;border-collapse:collapse;margin-top:14px;font-size:0.82rem;}
.items-table th{background:#f8f6f2;padding:9px 14px;font-weight:600;text-align:left;font-size:0.72rem;letter-spacing:0.5px;text-transform:uppercase;color:#888;border-bottom:2px solid #f0ece5;}
.items-table td{padding:10px 14px;border-bottom:1px solid #f5f2ee;color:#333;}
.items-table tr:last-child td{border-bottom:none;}
.order-total-row{display:flex;justify-content:space-between;align-items:center;background:#fffbf2;border:1px solid #f0e5c0;border-radius:10px;padding:13px 18px;margin-top:12px;}
.order-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px 24px;margin-top:14px;padding-top:14px;border-top:1px solid #f0ece5;font-size:0.81rem;}
.order-info-grid .info-label{color:#999;font-size:0.72rem;display:block;margin-bottom:2px;}
.order-info-grid .info-val{color:#1a1a2e;font-weight:600;}
.update-status-bar{display:flex;align-items:center;gap:10px;margin-top:14px;padding-top:14px;border-top:1px solid #f0ece5;flex-wrap:wrap;}
.update-status-bar label{font-size:0.77rem;font-weight:600;color:#666;white-space:nowrap;}
.update-status-bar select{border:1.5px solid #e0e0e0;border-radius:8px;padding:6px 12px;font-size:0.8rem;font-family:Montserrat,sans-serif;color:#333;outline:none;}
.upd-btn{background:#b8860b;color:white;border:none;border-radius:8px;padding:7px 18px;font-size:0.8rem;font-weight:600;cursor:pointer;font-family:Montserrat,sans-serif;transition:background 0.2s;}
.upd-btn:hover{background:#9a700a;}
.chevron-icon{transition:transform 0.25s;color:#ccc;font-size:0.82rem;flex-shrink:0;}
.chevron-icon.rotated{transform:rotate(180deg);}
.filter-bar{background:#fff;border-radius:12px;box-shadow:0 2px 12px rgba(0,0,0,0.05);padding:16px 20px;margin-bottom:18px;}
.status-quick-btns{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;}
.status-quick-btn{padding:5px 13px;border-radius:20px;border:1.5px solid #e0e0e0;background:white;font-size:0.73rem;font-weight:600;cursor:pointer;text-decoration:none;color:#555;transition:0.2s;display:inline-flex;align-items:center;gap:5px;}
.status-quick-btn:hover{border-color:#b8860b;color:#b8860b;}
.status-quick-btn.active{background:#1a1a2e;color:#d4af37;border-color:#1a1a2e;}
.status-count{border-radius:10px;padding:1px 7px;font-size:0.65rem;}
.status-quick-btn.active .status-count{background:rgba(255,255,255,0.15);}
.status-quick-btn:not(.active) .status-count{background:#f0ece5;color:#888;}
.search-row{display:flex;gap:8px;align-items:center;flex-wrap:wrap;}
.search-input{border:1.5px solid #e0e0e0;border-radius:8px;padding:8px 14px;font-size:0.82rem;font-family:Montserrat,sans-serif;outline:none;flex:1;min-width:220px;transition:border 0.2s;}
.search-input:focus{border-color:#b8860b;}
.search-btn{background:#b8860b;color:white;border:none;border-radius:8px;padding:8px 18px;font-size:0.8rem;font-weight:600;cursor:pointer;font-family:Montserrat,sans-serif;white-space:nowrap;}
.page-header-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:10px;}
.total-orders-pill{background:#1a1a2e;color:#d4af37;padding:5px 16px;border-radius:20px;font-size:0.78rem;font-weight:700;}
.empty-state{text-align:center;padding:60px 20px;color:#bbb;}
.empty-state i{font-size:3rem;margin-bottom:16px;display:block;}

@media(max-width:600px){
    .order-info-grid{grid-template-columns:1fr;}
    .items-table th:nth-child(2),.items-table td:nth-child(2){display:none;}
    .admin-content{padding:16px!important;}
}
</style>

<div class="admin-content">

<?php if ($msg): ?>
<div class="alert alert-success alert-dismissible fade show" style="border-radius:10px;font-size:0.84rem;margin-bottom:16px;">
    <i class="fa fa-check-circle me-2"></i><?= htmlspecialchars($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="page-header-row">
    <div>
        <h4 class="mb-0 fw-bold" style="color:#1a1a2e;">Orders</h4>
        <p class="text-muted mb-0" style="font-size:0.81rem;">Click any order to expand details &amp; update status</p>
    </div>
    <span class="total-orders-pill"><?= $total_count ?> Order<?= $total_count != 1 ? 's' : '' ?></span>
</div>

<div class="filter-bar">
    <div class="status-quick-btns">
        <a href="orders.php?status=all&search=<?= urlencode($search) ?>" class="status-quick-btn <?= $status_filter==='all'?'active':'' ?>">
            All <span class="status-count"><?= array_sum($counts) ?></span>
        </a>
        <?php foreach(['pending'=>'Pending','processing'=>'Processing','shipped'=>'Shipped','delivered'=>'Delivered','cancelled'=>'Cancelled'] as $k=>$v): ?>
        <a href="orders.php?status=<?= $k ?>&search=<?= urlencode($search) ?>" class="status-quick-btn <?= $status_filter===$k?'active':'' ?>">
            <?= $v ?> <span class="status-count"><?= $counts[$k] ?></span>
        </a>
        <?php endforeach; ?>
    </div>
    <form method="GET" class="search-row">
        <input type="hidden" name="status" value="<?= htmlspecialchars($status_filter) ?>">
        <input type="text" name="search" class="search-input" placeholder="Search by name or phone..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="search-btn"><i class="fa fa-search me-1"></i>Search</button>
        <?php if ($search): ?>
        <a href="orders.php?status=<?= htmlspecialchars($status_filter) ?>" style="font-size:0.78rem;color:#aaa;text-decoration:none;padding:4px;">✕ Clear</a>
        <?php endif; ?>
    </form>
</div>

<?php if ($total_count === 0): ?>
<div class="empty-state">
    <i class="fa-solid fa-bag-shopping"></i>
    <p style="font-family:Montserrat,sans-serif;font-size:0.9rem;">No orders found<?= $search ? ' for "'.htmlspecialchars($search).'"' : '' ?>.</p>
    <a href="orders.php" style="color:#b8860b;font-size:0.82rem;">View all orders</a>
</div>
<?php endif; ?>

<?php $first = true; while ($o = $orders->fetch_assoc()):
    $sk    = strtolower($o['status'] ?? 'pending');
    $items = $conn->query("SELECT * FROM order_items WHERE order_id=" . intval($o['id']));
?>
<div class="order-card">
    <div class="order-card-header" onclick="toggleOrder(<?= $o['id'] ?>)">
        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            <span class="order-id-badge">#<?= $o['id'] ?></span>
            <div>
                <div class="order-customer-name"><?= htmlspecialchars($o['customer_name']) ?></div>
                <div class="order-customer-sub"><?= htmlspecialchars($o['cell_phone']) ?><?php if($o['customer_address']): ?> &nbsp;·&nbsp; <?= htmlspecialchars($o['customer_address']) ?><?php endif; ?></div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            <div style="text-align:right;">
                <div class="order-amount">PKR <?= number_format($o['total_amount'], 0) ?></div>
                <div class="order-date-text"><?= date('d M Y', strtotime($o['created_at'])) ?></div>
            </div>
            <span class="status-pill status-<?= $sk ?>"><?= ucfirst($sk) ?></span>
            <i class="fa fa-chevron-down chevron-icon <?= $first ? 'rotated' : '' ?>" id="chv-<?= $o['id'] ?>"></i>
        </div>
    </div>

    <div class="order-card-body <?= $first ? 'open' : '' ?>" id="body-<?= $o['id'] ?>">
        <div class="order-info-grid">
            <div><span class="info-label">Customer</span><span class="info-val"><?= htmlspecialchars($o['customer_name']) ?></span></div>
            <div><span class="info-label">Phone</span><span class="info-val"><?= htmlspecialchars($o['cell_phone']) ?></span></div>
            <div><span class="info-label">Address</span><span class="info-val"><?= htmlspecialchars($o['customer_address'] ?: '—') ?></span></div>
            <div><span class="info-label">Total Items</span><span class="info-val"><?= $o['quantity'] ?> item<?= $o['quantity']!=1?'s':'' ?></span></div>
            <?php if ($o['remarks']): ?>
            <div style="grid-column:1/-1"><span class="info-label">Remarks / Payment</span><span class="info-val"><?= htmlspecialchars($o['remarks']) ?></span></div>
            <?php endif; ?>
        </div>

        <?php if ($items && $items->num_rows > 0): ?>
        <table class="items-table">
            <thead><tr><th>Product</th><th>Unit Price</th><th>Qty</th><th style="text-align:right">Subtotal</th></tr></thead>
            <tbody>
            <?php while ($item = $items->fetch_assoc()): ?>
            <tr>
                <td style="font-weight:600"><?= htmlspecialchars($item['product_name']) ?></td>
                <td>PKR <?= number_format($item['product_price'], 0) ?></td>
                <td><?= intval($item['quantity']) ?></td>
                <td style="text-align:right;font-weight:700;color:#b8860b">PKR <?= number_format($item['product_price']*$item['quantity'], 0) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="color:#aaa;font-size:0.81rem;margin-top:12px;"><i class="fa fa-info-circle me-1"></i>No item details recorded for this order.</p>
        <?php endif; ?>

        <div class="order-total-row">
            <span style="font-weight:700;font-size:0.88rem;color:#555">Total Amount</span>
            <span style="font-weight:800;font-size:1.1rem;color:#b8860b">PKR <?= number_format($o['total_amount'], 0) ?></span>
        </div>

        <form method="POST" class="update-status-bar">
            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
            <label>Update Status:</label>
            <select name="status">
                <?php foreach(['pending'=>'Pending','processing'=>'Processing','shipped'=>'Shipped','delivered'=>'Delivered','cancelled'=>'Cancelled'] as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $o['status']===$k?'selected':'' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" name="update_status" class="upd-btn"><i class="fa fa-check me-1"></i>Update</button>
            <span style="font-size:0.72rem;color:#ccc">Order #<?= $o['id'] ?></span>
        </form>
    </div>
</div>
<?php $first = false; endwhile; ?>
</div>

<script>
function toggleOrder(id) {
    var body = document.getElementById('body-'+id);
    var chv  = document.getElementById('chv-'+id);
    var isOpen = body.classList.contains('open');
    document.querySelectorAll('.order-card-body').forEach(function(b){b.classList.remove('open');});
    document.querySelectorAll('.chevron-icon').forEach(function(c){c.classList.remove('rotated');});
    if (!isOpen) { body.classList.add('open'); chv.classList.add('rotated'); }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
