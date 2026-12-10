<?php
session_start();
require_once '../includes/db_config.php';
$page_title = 'Dashboard';
include 'header.php';

$total_products = $conn->query("SELECT COUNT(*) as cnt FROM products WHERE is_active = 1")->fetch_assoc()['cnt'];
$total_orders = $conn->query("SELECT COUNT(*) as cnt FROM orders")->fetch_assoc()['cnt'];
$pending_orders = $conn->query("SELECT COUNT(*) as cnt FROM orders WHERE status = 'pending'")->fetch_assoc()['cnt'];
$total_revenue = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'")->fetch_assoc()['total'] ?? 0;
$unread_msgs = $conn->query("SELECT COUNT(*) as cnt FROM contact_messages WHERE is_read = 0")->fetch_assoc()['cnt'];

$recent_orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 8");
?>

<div class="admin-content">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Dashboard</h4>
            <p class="text-muted mb-0" style="font-size:0.85rem;">Welcome back, <?= htmlspecialchars($_SESSION['admin_username']) ?>!</p>
        </div>
        <span style="font-size:0.8rem;color:#999;"><?= date('l, d M Y') ?></span>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-num"><?= $total_products ?></div>
                        <div class="stat-label">Total Products</div>
                    </div>
                    <div style="font-size:2rem;color:var(--gold);opacity:0.3;"><i class="fa fa-box"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card" style="border-color:#17a2b8;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-num"><?= $total_orders ?></div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div style="font-size:2rem;color:#17a2b8;opacity:0.3;"><i class="fa fa-shopping-bag"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card" style="border-color:#28a745;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-num"> PKR <?= number_format($total_revenue, 0) ?></div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                    <div style="font-size:2rem;color:#28a745;opacity:0.3;"><i class="fa fa-dollar-sign"></i></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card" style="border-color:#dc3545;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-num"><?= $pending_orders ?></div>
                        <div class="stat-label">Pending Orders</div>
                    </div>
                    <div style="font-size:2rem;color:#dc3545;opacity:0.3;"><i class="fa fa-clock"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        
        <div class="col-xl-8">
            <div class="bg-white rounded-3 shadow-sm p-4">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold mb-0">Recent Orders</h6>
                    <a href="orders.php" style="color:var(--gold);font-size:0.8rem;">View All →</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover" style="font-size:0.83rem;">
                        <thead style="background:#f8f9fa;">
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $recent_orders->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?= $order['id'] ?></strong></td>
                                <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td> PKR <?= number_format($order['total_amount'], 2) ?></td>
                                <td>
                                    <?php
                                    $badges = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'primary',
                                        'delivered' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $badge = $badges[$order['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $badge ?>"><?= ucfirst($order['status']) ?></span>
                                </td>
                                <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="col-xl-4">
            <div class="bg-white rounded-3 shadow-sm p-4 mb-3">
                <h6 class="fw-bold mb-3">Quick Actions</h6>
                <a href="add_product.php" class="btn w-100 mb-2" style="background:var(--gold);color:white;font-size:0.82rem;">
                    <i class="fa fa-plus me-2"></i> Add New Product
                </a>
                <a href="orders.php" class="btn btn-outline-secondary w-100 mb-2" style="font-size:0.82rem;">
                    <i class="fa fa-list me-2"></i> Manage Orders
                </a>
                <a href="messages.php" class="btn btn-outline-secondary w-100" style="font-size:0.82rem;">
                    <i class="fa fa-envelope me-2"></i> View Messages
                    <?php if ($unread_msgs > 0): ?>
                    <span class="badge bg-danger ms-1"><?= $unread_msgs ?></span>
                    <?php endif; ?>
                </a>
            </div>
            
            <div class="bg-white rounded-3 shadow-sm p-4">
                <h6 class="fw-bold mb-3">Category Split</h6>
                <?php
                $makeup_count = $conn->query("SELECT COUNT(*) as cnt FROM products WHERE category = 'Makeup' AND is_active = 1")->fetch_assoc()['cnt'];
                $jewelry_count = $conn->query("SELECT COUNT(*) as cnt FROM products WHERE category = 'Jewelry' AND is_active = 1")->fetch_assoc()['cnt'];
                $total = $makeup_count + $jewelry_count;
                $makeup_pct = $total > 0 ? round(($makeup_count / $total) * 100) : 0;
                $jewelry_pct = $total > 0 ? round(($jewelry_count / $total) * 100) : 0;
                ?>
                <div class="mb-2">
                    <div class="d-flex justify-content-between" style="font-size:0.82rem;">
                        <span>Makeup</span><span><?= $makeup_count ?> products</span>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar" style="width:<?= $makeup_pct ?>%;background:var(--gold);"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between" style="font-size:0.82rem;">
                        <span>Jewelry</span><span><?= $jewelry_count ?> products</span>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar" style="width:<?= $jewelry_pct ?>%;background:#8b6914;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
