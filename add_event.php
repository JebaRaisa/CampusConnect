<?php
require_once '../includes/functions.php';
require_admin();
$page_title = 'Add event'; $base_path = '../'; $errors = []; $event = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $event = [
        'event_name' => trim($_POST['event_name'] ?? ''), 'category' => trim($_POST['category'] ?? ''),
        'location' => trim($_POST['location'] ?? ''), 'event_date' => $_POST['event_date'] ?? '',
        'event_time' => $_POST['event_time'] ?? '', 'capacity' => (int)($_POST['capacity'] ?? 0),
        'status' => $_POST['status'] ?? 'published', 'description' => trim($_POST['description'] ?? '')
    ];
    if ($event['event_name'] === '' || $event['category'] === '' || $event['location'] === '' || $event['description'] === '') $errors[] = 'Please complete all required fields.';
    if (!DateTime::createFromFormat('Y-m-d', $event['event_date'])) $errors[] = 'Enter a valid event date.';
    if (!preg_match('/^\d{2}:\d{2}$/', $event['event_time'])) $errors[] = 'Enter a valid event time.';
    if ($event['capacity'] < 1 || $event['capacity'] > 10000) $errors[] = 'Capacity must be between 1 and 10,000.';
    if (!in_array($event['status'], ['published', 'draft'], true)) $errors[] = 'Invalid event status.';
    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO events (event_name, description, category, event_date, event_time, location, capacity, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$event['event_name'], $event['description'], $event['category'], $event['event_date'], $event['event_time'], $event['location'], $event['capacity'], $event['status'], $_SESSION['user_id']]);
        set_flash('New event added successfully.');
        redirect('dashboard.php');
    }
}
require '../includes/header.php';
?>
<section class="page-heading"><span class="eyebrow">EVENT MANAGEMENT</span><h1>Add a new event</h1><p>Fill in the details to publish an event for students.</p></section>
<?php $form_action = 'add_event.php'; require 'event_form.php'; ?>
<?php require '../includes/footer.php'; ?>
