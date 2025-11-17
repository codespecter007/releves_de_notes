<?php
require_once 'notes_operations.php';

header('Content-Type: application/json');

// Récupérer les paramètres de filtrage
$search = $_GET['search'] ?? '';
$studentId = $_GET['studentId'] ?? '';
$courseId = $_GET['courseId'] ?? '';
$semester = $_GET['semester'] ?? '';

// Construire la requête SQL avec les filtres
$sql = "SELECT n.id, n.Id_Etudiant, e.Nom_etudiant, e.Prenom_etudiant, 
               n.Id_Matière, m.Nom_Matière, n.note, n.semestre, 
               n.appreciation, n.date_creation, m.Crédit
        FROM notes n
        JOIN etudiant e ON n.Id_Etudiant = e.Id_Etudiant
        JOIN matière m ON n.Id_Matière = m.Id_Matière
        WHERE 1=1";

$params = [];

if (!empty($search)) {
    $sql .= " AND (e.Nom_etudiant LIKE ? OR e.Prenom_etudiant LIKE ? OR m.Nom_Matière LIKE ? OR n.id LIKE ?)";
    $searchTerm = "%$search%";
    array_push($params, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
}

if (!empty($studentId)) {
    $sql .= " AND n.Id_Etudiant = ?";
    $params[] = $studentId;
}

if (!empty($courseId)) {
    $sql .= " AND n.Id_Matière = ?";
    $params[] = $courseId;
}

if (!empty($semester)) {
    $sql .= " AND n.semestre = ?";
    $params[] = $semester;
}

$sql .= " ORDER BY n.date_creation DESC";

try {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($notes);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>