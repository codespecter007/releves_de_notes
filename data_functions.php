<?php
// Connexion à la base de données
function connectDB() {
    $host = 'localhost';
    $dbname = 'relevesdenotes';
    $username = 'root';
    $password = '';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch(PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// Récupérer toutes les notes avec les informations des étudiants et matières
function getAllNotes($filters = []) {
    $conn = connectDB();
    
    $sql = "SELECT n.id, n.Id_Etudiant, n.Id_Matière, n.note, n.semestre, n.appreciation, n.date_creation,
                   e.Nom_etudiant, e.Prenom_etudiant, e.Filière, e.Classe,
                   m.Nom_Matière, m.Crédit,
                   mod.Nom_Module
            FROM notes n
            JOIN etudiant e ON n.Id_Etudiant = e.Id_Etudiant
            JOIN matière m ON n.Id_Matière = m.Id_Matière
            JOIN module mod ON m.Id_Module_Module = mod.Id_Module
            WHERE 1=1";
    
    $params = [];
    
    // Filtres
    if (!empty($filters['student'])) {
        $sql .= " AND n.Id_Etudiant = ?";
        $params[] = $filters['student'];
    }
    
    if (!empty($filters['course'])) {
        $sql .= " AND n.Id_Matière = ?";
        $params[] = $filters['course'];
    }
    
    if (!empty($filters['semester'])) {
        $sql .= " AND n.semestre = ?";
        $params[] = $filters['semester'];
    }
    
    if (!empty($filters['search'])) {
        $sql .= " AND (e.Nom_etudiant LIKE ? OR e.Prenom_etudiant LIKE ? OR m.Nom_Matière LIKE ?)";
        $searchTerm = '%' . $filters['search'] . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $sql .= " ORDER BY n.date_creation DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    
    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Formater les données pour l'affichage
    $formattedNotes = [];
    foreach ($notes as $note) {
        $formattedNotes[] = [
            'id' => $note['id'],
            'studentId' => $note['Id_Etudiant'],
            'studentName' => $note['Prenom_etudiant'] . ' ' . $note['Nom_etudiant'],
            'courseId' => $note['Id_Matière'],
            'courseName' => $note['Nom_Matière'],
            'note' => $note['note'],
            'appreciation' => $note['appreciation'],
            'semester' => $note['semestre'],
            'date' => date('d/m/Y', strtotime($note['date_creation'])),
            'credits' => $note['Crédit'],
            'module' => $note['Nom_Module'],
            'filiere' => $note['Filière'],
            'classe' => $note['Classe']
        ];
    }
    
    return $formattedNotes;
}

// Récupérer tous les étudiants
function getAllStudents($search = '') {
    $conn = connectDB();
    
    $sql = "SELECT * FROM etudiant";
    $params = [];
    
    if (!empty($search)) {
        $sql .= " WHERE Nom_etudiant LIKE ? OR Prenom_etudiant LIKE ?";
        $searchTerm = '%' . $search . '%';
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }
    
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer toutes les matières
function getAllCourses() {
    $conn = connectDB();
    
    $sql = "SELECT * FROM matière";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Ajouter une nouvelle note
function addNote($data) {
    $conn = connectDB();
    
    $sql = "INSERT INTO notes (Id_Etudiant, Id_Matière, note, semestre, appreciation, date_creation)
            VALUES (?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        $data['studentId'],
        $data['courseId'],
        $data['note'],
        $data['semester'],
        $data['appreciation']
    ]);
}

// Mettre à jour une note
function updateNote($id, $data) {
    $conn = connectDB();
    
    $sql = "UPDATE notes 
            SET note = ?, semestre = ?, appreciation = ?
            WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        $data['note'],
        $data['semester'],
        $data['appreciation'],
        $id
    ]);
}

// Supprimer une note
function deleteNote($id) {
    $conn = connectDB();
    
    $sql = "DELETE FROM notes WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$id]);
}

// Récupérer les notes d'un étudiant pour le relevé
function getStudentNotesForReleve($studentId) {
    $conn = connectDB();
    
    $sql = "SELECT n.id, n.Id_Etudiant, n.Id_Matière, n.note, n.semestre, n.appreciation, n.date_creation,
                   m.Nom_Matière, m.Crédit,
                   mod.Nom_Module
            FROM notes n
            JOIN matière m ON n.Id_Matière = m.Id_Matière
            JOIN module mod ON m.Id_Module_Module = mod.Id_Module
            WHERE n.Id_Etudiant = ?
            ORDER BY n.semestre, mod.Nom_Module, m.Nom_Matière";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$studentId]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Récupérer les informations d'un étudiant
function getStudentById($studentId) {
    $conn = connectDB();
    
    $sql = "SELECT * FROM etudiant WHERE Id_Etudiant = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$studentId]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>