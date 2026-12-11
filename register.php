<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
if (is_logged_in()) redirect('index.php');
$errors = [];
$name = $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if (strlen($name) < 2) $errors[] = 'Name must contain at least 2 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) $errors[] = 'This email is already registered.';
        else {
            $stmt = $pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);
            set_flash('Registration successful. Please log in.');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Registration';
require 'includes/header.php';
?>
<section class="form-section"><div class="form-card">
    <span class="eyebrow">JOIN DEALNEST</span><h1>Create your account</h1><p class="muted">Register to submit coupons and share useful deals.</p>
    <?php foreach ($errors as $error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endforeach; ?>
    <form method="post" class="validate-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Full name<input type="text" name="name" value="<?= e($name) ?>" required minlength="2" placeholder="Your name"></label>
        <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required placeholder="you@example.com"></label>
        <label>Password<input type="password" name="password" required minlength="8" placeholder="At least 8 characters"></label>
        <label>Confirm password<input type="password" name="confirm_password" required minlength="8" placeholder="Enter password again"></label>
        <button class="btn btn-primary btn-block" type="submit">Create Account</button>
    </form>
    <p class="form-bottom">Already registered? <a href="login.php">Login here</a></p>
</div></section>
<?php require 'includes/footer.php'; ?>
