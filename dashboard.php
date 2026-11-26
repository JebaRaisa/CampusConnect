<?php
require_once '../includes/functions.php';
require_admin();
$page_title = 'Admin dashboard'; $base_path = '../';
$events = $pdo->query("SELECT e.*, COUNT(r.registration_id) AS registered
    FROM events e LEFT JOIN registrations r ON e.event_id = r.event_id
    GROUP BY e.event_id ORDER BY e.event_date DESC")->fetchAll();
$totals = $pdo->query("SELECT (SELECT COUNT(*) FROM events) AS events_count, (SELECT COUNT(*) FROM users WHERE role='student') AS students_count, (SELECT COUNT(*) FROM registrations) AS registrations_count")->fetch();
require '../includes/header.php';
?>
<section class="page-heading admin-heading"><div><span class="eyebrow">MANAGE CAMPUSCONNECT</span><h1>Admin dashboard</h1><p>Create and manage campus events and monitor registrations.</p></div><a class="btn btn-primary" href="add_event.php">＋ Add new event</a></section>
<div class="stats-grid"><div class="stat-card"><span>Total events</span><strong><?= (int)$totals['events_count'] ?></strong><small>All event records</small></div><div class="stat-card"><span>Student accounts</span><strong><?= (int)$totals['students_count'] ?></strong><small>Registered students</small></div><div class="stat-card"><span>Registrations</span><strong><?= (int)$totals['registrations_count'] ?></strong><small>Total event sign-ups</small></div></div>
<div class="section-heading"><div><span class="eyebrow">CONTENT MANAGEMENT</span><h2>All events</h2></div></div>
<div class="table-wrap"><table><thead><tr><th>Event</th><th>Date</th><th>Capacity</th><th>Registered</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($events as $event): ?><tr><td><strong><?= e($event['event_name']) ?></strong><small class="table-sub"><?= e($event['category']) ?></small></td><td><?= date('M j, Y', strtotime($event['event_date'])) ?></td><td><?= (int)$event['capacity'] ?></td><td><?= (int)$event['registered'] ?></td><td><span class="status-pill status-<?= e($event['status']) ?>"><?= e(ucfirst($event['status'])) ?></span></td><td><div class="action-row"><a class="btn btn-small btn-outline" href="edit_event.php?id=<?= (int)$event['event_id'] ?>">Edit</a><form method="post" action="delete_event.php" onsubmit="return confirm('Delete this event and its registrations? This cannot be undone.');"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="event_id" value="<?= (int)$event['event_id'] ?>"><button class="btn btn-small btn-danger-soft" type="submit">Delete</button></form></div></td></tr><?php endforeach; ?>
<?php if (!$events): ?><tr><td colspan="6">No events have been added yet.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require '../includes/footer.php'; ?>
