<?php
require_once 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('my_registrations.php');
verify_csrf();
$registration_id = filter_input(INPUT_POST, 'registration_id', FILTER_VALIDATE_INT);
if (!$registration_id) { set_flash('Invalid registration.', 'danger'); redirect('my_registrations.php'); }
$stmt = $pdo->prepare('DELETE FROM registrations WHERE registration_id = ? AND user_id = ?');
$stmt->execute([$registration_id, $_SESSION['user_id']]);
if ($stmt->rowCount()) set_flash('Your registration has been cancelled.');
else set_flash('Registration not found or already cancelled.', 'warning');
redirect('my_registrations.php');
