<?php
session_start();
require_once '../includes/db_config.php';
$page_title = 'Messages';
include 'header.php';

if (isset($_GET['read'])) {
    $mid = intval($_GET['read']);
    $conn->query("UPDATE contact_messages SET is_read=1 WHERE id=$mid");
    header('Location: messages.php');
    exit;
}

if (isset($_GET['delete'])) {
    $mid = intval($_GET['delete']);
    $conn->query("DELETE FROM contact_messages WHERE id=$mid");
    header('Location: messages.php?msg=deleted');
    exit;
}

if (isset($_GET['read_all'])) {
    $conn->query("UPDATE contact_messages SET is_read=1");
    header('Location: messages.php');
    exit;
}

$filter  = $_GET['filter'] ?? 'all';
$where   = $filter === 'unread' ? "WHERE is_read=0" : ($filter === 'read' ? "WHERE is_read=1" : "");
$messages = $conn->query("SELECT * FROM contact_messages $where ORDER BY created_at DESC");

$unread_count = $conn->query("SELECT COUNT(*) as cnt FROM contact_messages WHERE is_read=0")->fetch_assoc()['cnt'];
?>

<div class="admin-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-0 fw-bold">Contact Messages</h4>
            <p class="text-muted mb-0" style="font-size:0.85rem;">
                <?= $unread_count ?> unread message<?= $unread_count !== 1 ? 's' : '' ?>
            </p>
        </div>
        <?php if ($unread_count > 0): ?>
        <a href="messages.php?read_all=1" class="btn btn-sm btn-outline-secondary">
            <i class="fa fa-check-double me-1"></i> Mark All Read
        </a>
        <?php endif; ?>
    </div>

    
    <div class="d-flex gap-2 mb-4">
        <a href="messages.php?filter=all"    class="btn btn-sm <?= $filter === 'all'    ? 'btn-dark' : 'btn-outline-secondary' ?>">All</a>
        <a href="messages.php?filter=unread" class="btn btn-sm <?= $filter === 'unread' ? 'btn-dark' : 'btn-outline-secondary' ?>">
            Unread <?php if ($unread_count > 0): ?><span class="badge bg-danger ms-1"><?= $unread_count ?></span><?php endif; ?>
        </a>
        <a href="messages.php?filter=read"   class="btn btn-sm <?= $filter === 'read'   ? 'btn-dark' : 'btn-outline-secondary' ?>">Read</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">Message deleted.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if ($messages->num_rows === 0): ?>
    <div class="bg-white rounded-3 shadow-sm p-5 text-center text-muted">
        <i class="fa fa-inbox fa-3x mb-3 d-block" style="opacity:0.3;"></i>
        No messages found.
    </div>
    <?php endif; ?>

    <div class="row g-3">
    <?php while ($m = $messages->fetch_assoc()): ?>
    <div class="col-12">
        <div class="bg-white rounded-3 shadow-sm p-4 <?= !$m['is_read'] ? 'border-start border-4' : '' ?>"
             style="<?= !$m['is_read'] ? 'border-color:var(--gold)!important;' : '' ?>">
            <div class="d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <strong><?= htmlspecialchars($m['name']) ?></strong>
                        <?php if (!$m['is_read']): ?>
                        <span class="badge" style="background:var(--gold);font-size:0.65rem;">NEW</span>
                        <?php endif; ?>
                    </div>
                    <div style="font-size:0.82rem;color:#666;">
                        <i class="fa fa-envelope me-1"></i> <?= htmlspecialchars($m['email']) ?>
                        &nbsp;&nbsp;
                        <i class="fa fa-clock me-1"></i> <?= date('d M Y, h:i A', strtotime($m['created_at'])) ?>
                    </div>
                    <p class="mt-2 mb-0" style="font-size:0.9rem;"><?= nl2br(htmlspecialchars($m['message'])) ?></p>
                </div>
                <div class="d-flex gap-2 ms-3 flex-shrink-0">
                    <?php if (!$m['is_read']): ?>
                    <a href="messages.php?read=<?= $m['id'] ?>" class="btn btn-sm btn-outline-success" title="Mark as Read">
                        <i class="fa fa-check"></i>
                    </a>
                    <?php endif; ?>
                    <a href="mailto:<?= htmlspecialchars($m['email']) ?>" class="btn btn-sm btn-outline-primary" title="Reply">
                        <i class="fa fa-reply"></i>
                    </a>
                    <a href="messages.php?delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger" title="Delete"
                       onclick="return confirm('Delete this message?')">
                        <i class="fa fa-trash"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
