<?php
require_once __DIR__ . '/../config.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}


function event_icon(string $category): string {
    $category = strtolower(trim($category));
    if (str_contains($category, 'sport') || str_contains($category, 'football') || str_contains($category, 'cricket')) return '🏆';
    if (str_contains($category, 'cultur')) return '🎭';
    if (str_contains($category, 'workshop')) return '🛠️';
    if (str_contains($category, 'compet')) return '🏅';
    if (str_contains($category, 'music')) return '🎵';
    if (str_contains($category, 'seminar') || str_contains($category, 'talk')) return '🎤';
    if (str_contains($category, 'festival')) return '🎪';
    return '🎉';
}

function redirect(string $url): void {
    header('Location: ' . $url);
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
        set_flash('Administrator access is required.', 'danger');
        redirect('../login.php');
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
    $submitted = $_POST['csrf_token'] ?? '';
    if (!is_string($submitted) || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(403);
        exit('Invalid request token. Please go back and try again.');
    }
}

function current_user(PDO $pdo): ?array {
    if (!is_logged_in()) return null;
    $stmt = $pdo->prepare('SELECT user_id, full_name, email, role FROM users WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) {
        session_destroy();
        return null;
    }
    return $user;
}
