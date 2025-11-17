<?php
require_once 'notes_operations.php';

header('Content-Type: application/json');

$studentId = $_GET['studentId'] ?? null;

if (!$studentId) {
    echo json_encode(['error' => 'ID étudiant manquant']);
    exit;
}

$student = getStudent($studentId);
$notes = getStudentNotes($studentId);

echo json_encode([
    'student' => $student,
    'notes' => $notes
]);
?>