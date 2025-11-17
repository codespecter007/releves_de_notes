<?php
require_once 'data_functions.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit;
}

$success = deleteNote($data['id']);

echo json_encode([
    'success' => $success,
    'message' => $success ? 'Note supprimée avec succès' : 'Erreur lors de la suppression de la note'
]);
?>