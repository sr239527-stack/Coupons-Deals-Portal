<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'coupon_status') {
        $id = filter_input(INPUT_POST, 'coupon_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';
        if ($id && in_array($status, ['approved','rejected','pending'], true)) {
            $stmt = $pdo->prepare('UPDATE coupons SET status=? WHERE id=?');
            $stmt->execute([$status,$id]);
            set_flash('Coupon status updated.');
        }
    } elseif ($action === 'delete_coupon') {
        $id = filter_input(INPUT_POST, 'coupon_id', FILTER_VALIDATE_INT);
        if ($id) { $stmt=$pdo->prepare('DELETE FROM coupons WHERE id=?'); $stmt->execute([$id]); set_flash('Coupon deleted.'); }
    } elseif ($action === 'update_coupon') {
        $id=(int)($_POST['coupon_id'] ?? 0);
        $title=trim($_POST['title'] ?? '');
        $discount=(int)($_POST['discount_percent'] ?? 0);
        $store=trim($_POST['store_name'] ?? '');
        if ($id && strlen($title)>=4 && $discount>=1 && $discount<=100 && $store!=='') {
            $stmt=$pdo->prepare('UPDATE coupons SET title=?,store_name=?,discount_percent=? WHERE id=?');
            $stmt->execute([$title,$store,$discount,$id]); set_flash('Coupon details updated.');
        } else set_flash('Please enter valid coupon details.','danger');
    } elseif ($action === 'add_category') {
        $name=trim($_POST['category_name'] ?? '');
        $icon=trim($_POST['category_icon'] ?? '🏷️');
        if ($name!=='') {
            try { $stmt=$pdo->prepare('INSERT INTO categories (name,icon) VALUES (?,?)'); $stmt->execute([$name,$icon]); set_flash('Category created.'); }
            catch(PDOException $e) { set_flash('Category already exists or could not be created.','danger'); }
        }
    } elseif ($action === 'delete_category') {
        $id=(int)($_POST['category_id'] ?? 0);
        if ($id) {
            $check=$pdo->prepare('SELECT COUNT(*) FROM coupons WHERE category_id=?'); $check->execute([$id]);
            if ((int)$check->fetchColumn()===0) { $stmt=$pdo->prepare('DELETE FROM categories WHERE id=?'); $stmt->execute([$id]); set_flash('Category deleted.'); }
            else set_flash('This category has coupons. Move or delete those coupons first.','warning');
        }
    }
    redirect('admin.php');
}
$filter = $_GET['status'] ?? 'all';
$sql = "SELECT c.*,cat.name AS category_name,u.name AS submitter FROM coupons c LEFT JOIN categories cat ON cat.id=c.category_id LEFT JOIN users u ON u.id=c.user_id";
$params=[];
if (in_array($filter,['pending','approved','rejected'],true)) { $sql.=' WHERE c.status=?'; $params[]=$filter; }
$sql.=' ORDER BY c.created_at DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$coupons=$stmt->fetchAll();
$categories=$pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$stats=$pdo->query("SELECT COUNT(*) AS total, SUM(status='pending') AS pending, SUM(status='approved') AS approved, SUM(status='rejected') AS rejected FROM coupons")->fetch();
$pageTitle='Admin Dashboard';
require 'includes/header.php';
?>
<section class="page-hero compact"><span class="eyebrow">CONTROL CENTER</span><h1>Admin dashboard</h1><p>Review submitted coupons and manage portal content.</p></section>
<div class="stats-grid"><div class="stat-card"><small>Total coupons</small><strong><?= (int)$stats['total'] ?></strong></div><div class="stat-card"><small>Pending review</small><strong><?= (int)$stats['pending'] ?></strong></div><div class="stat-card"><small>Approved</small><strong><?= (int)$stats['approved'] ?></strong></div><div class="stat-card"><small>Rejected</small><strong><?= (int)$stats['rejected'] ?></strong></div></div>
<section class="admin-section"><div class="section-heading"><div><span class="eyebrow">COUPON MANAGEMENT</span><h2>Submitted coupons</h2></div><form method="get"><select name="status" onchange="this.form.submit()"><option value="all">All statuses</option><?php foreach(['pending','approved','rejected'] as $s): ?><option value="<?= $s ?>" <?= $filter===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?></select></form></div>
<div class="table-wrap"><table><thead><tr><th>Deal</th><th>Store / Category</th><th>Discount</th><th>Submitter</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($coupons as $c): ?><tr><td><strong><?= e($c['title']) ?></strong><small><?= e($c['coupon_code'] ?: 'No code') ?></small></td><td><?= e($c['store_name']) ?><small><?= e($c['category_name'] ?? '') ?></small></td><td><?= (int)$c['discount_percent'] ?>%</td><td><?= e($c['submitter'] ?? 'Unknown') ?></td><td><span class="status status-<?= e($c['status']) ?>"><?= e(ucfirst($c['status'])) ?></span></td><td><div class="action-stack">
<form method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="coupon_status"><input type="hidden" name="coupon_id" value="<?= (int)$c['id'] ?>"><select name="status"><option value="pending">Pending</option><option value="approved" <?= $c['status']==='approved'?'selected':'' ?>>Approve</option><option value="rejected" <?= $c['status']==='rejected'?'selected':'' ?>>Reject</option></select><button class="btn btn-small btn-primary">Save</button></form>
<details class="edit-details"><summary>Edit</summary><form method="post" class="mini-edit"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="update_coupon"><input type="hidden" name="coupon_id" value="<?= (int)$c['id'] ?>"><input name="title" value="<?= e($c['title']) ?>" required><input name="store_name" value="<?= e($c['store_name']) ?>" required><input type="number" name="discount_percent" min="1" max="100" value="<?= (int)$c['discount_percent'] ?>" required><button class="btn btn-small btn-outline">Update</button></form></details>
<form method="post" class="inline-form" data-confirm="Delete this coupon permanently?"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete_coupon"><input type="hidden" name="coupon_id" value="<?= (int)$c['id'] ?>"><button class="btn btn-small btn-danger">Delete</button></form>
</div></td></tr><?php endforeach; ?>
<?php if(!$coupons): ?><tr><td colspan="6">No coupons found.</td></tr><?php endif; ?>
</tbody></table></div></section>
<section class="admin-section"><div class="section-heading"><div><span class="eyebrow">PORTAL CONTENT</span><h2>Manage categories</h2></div></div>
<div class="admin-two-col"><form method="post" class="content-card compact-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add_category"><h3>Add category</h3><label>Category name<input name="category_name" required placeholder="Example: Books"></label><label>Icon / Emoji<input name="category_icon" maxlength="12" value="🏷️"></label><button class="btn btn-primary">Add Category</button></form>
<div class="content-card"><h3>Existing categories</h3><ul class="category-admin-list"><?php foreach($categories as $cat): ?><li><span><?= e($cat['icon']) ?> <?= e($cat['name']) ?></span><form method="post" data-confirm="Delete this category? It must not contain coupons."><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete_category"><input type="hidden" name="category_id" value="<?= (int)$cat['id'] ?>"><button class="btn btn-small btn-danger">Delete</button></form></li><?php endforeach; ?></ul></div></div></section>
<?php require 'includes/footer.php'; ?>
