<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$search = trim($_GET['q'] ?? '');
$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$sql = "SELECT c.*, cat.name AS category_name FROM coupons c LEFT JOIN categories cat ON cat.id=c.category_id WHERE c.status='approved' AND (c.expiry_date IS NULL OR c.expiry_date >= CURDATE())";
$params = [];
if ($categoryId) { $sql .= ' AND c.category_id=?'; $params[] = $categoryId; }
if ($search !== '') { $sql .= ' AND (c.title LIKE ? OR c.store_name LIKE ? OR c.description LIKE ?)'; $like = '%'.$search.'%'; array_push($params,$like,$like,$like); }
$sql .= ' ORDER BY c.created_at DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $deals = $stmt->fetchAll();
$pageTitle = 'Deals';
require 'includes/header.php';
?>
<section class="page-hero compact"><span class="eyebrow">FIND YOUR NEXT SAVING</span><h1>Explore all deals</h1><p>Search offers or choose a category to find a deal.</p></section>
<form class="filter-bar" method="get">
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search deals or stores...">
    <select name="category"><option value="0">All categories</option><?php foreach($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= $categoryId===(int)$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select>
    <button class="btn btn-primary" type="submit">Search</button>
</form>
<div class="result-line"><?= count($deals) ?> deal(s) found</div>
<div class="deal-grid">
<?php foreach($deals as $deal): ?>
    <article class="deal-card"><div class="deal-card-top"><span class="deal-category"><?= e($deal['category_name'] ?? 'General') ?></span><span class="deal-percent"><?= (int)$deal['discount_percent'] ?>% OFF</span></div><h3><?= e($deal['title']) ?></h3><p><?= e($deal['description']) ?></p><div class="deal-meta"><span><?= e($deal['store_name']) ?></span><span><?= $deal['expiry_date'] ? 'Expires '.e($deal['expiry_date']) : 'No expiry listed' ?></span></div><a class="btn btn-outline btn-block" href="deal.php?id=<?= (int)$deal['id'] ?>">View Deal</a></article>
<?php endforeach; ?>
<?php if(!$deals): ?><div class="empty-state">No deals match your search. Try another keyword or category.</div><?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
