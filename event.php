<?php
require_once 'includes/functions.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('Invalid event selected.', 'danger'); redirect('events.php'); }
$stmt = $pdo->prepare("SELECT e.*, (e.capacity - COUNT(r.registration_id)) AS seats_left
    FROM events e LEFT JOIN registrations r ON e.event_id = r.event_id
    WHERE e.event_id = ? AND e.status = 'published' GROUP BY e.event_id");
$stmt->execute([$id]);
$event = $stmt->fetch();
if (!$event) { http_response_code(404); exit('Event not found.'); }
$page_title = $event['event_name'];
$base_path = '';
$is_registered = false;
if (is_logged_in()) {
    $check = $pdo->prepare('SELECT registration_id FROM registrations WHERE event_id = ? AND user_id = ?');
    $check->execute([$id, $_SESSION['user_id']]);
    $is_registered = (bool)$check->fetch();
}
require 'includes/header.php';
?>
<div class="detail-layout">
    <article class="detail-main">
        <a class="back-link" href="events.php">← Back to events</a>
        <div class="detail-banner"><span class="category-pill"><?= e($event['category']) ?></span><span class="detail-star"><?= e(event_icon($event['category'])) ?></span></div>
        <span class="eyebrow">CAMPUS EVENT</span><h1><?= e($event['event_name']) ?></h1>
        <p class="detail-description"><?= nl2br(e($event['description'])) ?></p>
        <div class="detail-info">
            <div><span class="info-icon">▦</span><div><small>DATE & TIME</small><strong><?= date('l, F j, Y', strtotime($event['event_date'])) ?></strong><strong><?= date('g:i A', strtotime($event['event_time'])) ?></strong></div></div>
            <div><span class="info-icon">⌖</span><div><small>LOCATION</small><strong><?= e($event['location']) ?></strong></div></div>
            <div><span class="info-icon">♧</span><div><small>AVAILABILITY</small><strong><?= max(0, (int)$event['seats_left']) ?> of <?= (int)$event['capacity'] ?> seats remaining</strong></div></div>
        </div>
    </article>
    <aside class="register-panel"><span class="eyebrow">SAVE YOUR SEAT</span><h2>Be part of it.</h2><p>Register now to reserve your place at this campus event.</p>
        <?php if ($is_registered): ?>
            <div class="status-box">✓ You are registered for this event.</div><a class="btn btn-outline btn-full" href="my_registrations.php">Manage registration</a>
        <?php elseif ((int)$event['seats_left'] <= 0): ?>
            <div class="status-box status-full">This event is fully booked.</div>
        <?php elseif (strtotime($event['event_date']) < strtotime(date('Y-m-d'))): ?>
            <div class="status-box status-full">Registration is closed.</div>
        <?php elseif (!is_logged_in()): ?>
            <a class="btn btn-primary btn-full" href="login.php">Log in to register</a><p class="small-note">New here? <a href="register.php">Create a student account</a>.</p>
        <?php elseif (($_SESSION['role'] ?? '') === 'admin'): ?>
            <div class="status-box">Administrator accounts cannot register for events.</div>
        <?php else: ?>
            <form method="post" action="register_event.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>">
                <button class="btn btn-primary btn-full" type="submit">Register for this event →</button>
            </form>
        <?php endif; ?>
        <p class="small-note">Registration is subject to available capacity. You can cancel from My Registrations.</p>
    </aside>
</div>
<?php require 'includes/footer.php'; ?>
