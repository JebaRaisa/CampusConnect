<?php
$page_title = $page_title ?? 'CampusConnect';
$base_path = $base_path ?? '';
$logged_user = current_user($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CampusConnect helps university students discover and register for campus events.">
    <title><?= e($page_title) ?> | CampusConnect</title>
    <link rel="stylesheet" href="<?= e($base_path) ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e($base_path) ?>index.php"><span class="brand-mark">C</span> CampusConnect</a>
        <button class="menu-toggle" type="button" aria-label="Toggle navigation" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
        <nav class="nav-links">
            <a href="<?= e($base_path) ?>events.php">Explore Events</a>
            <?php if ($logged_user && $logged_user['role'] === 'student'): ?>
                <a href="<?= e($base_path) ?>my_registrations.php">My Registrations</a>
            <?php endif; ?>
            <?php if ($logged_user && $logged_user['role'] === 'admin'): ?>
                <a href="<?= e($base_path) ?>admin/dashboard.php">Admin Panel</a>
            <?php endif; ?>
            <?php if ($logged_user): ?>
                <span class="nav-user">Hi, <?= e($logged_user['full_name']) ?></span>
                <form class="nav-form" action="<?= e($base_path) ?>logout.php" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="btn btn-small btn-outline-light" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a href="<?= e($base_path) ?>login.php">Log in</a>
                <a class="btn btn-small btn-light" href="<?= e($base_path) ?>register.php">Create account</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
<div class="container">
<?php if ($flash = get_flash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
