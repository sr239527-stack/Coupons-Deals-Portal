<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
require_login();
$categories = $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$errors = [];
$values = ['title'=>'','store_name'=>'','description'=>'','coupon_code'=>'','discount_percent'=>'','category_id'=>'','expiry_date'=>'','terms'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($values as $key => $_) $values[$key] = trim((string)($_POST[$key] ?? ''));
    if (strlen($values['title']) < 4) $errors[] = 'Deal title must contain at least 4 characters.';
    if ($values['store_name'] === '') $errors[] = 'Store name is required.';
    if (strlen($values['description']) < 10) $errors[] = 'Description must contain at least 10 characters.';
    if (!filter_var($values['discount_percent'], FILTER_VALIDATE_INT) || (int)$values['discount_percent'] < 1 || (int)$values['discount_percent'] > 100) $errors[] = 'Discount must be a whole number between 1 and 100.';
    if (!filter_var($values['category_id'], FILTER_VALIDATE_INT)) $errors[] = 'Please select a category.';
    if ($values['expiry_date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $values['expiry_date'])) $errors[] = 'Enter a valid expiry date.';
    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO coupons (user_id,category_id,title,store_name,description,coupon_code,discount_percent,expiry_date,terms,status) VALUES (?,?,?,?,?,?,?,?,?,'pending')");
        $stmt->execute([$_SESSION['user_id'],(int)$values['category_id'],$values['title'],$values['store_name'],$values['description'],$values['coupon_code'] ?: null,(int)$values['discount_percent'],$values['expiry_date'] ?: null,$values['terms'] ?: null]);
        set_flash('Coupon submitted successfully. It will appear publicly after admin approval.');
        redirect('deals.php');
    }
}
$pageTitle = 'Add Coupon';
require 'includes/header.php';
?>
<section class="form-section wide"><div class="form-card"><span class="eyebrow">SHARE A SAVING</span><h1>Submit a new coupon</h1><p class="muted">Your coupon will be reviewed by an administrator before it becomes public.</p>
<?php foreach($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
<form method="post" class="validate-form" novalidate><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="form-grid"><label>Deal title<input name="title" required minlength="4" value="<?= e($values['title']) ?>" placeholder="Example: 20% off on fashion"></label>
<label>Store name<input name="store_name" required value="<?= e($values['store_name']) ?>" placeholder="Store or brand name"></label>
<label>Category<select name="category_id" required><option value="">Select category</option><?php foreach($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= $values['category_id']==(string)$cat['id']?'selected':'' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></label>
<label>Discount percentage<input type="number" name="discount_percent" min="1" max="100" required value="<?= e($values['discount_percent']) ?>" placeholder="20"></label>
<label>Coupon code (optional)<input name="coupon_code" value="<?= e($values['coupon_code']) ?>" placeholder="SAVE20"></label>
<label>Expiry date (optional)<input type="date" name="expiry_date" value="<?= e($values['expiry_date']) ?>"></label></div>
<label>Description<textarea name="description" rows="4" minlength="10" required placeholder="Explain what the offer includes..."><?= e($values['description']) ?></textarea></label>
<label>Terms and conditions (optional)<textarea name="terms" rows="3" placeholder="Minimum order, exclusions, etc."><?= e($values['terms']) ?></textarea></label>
<button class="btn btn-primary" type="submit">Submit for Approval</button></form></div></section>
<?php require 'includes/footer.php'; ?>
