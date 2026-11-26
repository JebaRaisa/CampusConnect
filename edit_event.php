<?php
require_once '../includes/functions.php';
require_admin();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('Invalid event.', 'danger'); redirect('dashboard.php'); }
$stmt = $pdo->prepare('SELECT * FROM events WHERE event_id = ?'); $stmt->execute([$id]); $event = $stmt->fetch();
if (!$event) { set_flash('Event not found.', 'danger'); redirect('dashboard.php'); }
$page_title = 'Edit event'; $base_path = '../'; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $event = [
        'event_name' => trim($_POST['event_name'] ?? ''), 'category' => trim($_POST['category'] ?? ''),
        'location' => trim($_POST['location'] ?? ''), 'event_date' => $_POST['event_date'] ?? '',
        'event_time' => $_POST['event_time'] ?? '', 'capacity' => (int)($_POST['capacity'] ?? 0),
        'status' => $_POST['status'] ?? 'published', 'description' => trim($_POST['description'] ?? '')
    ];
    $count = $pdo->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = ?'); $count->execute([$id]); $registered = (int)$count->fetchColumn();
    if ($event['event_name'] === '' || $event['category'] === '' || $event['location'] === '' || $event['description'] === '') $errors[] = 'Please complete all required fields.';
    if (!DateTime::createFromFormat('Y-m-d', $event['event_date'])) $errors[] = 'Enter a valid event date.';
    if (!preg_match('/^\d{2}:\d{2}$/', $event['event_time'])) $errors[] = 'Enter a valid event time.';
    if ($event['capacity'] < 1 || $event['capacity'] > 10000 || $event['capacity'] < $registered) $errors[] = 'Capacity cannot be less than the current number of registrations.';
    if (!in_array($event['status'], ['published', 'draft'], true)) $errors[] = 'Invalid event status.';
    if (!$errors) {
        $update = $pdo->prepare('UPDATE events SET event_name=?, description=?, category=?, event_date=?, event_time=?, location=?, capacity=?, status=? WHERE event_id=?');
        $update->execute([$event['event_name'], $event['description'], $event['category'], $event['event_date'], $event['event_time'], $event['location'], $event['capacity'], $event['status'], $id]);
        set_flash('Event updated successfully.'); redirect('dashboard.php');
    }
}
require '../includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">EVENT MANAGEMENT</span><h1>Edit event</h1><p>Update the event information below.</p></section>
<?php $form_action = 'edit_event.php?id=' . $id; require 'event_form.php'; ?>
<?php require '../includes/footer.php'; ?>
