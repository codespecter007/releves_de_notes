<?php
// Connexion à la base de données
$host = 'localhost:3306';
$dbname = 'relevesdenotes';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Vérifier si l'utilisateur est connecté (admin)
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_form.php");
    exit();
}

// Récupérer l'ID de l'admin connecté
$adminId = $_SESSION['admin_id'];

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ajout d'un nouvel étudiant
    if (isset($_POST['action']) && $_POST['action'] === 'add_student') {
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $filiere = $_POST['filiere'];
        $classe = $_POST['classe'];
        $aspiration = $_POST['aspiration'] ?? null;
        $date_naissance = $_POST['date_naissance'] ?? null;
        
        try {
            $stmt = $pdo->prepare("INSERT INTO etudiant (Nom_etudiant, Prenom_etudiant, email_etudiant, Filière, Classe, Aspiration, Date_de_naissance, Id_Admin_Administrateur) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nom, $prenom, $email, $filiere, $classe, $aspiration, $date_naissance, $adminId]);
            
            $_SESSION['message'] = "Étudiant ajouté avec succès!";
            $_SESSION['message_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['message'] = "Erreur lors de l'ajout de l'étudiant: " . $e->getMessage();
            $_SESSION['message_type'] = "error";
        }
        
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
    
    // Modification d'un étudiant
    if (isset($_POST['action']) && $_POST['action'] === 'edit_student') {
        $id = $_POST['id'];
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $filiere = $_POST['filiere'];
        $classe = $_POST['classe'];
        $aspiration = $_POST['aspiration'] ?? null;
        $date_naissance = $_POST['date_naissance'] ?? null;
        
        try {
            $stmt = $pdo->prepare("UPDATE etudiant 
                                   SET Nom_etudiant = ?, Prenom_etudiant = ?, email_etudiant = ?, Filière = ?, Classe = ?, Aspiration = ?, Date_de_naissance = ?
                                   WHERE Id_Etudiant = ? AND Id_Admin_Administrateur = ?");
            $stmt->execute([$nom, $prenom, $email, $filiere, $classe, $aspiration, $date_naissance, $id, $adminId]);
            
            $_SESSION['message'] = "Étudiant modifié avec succès!";
            $_SESSION['message_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['message'] = "Erreur lors de la modification de l'étudiant: " . $e->getMessage();
            $_SESSION['message_type'] = "error";
        }
        
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
    
    // Suppression d'un étudiant
    if (isset($_POST['action']) && $_POST['action'] === 'delete_student') {
        $id = $_POST['id'];
        
        try {
            // Supprimer d'abord les notes associées
            $stmt = $pdo->prepare("DELETE FROM notes WHERE Id_Etudiant = ?");
            $stmt->execute([$id]);
            
            // Puis supprimer l'étudiant
            $stmt = $pdo->prepare("DELETE FROM etudiant WHERE Id_Etudiant = ? AND Id_Admin_Administrateur = ?");
            $stmt->execute([$id, $adminId]);
            
            $_SESSION['message'] = "Étudiant supprimé avec succès!";
            $_SESSION['message_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['message'] = "Erreur lors de la suppression de l'étudiant: " . $e->getMessage();
            $_SESSION['message_type'] = "error";
        }
        
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
    
    // Ajout d'une note
    if (isset($_POST['action']) && $_POST['action'] === 'add_note') {
        $id_etudiant = $_POST['id_etudiant'];
        $id_matiere = $_POST['id_matiere'];
        $note = $_POST['note'];
        $semestre = $_POST['semestre'];
        $appreciation = $_POST['appreciation'] ?? null;
        
        try {
            $stmt = $pdo->prepare("INSERT INTO notes (Id_Etudiant, Id_Matière, note, semestre, appreciation) 
                                  VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$id_etudiant, $id_matiere, $note, $semestre, $appreciation]);
            
            $_SESSION['message'] = "Note ajoutée avec succès!";
            $_SESSION['message_type'] = "success";
        } catch (PDOException $e) {
            $_SESSION['message'] = "Erreur lors de l'ajout de la note: " . $e->getMessage();
            $_SESSION['message_type'] = "error";
        }
        
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
}

// Récupérer la liste des étudiants
$students = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Id_Admin_Administrateur = ?");
    $stmt->execute([$adminId]);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des étudiants: " . $e->getMessage());
}

// Récupérer la liste des matières
$matieres = [];
try {
    $stmt = $pdo->query("SELECT * FROM matière");
    $matieres = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des matières: " . $e->getMessage());
}

// Récupérer la liste des modules
$modules = [];
try {
    $stmt = $pdo->query("SELECT * FROM module");
    $modules = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des modules: " . $e->getMessage());
}

// Liste des filières et classes disponibles
$filieres = ['Informatique', 'Mathématiques', 'Physique', 'Chimie', 'Biologie'];
$classes = ['L1', 'L2', 'L3', 'M1', 'M2'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Étudiants</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Styles CSS ici (identique à votre fichier) */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            transition: margin-left 0.3s;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .page-title {
            font-size: 24px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .search-filter {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .search-box i {
            margin-right: 10px;
            color: #7f8c8d;
        }
        
        .search-box input {
            flex: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .filter-group {
            display: flex;
            gap: 10px;
        }
        
        .filter-select {
            flex: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .students-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .student-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .student-header {
            display: flex;
            align-items: center;
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
        }
        
        .student-avatar {
            width: 40px;
            height: 40px;
            background-color: #3498db;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }
        
        .student-info {
            flex: 1;
        }
        
        .student-name {
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .student-id {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .student-body {
            padding: 15px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 8px;
        }
        
        .detail-label {
            font-weight: bold;
            width: 80px;
            color: #7f8c8d;
        }
        
        .detail-value {
            flex: 1;
        }
        
        .documents-section {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .documents-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 10px;
        }
        
        .documents-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        
        .document-tag {
            font-size: 12px;
            padding: 3px 8px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }
        
        .document-tag.present {
            background-color: #e8f5e9;
            color: #2e7d32;
        }
        
        .document-tag.missing {
            background-color: #ffebee;
            color: #c62828;
        }
        
        .student-actions {
            display: flex;
            gap: 8px;
            margin-top: 15px;
        }
        
        .btn-info {
            background-color: #17a2b8;
            color: white;
        }
        
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #7f8c8d;
        }
        
        .modal-body {
            padding: 15px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        
        .message {
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .message.success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
            }
            
            .filter-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php include('Navigation.php') ?>
    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title"><i class="fas fa-users"></i> Gestion des Étudiants</h1>
            <button class="btn btn-primary" onclick="openAddStudentModal()">
                <i class="fas fa-plus"></i> Ajouter un étudiant
            </button>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message_type']; ?>">
                <?php echo $_SESSION['message']; ?>
                <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
            </div>
        <?php endif; ?>

        <div class="search-filter">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="search-input" placeholder="Rechercher un étudiant...">
            </div>
            <div class="filter-group">
                <select class="filter-select" id="filiere-filter">
                    <option value="">Toutes les filières</option>
                    <?php foreach ($filieres as $filiere): ?>
                        <option value="<?php echo $filiere; ?>"><?php echo $filiere; ?></option>
                    <?php endforeach; ?>
                </select>
                <select class="filter-select" id="class-filter">
                    <option value="">Toutes les classes</option>
                    <?php foreach ($classes as $classe): ?>
                        <option value="<?php echo $classe; ?>"><?php echo $classe; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="students-grid" id="students-container">
            <?php foreach ($students as $student): ?>
                <?php 
                // Récupérer les notes de l'étudiant
                $notes = [];
                try {
                    $stmt = $pdo->prepare("SELECT n.*, m.Nom_Matière 
                                          FROM notes n 
                                          JOIN matière m ON n.Id_Matière = m.Id_Matière 
                                          WHERE n.Id_Etudiant = ?");
                    $stmt->execute([$student['Id_Etudiant']]);
                    $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    // Ne pas bloquer l'affichage si erreur de récupération des notes
                }
                
                // Calculer la moyenne générale
                $moyenne = 0;
                if (count($notes) > 0) {
                    $total = 0;
                    foreach ($notes as $note) {
                        $total += $note['note'];
                    }
                    $moyenne = $total / count($notes);
                }
                ?>
                <div class="student-card">
                    <div class="student-header">
                        <div class="student-avatar"><?php echo substr($student['Nom_etudiant'], 0, 1) . substr($student['Prenom_etudiant'], 0, 1); ?></div>
                        <div class="student-info">
                            <div class="student-name"><?php echo $student['Nom_etudiant'] . ' ' . $student['Prenom_etudiant']; ?></div>
                            <div class="student-id">ID: <?php echo $student['Id_Etudiant']; ?></div>
                        </div>
                    </div>
                    <div class="student-body">
                        <div class="student-details">
                            <div class="detail-row">
                                <span class="detail-label">Email:</span>
                                <span class="detail-value"><?php echo $student['email_etudiant']; ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Filière:</span>
                                <span class="detail-value"><?php echo $student['Filière'] . ' ' . $student['Classe']; ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Moyenne:</span>
                                <span class="detail-value"><?php echo number_format($moyenne, 2); ?>/20</span>
                            </div>
                        </div>
                        <div class="documents-section">
                            <div class="documents-title">
                                <i class="fas fa-file-alt"></i> Notes (<?php echo count($notes); ?>)
                            </div>
                            <div class="documents-list">
                                <?php foreach (array_slice($notes, 0, 3) as $note): ?>
                                    <div class="document-tag present">
                                        <i class="fas fa-check"></i> <?php echo $note['Nom_Matière'] . ': ' . $note['note']; ?>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (count($notes) > 3): ?>
                                    <div class="document-tag present">
                                        +<?php echo count($notes) - 3; ?> autres
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="student-actions">
                            <button class="btn btn-info" onclick="viewNotes(<?php echo $student['Id_Etudiant']; ?>, '<?php echo $student['Nom_etudiant'] . ' ' . $student['Prenom_etudiant']; ?>')">
                                <i class="fas fa-eye"></i> Notes
                            </button>
                            <button class="btn btn-warning" onclick="editStudent(<?php echo $student['Id_Etudiant']; ?>)">
                                <i class="fas fa-edit"></i> Modifier
                            </button>
                            <button class="btn btn-danger" onclick="deleteStudent(<?php echo $student['Id_Etudiant']; ?>)">
                                <i class="fas fa-trash"></i> Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="pagination">
            <button class="btn" id="prev-page" disabled>Précédent</button>
            <span id="page-info">Page 1 sur 1</span>
            <button class="btn" id="next-page" disabled>Suivant</button>
        </div>
    </div>

    <!-- Modal pour ajouter/modifier un étudiant -->
    <div class="modal" id="student-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modal-title">Ajouter un nouvel étudiant</h3>
                <button class="close-modal" onclick="closeModal('student-modal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="student-form" method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                    <input type="hidden" name="action" id="form-action" value="add_student">
                    <input type="hidden" name="id" id="student-id">
                    <div class="form-group">
                        <label for="student-last-name">Nom</label>
                        <input type="text" id="student-last-name" name="nom" required>
                    </div>
                    <div class="form-group">
                        <label for="student-first-name">Prénom</label>
                        <input type="text" id="student-first-name" name="prenom" required>
                    </div>
                    <div class="form-group">
                        <label for="student-email">Email</label>
                        <input type="email" id="student-email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="student-filiere">Filière</label>
                        <select id="student-filiere" name="filiere" required>
                            <option value="">Sélectionner une filière</option>
                            <?php foreach ($filieres as $filiere): ?>
                                <option value="<?php echo $filiere; ?>"><?php echo $filiere; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="student-class">Classe</label>
                        <select id="student-class" name="classe" required>
                            <option value="">Sélectionner une classe</option>
                            <?php foreach ($classes as $classe): ?>
                                <option value="<?php echo $classe; ?>"><?php echo $classe; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="student-aspiration">Aspiration</label>
                        <input type="text" id="student-aspiration" name="aspiration">
                    </div>
                    <div class="form-group">
                        <label for="student-birthdate">Date de naissance</label>
                        <input type="date" id="student-birthdate" name="date_naissance">
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn" onclick="closeModal('student-modal')">Annuler</button>
                        <button type="submit" class="btn btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal pour gérer les notes -->
    <div class="modal" id="notes-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Gestion des notes</h3>
                <button class="close-modal" onclick="closeModal('notes-modal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="student-info-header">
                    <div class="student-avatar-large" id="student-avatar-notes"></div>
                    <div>
                        <h4 id="notes-student-name"></h4>
                        <p id="notes-student-id"></p>
                    </div>
                </div>
                
                <div class="document-preview" id="notes-preview">
                    <!-- Les notes seront chargées ici -->
                </div>
                
                <div class="form-group">
                    <label for="note-matiere">Matière</label>
                    <select id="note-matiere" class="filter-select">
                        <option value="">Sélectionner une matière</option>
                        <?php foreach ($matieres as $matiere): ?>
                            <option value="<?php echo $matiere['Id_Matière']; ?>"><?php echo $matiere['Nom_Matière']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="note-value">Note (sur 20)</label>
                    <input type="number" id="note-value" min="0" max="20" step="0.01">
                </div>
                
                <div class="form-group">
                    <label for="note-semestre">Semestre</label>
                    <select id="note-semestre" class="filter-select">
                        <option value="S1">Semestre 1</option>
                        <option value="S2">Semestre 2</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="note-appreciation">Appréciation</label>
                    <textarea id="note-appreciation" rows="3"></textarea>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn" onclick="closeModal('notes-modal')">Fermer</button>
                    <button type="button" class="btn btn-success" onclick="addNote()">
                        <i class="fas fa-plus"></i> Ajouter note
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Variables globales
        let currentStudentId = null;
        let currentStudentName = '';
        
        // Fonctions pour la modal
        function openAddStudentModal() {
            document.getElementById('modal-title').textContent = 'Ajouter un nouvel étudiant';
            document.getElementById('form-action').value = 'add_student';
            document.getElementById('student-id').value = '';
            document.getElementById('student-form').reset();
            document.getElementById('student-modal').style.display = 'flex';
        }
        
        function editStudent(id) {
            // Récupérer les données de l'étudiant via AJAX
            fetch('get_student.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modal-title').textContent = 'Modifier l\'étudiant';
                    document.getElementById('form-action').value = 'edit_student';
                    document.getElementById('student-id').value = data.Id_Etudiant;
                    document.getElementById('student-last-name').value = data.Nom_etudiant;
                    document.getElementById('student-first-name').value = data.Prenom_etudiant;
                    document.getElementById('student-email').value = data.email_etudiant;
                    document.getElementById('student-filiere').value = data.Filière;
                    document.getElementById('student-class').value = data.Classe;
                    document.getElementById('student-aspiration').value = data.Aspiration || '';
                    document.getElementById('student-birthdate').value = data.Date_de_naissance || '';
                    
                    document.getElementById('student-modal').style.display = 'flex';
                })
                .catch(error => {
                    alert('Erreur lors de la récupération des données de l\'étudiant');
                    console.error(error);
                });
        }
        
        function deleteStudent(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')) {
                // Créer un formulaire dynamique pour la suppression
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '<?php echo $_SERVER['PHP_SELF']; ?>';
                
                const actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'delete_student';
                form.appendChild(actionInput);
                
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = 'id';
                idInput.value = id;
                form.appendChild(idInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function viewNotes(id, name) {
            currentStudentId = id;
            currentStudentName = name;
            
            // Mettre à jour l'en-tête
            document.getElementById('notes-student-name').textContent = name;
            document.getElementById('notes-student-id').textContent = 'ID: ' + id;
            document.getElementById('student-avatar-notes').textContent = name.split(' ').map(n => n[0]).join('');
            
            // Charger les notes via AJAX
            fetch('get_notes.php?id=' + id)
                .then(response => response.json())
                .then(notes => {
                    const container = document.getElementById('notes-preview');
                    container.innerHTML = '';
                    
                    if (notes.length === 0) {
                        container.innerHTML = '<p>Aucune note enregistrée pour cet étudiant.</p>';
                        return;
                    }
                    
                    notes.forEach(note => {
                        const noteItem = document.createElement('div');
                        noteItem.className = 'document-item';
                        noteItem.innerHTML = `
                            <div class="document-info">
                                <div class="document-name">${note.Nom_Matière} (${note.semestre})</div>
                                <div class="document-date">Note: ${note.note}/20 - ${note.appreciation || 'Aucune appréciation'}</div>
                                <div class="document-actions">
                                    <button class="btn btn-danger" onclick="deleteNote(${note.id}, ${id})">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </div>
                            </div>
                        `;
                        container.appendChild(noteItem);
                    });
                })
                .catch(error => {
                    console.error('Erreur lors du chargement des notes:', error);
                });
            
            document.getElementById('notes-modal').style.display = 'flex';
        }
        
        function addNote() {
            const matiere = document.getElementById('note-matiere').value;
            const note = document.getElementById('note-value').value;
            const semestre = document.getElementById('note-semestre').value;
            const appreciation = document.getElementById('note-appreciation').value;
            
            if (!matiere || !note) {
                alert('Veuillez sélectionner une matière et saisir une note');
                return;
            }
            
            // Envoyer les données via AJAX
            const formData = new FormData();
            formData.append('action', 'add_note');
            formData.append('id_etudiant', currentStudentId);
            formData.append('id_matiere', matiere);
            formData.append('note', note);
            formData.append('semestre', semestre);
            formData.append('appreciation', appreciation);
            
            fetch('<?php echo $_SERVER['PHP_SELF']; ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                if (response.ok) {
                    // Recharger la page pour voir la nouvelle note
                    window.location.reload();
                } else {
                    alert('Erreur lors de l\'ajout de la note');
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors de l\'ajout de la note');
            });
        }
        
        function deleteNote(noteId, studentId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette note ?')) {
                // Envoyer la requête de suppression via AJAX
                fetch('delete_note.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + noteId
                })
                .then(response => {
                    if (response.ok) {
                        // Recharger les notes
                        viewNotes(studentId, currentStudentName);
                    } else {
                        alert('Erreur lors de la suppression de la note');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de la suppression de la note');
                });
            }
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Fonction pour filtrer les étudiants
        function filterStudents() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const filiereFilter = document.getElementById('filiere-filter').value;
            const classFilter = document.getElementById('class-filter').value;
            
            const cards = document.querySelectorAll('.student-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const name = card.querySelector('.student-name').textContent.toLowerCase();
                const id = card.querySelector('.student-id').textContent.toLowerCase();
                const filiere = card.querySelector('.detail-value').textContent.split(' ')[0];
                const classe = card.querySelector('.detail-value').textContent.split(' ')[1];
                
                const matchesSearch = name.includes(searchTerm) || id.includes(searchTerm);
                const matchesFiliere = filiereFilter ? filiere === filiereFilter : true;
                const matchesClass = classFilter ? classe === classFilter : true;
                
                if (matchesSearch && matchesFiliere && matchesClass) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Mettre à jour le message si aucun résultat
            const noResults = document.querySelector('.no-results');
            if (visibleCount === 0) {
                if (!noResults) {
                    const container = document.getElementById('students-container');
                    const message = document.createElement('div');
                    message.className = 'no-results';
                    message.innerHTML = '<p>Aucun étudiant ne correspond à votre recherche.</p>';
                    container.appendChild(message);
                }
            } else if (noResults) {
                noResults.remove();
            }
        }
        
        // Écouteurs d'événements
        document.getElementById('search-input').addEventListener('input', filterStudents);
        document.getElementById('filiere-filter').addEventListener('change', filterStudents);
        document.getElementById('class-filter').addEventListener('change', filterStudents);
    </script>
</body>
</html>