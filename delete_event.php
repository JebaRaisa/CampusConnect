<?php
require_once '../includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
if (!$id) { set_flash('Invalid event.', 'danger'); redirect('dashboard.php'); }
$stmt = $pdo->prepare('DELETE FROM events WHERE event_id = ?');
$stmt->execute([$id]);
set_flash($stmt->rowCount() ? 'Event and its registrations deleted.' : 'Event not found.', $stmt->rowCount() ? 'success' : 'warning');
redirect('dashboard.php');
