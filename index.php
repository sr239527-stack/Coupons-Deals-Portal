<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$pageTitle = 'Home';
$featured = $pdo->query("SELECT c.*, cat.name AS category_name FROM coupons c LEFT JOIN categories cat ON cat.id=c.category_id WHERE c.status='approved' AND (c.expiry_date IS NULL OR c.expiry_date >= CURDATE()) ORDER BY c.created_at DESC LIMIT 6")->fetchAll();
$categories = $pdo->query("SELECT id, name, icon FROM categories ORDER BY name LIMIT 6")->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">SMART SHOPPING STARTS HERE</span>
        <h1>Great deals.<br><span>Better savings.</span></h1>
        <p>Find hand-picked coupons and offers from different categories. Save more on the things you love.</p>
        <div class="hero-actions"><a class="btn btn-primary" href="deals.php">Explore Deals</a><a class="btn btn-light" href="categories.php">Browse Categories</a></div>
        <div class="hero-note">Fresh offers • Easy discovery • Community submissions</div>
    </div>
    <div class="hero-art"><div class="discount-card"><span class="discount-small">DEALNEST SPECIAL</span><strong>UP TO</strong><b>50%</b><span>OFF SELECT DEALS</span><div class="ticket-line"></div><small>SHOP • SAVE • REPEAT</small></div><div class="floating-tag tag-one">✦ Hot Deal</div><div class="floating-tag tag-two">₹ Save more</div></div>
</section>
<section class="section">
    <div class="section-heading"><div><span class="eyebrow">EXPLORE</span><h2>Popular categories</h2></div><a class="text-link" href="categories.php">View all categories →</a></div>
    <div class="category-grid">
    <?php foreach ($categories as $cat): ?>
        <a class="category-card" href="deals.php?category=<?= (int)$cat['id'] ?>"><span class="category-icon"><?= e($cat['icon'] ?: '🏷️') ?></span><strong><?= e($cat['name']) ?></strong><small>Explore offers →</small></a>
    <?php endforeach; ?>
    <?php if (!$categories): ?><p>No categories available yet.</p><?php endif; ?>
    </div>
</section>
<section class="section">
    <div class="section-heading"><div><span class="eyebrow">HAND-PICKED FOR YOU</span><h2>Latest deals</h2></div><a class="text-link" href="deals.php">See all deals →</a></div>
    <div class="deal-grid">
    <?php foreach ($featured as $deal): ?>
        <article class="deal-card">
            <div class="deal-card-top"><span class="deal-category"><?= e($deal['category_name'] ?? 'General') ?></span><span class="deal-percent"><?= (int)$deal['discount_percent'] ?>% OFF</span></div>
            <h3><?= e($deal['title']) ?></h3><p><?= e($deal['description']) ?></p>
            <div class="deal-meta"><span><?= e($deal['store_name']) ?></span><span><?= $deal['expiry_date'] ? 'Until '.e($deal['expiry_date']) : 'Limited offer' ?></span></div>
            <a class="btn btn-outline btn-block" href="deal.php?id=<?= (int)$deal['id'] ?>">View Deal</a>
        </article>
    <?php endforeach; ?>
    <?php if (!$featured): ?><div class="empty-state">No approved deals yet. Register and add the first coupon!</div><?php endif; ?>
    </div>
</section>
<section class="cta-strip"><div><h2>Found a useful coupon?</h2><p>Share it with the DealNest community.</p></div><a class="btn btn-primary" href="<?= is_logged_in() ? 'add_coupon.php' : 'register.php' ?>">Submit a Coupon</a></section>
<?php require 'includes/footer.php'; ?>
