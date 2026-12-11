<?php
require_once 'config/db.php';
require_once 'includes/functions.php';
if (is_logged_in()) redirect('index.php');
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        set_flash('Welcome back, '.$user['name'].'!');
        redirect('index.php');
    } else $error = 'Incorrect email or password.';
}
$pageTitle = 'Login';
require 'includes/header.php';
?>
<section class="form-section"><div class="form-card">
    <span class="eyebrow">WELCOME BACK</span><h1>Login to your account</h1><p class="muted">Access your saved activity and submit deals.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="validate-form" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <label>Email address<input type="email" name="email" value="<?= e($email) ?>" required placeholder="you@example.com"></label>
        <label>Password<input type="password" name="password" required placeholder="Your password"></label>
        <button class="btn btn-primary btn-block" type="submit">Login</button>
    </form>
    <p class="form-bottom">New to DealNest? <a href="register.php">Create an account</a></p>
</div></section>
<?php require 'includes/footer.php'; ?>
