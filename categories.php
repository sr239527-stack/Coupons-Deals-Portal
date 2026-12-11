<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$categories = $pdo->query("SELECT cat.id,cat.name,cat.icon,COUNT(c.id) AS deal_count FROM categories cat LEFT JOIN coupons c ON c.category_id=cat.id AND c.status='approved' AND (c.expiry_date IS NULL OR c.expiry_date>=CURDATE()) GROUP BY cat.id,cat.name,cat.icon ORDER BY cat.name")->fetchAll();
$pageTitle = 'Categories';
require 'includes/header.php';
?>
<section class="page-hero"><span class="eyebrow">BROWSE BY INTEREST</span><h1>Deal categories</h1><p>Choose a category and discover offers that match what you need.</p></section>
<div class="category-grid category-grid-large">
<?php foreach($categories as $cat): ?><a class="category-card" href="deals.php?category=<?= (int)$cat['id'] ?>"><span class="category-icon"><?= e($cat['icon'] ?: '🏷️') ?></span><strong><?= e($cat['name']) ?></strong><small><?= (int)$cat['deal_count'] ?> active deal(s) →</small></a><?php endforeach; ?>
<?php if(!$categories): ?><div class="empty-state">No categories found.</div><?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
