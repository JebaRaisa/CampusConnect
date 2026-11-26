<?php
require_once 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('events.php');
verify_csrf();
if (($_SESSION['role'] ?? '') !== 'student') { set_flash('Only student accounts can register for events.', 'danger'); redirect('events.php'); }
$event_id = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
if (!$event_id) { set_flash('Invalid event.', 'danger'); redirect('events.php'); }
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("SELECT event_id, capacity, event_date, status FROM events WHERE event_id = ? FOR UPDATE");
    $stmt->execute([$event_id]);
    $event = $stmt->fetch();
    if (!$event || $event['status'] !== 'published' || $event['event_date'] < date('Y-m-d')) {
        throw new RuntimeException('This event is not open for registration.');
    }
    $check = $pdo->prepare('SELECT registration_id FROM registrations WHERE event_id = ? AND user_id = ?');
    $check->execute([$event_id, $_SESSION['user_id']]);
    if ($check->fetch()) throw new RuntimeException('You are already registered for this event.');
    $count = $pdo->prepare('SELECT COUNT(*) FROM registrations WHERE event_id = ?');
    $count->execute([$event_id]);
    if ((int)$count->fetchColumn() >= (int)$event['capacity']) throw new RuntimeException('Sorry, this event is fully booked.');
    $insert = $pdo->prepare('INSERT INTO registrations (event_id, user_id) VALUES (?, ?)');
    $insert->execute([$event_id, $_SESSION['user_id']]);
    $pdo->commit();
    set_flash('Registration successful! Your seat has been reserved.');
} catch (RuntimeException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash($ex->getMessage(), 'warning');
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('Registration could not be completed. Please try again.', 'danger');
}
redirect('event.php?id=' . $event_id);
