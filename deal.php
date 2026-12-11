<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('Invalid deal selected.', 'warning'); redirect('deals.php'); }
$stmt = $pdo->prepare("SELECT c.*, cat.name AS category_name, u.name AS submitted_by FROM coupons c LEFT JOIN categories cat ON cat.id=c.category_id LEFT JOIN users u ON u.id=c.user_id WHERE c.id=? AND c.status='approved' LIMIT 1");
$stmt->execute([$id]); $deal = $stmt->fetch();
if (!$deal) { http_response_code(404); $pageTitle='Deal not found'; require 'includes/header.php'; echo '<div class="empty-state">This deal is not available. <a href="deals.php">Browse deals</a></div>'; require 'includes/footer.php'; exit; }
remember_view((int)$deal['id']);
$pageTitle = $deal['title'];
require 'includes/header.php';
?>
<div class="detail-layout">
    <div class="detail-main"><a class="back-link" href="deals.php">← Back to deals</a><span class="deal-category"><?= e($deal['category_name'] ?? 'General') ?></span><h1><?= e($deal['title']) ?></h1><p class="detail-description"><?= e($deal['description']) ?></p>
        <div class="detail-info"><div><small>Store</small><strong><?= e($deal['store_name']) ?></strong></div><div><small>Discount</small><strong><?= (int)$deal['discount_percent'] ?>% OFF</strong></div><div><small>Expiry date</small><strong><?= e($deal['expiry_date'] ?: 'Not specified') ?></strong></div></div>
        <?php if ($deal['terms']): ?><div class="content-card"><h3>Terms & Conditions</h3><p><?= nl2br(e($deal['terms'])) ?></p></div><?php endif; ?>
        <p class="muted small">Submitted by <?= e($deal['submitted_by'] ?? 'DealNest') ?></p>
    </div>
    <aside class="coupon-panel"><span class="eyebrow">YOUR SAVING CODE</span><div class="coupon-code" id="couponCode"><?= e($deal['coupon_code'] ?: 'NO CODE REQUIRED') ?></div><?php if($deal['coupon_code']): ?><button type="button" class="btn btn-primary btn-block" data-copy="#couponCode">Copy Coupon Code</button><?php endif; ?><p class="muted small">Use this code at the store's checkout, subject to the listed terms.</p><a class="btn btn-outline btn-block" href="deals.php">Find More Deals</a></aside>
</div>
<?php require 'includes/footer.php'; ?>
