<?php
require_once 'config.php';

// Fonction pour vérifier les identifiants de l'administrateur
function checkAdminCredentials($pdo, $username, $password) {
    $stmt = $pdo->prepare("SELECT * FROM administrateur WHERE Username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin && $password === $admin['Password']) {
        return $admin;
    }
    return false;
}

// Fonction pour obtenir tous les étudiants
function getAllStudents($pdo, $admin_id) {
    $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Id_Admin_Administrateur = ?");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir un étudiant par son ID
function getStudentById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Id_Etudiant = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir toutes les matières
function getAllMatieres($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM matière");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir une matière par son ID
function getMatiereById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM matière WHERE Id_Matière = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir tous les modules
function getAllModules($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM module");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir un module par son ID
function getModuleById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM module WHERE Id_Module = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir toutes les notes
function getAllNotes($pdo, $admin_id) {
    $stmt = $pdo->prepare("SELECT n.* FROM notes n 
                          JOIN etudiant e ON n.Id_Etudiant = e.Id_Etudiant 
                          WHERE e.Id_Admin_Administrateur = ?");
    $stmt->execute([$admin_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir une note par son ID
function getNoteById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fonction pour ajouter une note
function addNote($pdo, $admin_id) {
    $id_etudiant = $_POST['id_etudiant'];
    $id_matiere = $_POST['id_matiere'];
    $note = $_POST['note'];
    $semestre = $_POST['semestre'];
    $appreciation = $_POST['appreciation'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO notes (Id_Etudiant, Id_Matière, note, semestre, appreciation) 
                              VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_etudiant, $id_matiere, $note, $semestre, $appreciation]);
        
        // Mettre à jour le classement
        updateClassement($pdo, $id_etudiant);
        
        echo json_encode(['success' => true, 'message' => 'Note ajoutée avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
}

// Fonction pour mettre à jour une note
function updateNote($pdo) {
    $id = $_POST['id'];
    $note = $_POST['note'];
    $semestre = $_POST['semestre'];
    $appreciation = $_POST['appreciation'];
    
    try {
        $stmt = $pdo->prepare("UPDATE notes SET note = ?, semestre = ?, appreciation = ? WHERE id = ?");
        $stmt->execute([$note, $semestre, $appreciation, $id]);
        
        // Récupérer l'ID de l'étudiant pour mettre à jour le classement
        $note_data = getNoteById($pdo, $id);
        if ($note_data) {
            updateClassement($pdo, $note_data['Id_Etudiant']);
        }
        
        echo json_encode(['success' => true, 'message' => 'Note mise à jour avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
}

// Fonction pour supprimer une note
function deleteNote($pdo) {
    $id = $_POST['id'];
    
    try {
        // Récupérer l'ID de l'étudiant avant suppression pour mettre à jour le classement
        $note_data = getNoteById($pdo, $id);
        
        $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($note_data) {
            updateClassement($pdo, $note_data['Id_Etudiant']);
        }
        
        echo json_encode(['success' => true, 'message' => 'Note supprimée avec succès']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
    }
}

// Fonction pour mettre à jour le classement d'un étudiant
function updateClassement($pdo, $id_etudiant) {
    // Calculer la moyenne de l'étudiant
    $stmt = $pdo->prepare("SELECT AVG(note) as moyenne FROM notes WHERE Id_Etudiant = ?");
    $stmt->execute([$id_etudiant]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $moyenne = $result['moyenne'];
    
    // Calculer le rang de l'étudiant
    $stmt = $pdo->prepare("SELECT e.Id_Etudiant, AVG(n.note) as moyenne 
                          FROM etudiant e 
                          LEFT JOIN notes n ON e.Id_Etudiant = n.Id_Etudiant 
                          GROUP BY e.Id_Etudiant 
                          ORDER BY moyenne DESC");
    $stmt->execute();
    $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $rang = 1;
    foreach ($etudiants as $etudiant) {
        if ($etudiant['Id_Etudiant'] == $id_etudiant) {
            break;
        }
        $rang++;
    }
    
    // Vérifier si l'étudiant a déjà un classement
    $stmt = $pdo->prepare("SELECT * FROM avoir WHERE Id_Etudiant_Etudiant = ?");
    $stmt->execute([$id_etudiant]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existing) {
        // Mettre à jour le classement existant
        $stmt = $pdo->prepare("UPDATE classement SET Rang = ? WHERE Id_Classement = ?");
        $stmt->execute([$rang, $existing['Id_Classement_Classement']]);
    } else {
        // Créer un nouveau classement
        $stmt = $pdo->prepare("INSERT INTO classement (Rang) VALUES (?)");
        $stmt->execute([$rang]);
        $id_classement = $pdo->lastInsertId();
        
        // Lier l'étudiant au classement
        $stmt = $pdo->prepare("INSERT INTO avoir (Id_Etudiant_Etudiant, Id_Classement_Classement) VALUES (?, ?)");
        $stmt->execute([$id_etudiant, $id_classement]);
    }
}

// Fonction pour obtenir les notes d'un étudiant pour un relevé
function getStudentNotesForReleve($pdo, $id_etudiant) {
    $stmt = $pdo->prepare("SELECT n.*, m.Nom_Matière, m.Crédit, mo.Nom_Module 
                          FROM notes n 
                          JOIN matière m ON n.Id_Matière = m.Id_Matière 
                          JOIN module mo ON m.Id_Module_Module = mo.Id_Module 
                          WHERE n.Id_Etudiant = ?");
    $stmt->execute([$id_etudiant]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>