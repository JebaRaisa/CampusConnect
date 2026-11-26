<?php
require_once 'includes/functions.php';
if (is_logged_in()) redirect('events.php');
$page_title = 'Create account'; $base_path = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['full_name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($name === '' || mb_strlen($name) < 2) $errors[] = 'Enter your full name (at least 2 characters).';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($password !== $confirm) $errors[] = 'The passwords do not match.';
    if (!$errors) {
        $check = $pdo->prepare('SELECT user_id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) $errors[] = 'An account with this email already exists.';
        else {
            $insert = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'student')");
            $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['role'] = 'student';
            set_flash('Your student account has been created successfully.');
            redirect('events.php');
        }
    }
}
require 'includes/header.php';
?>
<section class="auth-wrap"><div class="auth-aside"><span class="eyebrow">JOIN THE COMMUNITY</span><h1>Your campus story starts here.</h1><p>Create an account to register for events and manage your bookings in one place.</p><div class="auth-decoration">🎉</div></div>
<div class="auth-card"><span class="eyebrow">GET STARTED</span><h2>Create your account</h2><p class="muted">Use your university email address.</p>
<?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="form-stack"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Full name<input type="text" name="full_name" value="<?= e($_POST['full_name'] ?? '') ?>" required maxlength="100" autocomplete="name"></label>
<label>Email address<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required maxlength="150" autocomplete="email"></label>
<label>Password<input type="password" name="password" required minlength="8" autocomplete="new-password"><small>At least 8 characters.</small></label>
<label>Confirm password<input type="password" name="confirm_password" required minlength="8" autocomplete="new-password"></label>
<button class="btn btn-primary btn-full" type="submit">Create account →</button></form><p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p></div></section>
<?php require 'includes/footer.php'; ?>
