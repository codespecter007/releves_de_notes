<?php
require_once 'notes_operations.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        
        switch ($action) {
            case 'add':
                $data = [
                    'Id_Etudiant' => $_POST['Id_Etudiant'],
                    'Id_Matière' => $_POST['Id_Matière'],
                    'note' => $_POST['note'],
                    'semestre' => $_POST['semestre'],
                    'appreciation' => $_POST['appreciation'] ?? null
                ];
                
                if (addNote($data)) {
                    $response['success'] = true;
                    $response['message'] = 'Note ajoutée avec succès';
                } else {
                    $response['message'] = 'Erreur lors de l\'ajout de la note';
                }
                break;
                
            case 'update':
                $id = $_POST['id'];
                $data = [
                    'note' => $_POST['note'],
                    'semestre' => $_POST['semestre'],
                    'appreciation' => $_POST['appreciation'] ?? null
                ];
                
                if (updateNote($id, $data)) {
                    $response['success'] = true;
                    $response['message'] = 'Note mise à jour avec succès';
                } else {
                    $response['message'] = 'Erreur lors de la mise à jour de la note';
                }
                break;
                
            case 'delete':
                $id = $_POST['id'];
                
                if (deleteNote($id)) {
                    $response['success'] = true;
                    $response['message'] = 'Note supprimée avec succès';
                } else {
                    $response['message'] = 'Erreur lors de la suppression de la note';
                }
                break;
                
            default:
                $response['message'] = 'Action non reconnue';
        }
    } else {
        $response['message'] = 'Méthode non autorisée';
    }
} catch (Exception $e) {
    $response['message'] = 'Erreur: ' . $e->getMessage();
}

echo json_encode($response);
?>