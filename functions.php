<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header("Location: {$url}");
    exit;
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function is_admin(): bool {
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin';
}

function require_login(): void {
    if (!is_logged_in()) {
        set_flash('Please log in to continue.', 'warning');
        redirect('login.php');
    }
}

function require_admin(): void {
    if (!is_admin()) {
        set_flash('Admin access is required.', 'danger');
        redirect('login.php');
    }
}

function set_flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function get_flash(): ?array {
    if (!isset($_SESSION['flash'])) return null;
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid or expired form token. Please go back and try again.');
    }
}

function money($amount): string {
    return '₹' . number_format((float)$amount, 2);
}

function remember_view(int $couponId): void {
    $views = [];
    if (!empty($_COOKIE['recent_deals'])) {
        $decoded = json_decode($_COOKIE['recent_deals'], true);
        if (is_array($decoded)) $views = $decoded;
    }
    $views = array_values(array_unique(array_merge([$couponId], array_map('intval', $views))));
    $views = array_slice($views, 0, 8);
    setcookie('recent_deals', json_encode($views), [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'samesite' => 'Lax',
        'httponly' => false,
        'secure' => !empty($_SERVER['HTTPS'])
    ]);
}

function recent_deal_ids(): array {
    if (empty($_COOKIE['recent_deals'])) return [];
    $ids = json_decode($_COOKIE['recent_deals'], true);
    if (!is_array($ids)) return [];
    return array_slice(array_values(array_unique(array_filter(array_map('intval', $ids)))), 0, 8);
}
