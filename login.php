<?php
require_once 'includes/functions.php';
if (is_logged_in()) redirect('events.php');
$page_title = 'Log in'; $base_path = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT user_id, full_name, email, password_hash, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['role'] = $user['role'];
        set_flash('Welcome back, ' . $user['full_name'] . '!');
        redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'events.php');
    } else $error = 'Incorrect email or password.';
}
require 'includes/header.php';
?>
<section class="auth-wrap auth-single"><div class="auth-aside"><span class="eyebrow">WELCOME BACK</span><h1>Good to see you again.</h1><p>Log in to discover events, reserve your seat and manage your registrations.</p><div class="auth-decoration">🎟️</div></div>
<div class="auth-card"><span class="eyebrow">CAMPUSCONNECT ACCOUNT</span><h2>Log in</h2><p class="muted">Enter your account details to continue.</p>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Email address<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autocomplete="email"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn btn-primary btn-full" type="submit">Log in →</button></form><p class="auth-switch">Don't have an account? <a href="register.php">Create one</a></p></div></section>
<?php require 'includes/footer.php'; ?>
