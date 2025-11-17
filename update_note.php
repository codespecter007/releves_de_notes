<?php
require_once 'data_functions.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'], $data['note'], $data['semester'])) {
    echo json_encode(['success' => false, 'message' => 'Données manquantes']);
    exit;
}

$success = updateNote($data['id'], $data);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Note mise à jour avec succès' : 'Erreur lors de la mise à jour de la note'
]);
?>