<?php
require __DIR__ . '/includes/db.php';

$faculty_id = (int)($_POST['faculty_id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$date = $_POST['training_date'] ?? null;
$agency = trim($_POST['sponsoring_agency'] ?? '');
$venue = trim($_POST['venue'] ?? '');

if (!$faculty_id || !$title) {
  echo json_encode(['success' => false, 'error' => 'Missing required fields.']);
  exit;
}

$stmt = $mysqli->prepare("INSERT INTO faculty_trainings (faculty_id, title, training_date, sponsoring_agency, venue) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param('issss', $faculty_id, $title, $date, $agency, $venue);
if ($stmt->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false, 'error' => $mysqli->error]);
}
