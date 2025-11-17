<?php
require_once 'data_functions.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['studentId'], $data['courseId'], $data['note'], $data['semester'])) {
    echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    exit;
}

$success = addNote($data);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Note ajoutée avec succès' : 'Erreur lors de l\'ajout de la note'
]);
?>