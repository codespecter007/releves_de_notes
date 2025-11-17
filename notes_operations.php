<?php
require_once 'config.php';

// Récupérer toutes les notes avec les informations des étudiants et matières
function getAllNotes() {
    global $pdo;
    
    $sql = "SELECT n.id, n.Id_Etudiant, e.Nom_etudiant, e.Prenom_etudiant, 
                   n.Id_Matière, m.Nom_Matière, n.note, n.semestre, 
                   n.appreciation, n.date_creation, m.Crédit
            FROM notes n
            JOIN etudiant e ON n.Id_Etudiant = e.Id_Etudiant
            JOIN matière m ON n.Id_Matière = m.Id_Matière
            ORDER BY n.date_creation DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Ajouter une nouvelle note
function addNote($data) {
    global $pdo;
    
    $sql = "INSERT INTO notes (Id_Etudiant, Id_Matière, note, semestre, appreciation) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['Id_Etudiant'], 
        $data['Id_Matière'], 
        $data['note'], 
        $data['semestre'], 
        $data['appreciation']
    ]);
}

// Modifier une note existante
function updateNote($id, $data) {
    global $pdo;
    
    $sql = "UPDATE notes SET 
            note = ?, 
            semestre = ?, 
            appreciation = ? 
            WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $data['note'], 
        $data['semestre'], 
        $data['appreciation'], 
        $id
    ]);
}

// Supprimer une note
function deleteNote($id) {
    global $pdo;
    
    $sql = "DELETE FROM notes WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$id]);
}

// Récupérer tous les étudiants
function getAllStudents() {
    global $pdo;
    
    $sql = "SELECT * FROM etudiant ORDER BY Nom_etudiant";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer toutes les matières
function getAllSubjects() {
    global $pdo;
    
    $sql = "SELECT * FROM matière ORDER BY Nom_Matière";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer les notes d'un étudiant spécifique
function getStudentNotes($studentId) {
    global $pdo;
    
    $sql = "SELECT n.id, n.note, n.semestre, n.appreciation, n.date_creation,
                   m.Nom_Matière, m.Crédit
            FROM notes n
            JOIN matière m ON n.Id_Matière = m.Id_Matière
            WHERE n.Id_Etudiant = ?
            ORDER BY n.semestre, n.date_creation DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$studentId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer les informations d'un étudiant
function getStudent($studentId) {
    global $pdo;
    
    $sql = "SELECT * FROM etudiant WHERE Id_Etudiant = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$studentId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>