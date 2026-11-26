<?php
require_once 'includes/functions.php';
require_login();
if (($_SESSION['role'] ?? '') !== 'student') redirect('admin/dashboard.php');
$page_title = 'My registrations'; $base_path = '';
$stmt = $pdo->prepare("SELECT r.registration_id, r.registered_at, e.event_id, e.event_name, e.category, e.event_date, e.event_time, e.location
    FROM registrations r JOIN events e ON r.event_id = e.event_id
    WHERE r.user_id = ? ORDER BY e.event_date DESC, e.event_time DESC");
$stmt->execute([$_SESSION['user_id']]);
$registrations = $stmt->fetchAll();
require 'includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">YOUR EVENT SCHEDULE</span><h1>My registrations</h1><p>Keep track of the events you've signed up for.</p></section>
<?php if ($registrations): ?>
<div class="table-wrap"><table><thead><tr><th>Event</th><th>Date & time</th><th>Location</th><th>Registered on</th><th>Action</th></tr></thead><tbody>
<?php foreach ($registrations as $r): ?><tr>
<td><strong><?= e($r['event_name']) ?></strong><small class="table-sub"><?= e($r['category']) ?></small></td>
<td><?= date('M j, Y', strtotime($r['event_date'])) ?><small class="table-sub"><?= date('g:i A', strtotime($r['event_time'])) ?></small></td>
<td><?= e($r['location']) ?></td><td><?= date('M j, Y', strtotime($r['registered_at'])) ?></td>
<td><form method="post" action="cancel_registration.php" onsubmit="return confirm('Are you sure you want to cancel this registration?');"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="registration_id" value="<?= (int)$r['registration_id'] ?>"><button class="btn btn-danger-soft btn-small" type="submit">Cancel</button></form></td>
</tr><?php endforeach; ?>
</tbody></table></div>
<?php else: ?><div class="empty-state"><div class="empty-icon">▦</div><h3>No registrations yet</h3><p>Explore campus events and register for something interesting.</p><a class="btn btn-primary" href="events.php">Explore events</a></div><?php endif; ?>
<?php require 'includes/footer.php'; ?>
