<?php
session_start();
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_form.php");
    exit;
}

// Connexion à la base de données
$host = 'localhost:3306';
$dbname = 'relevesdenotes';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Récupérer les informations de l'administrateur connecté
$adminId = $_SESSION['admin_id'];
$stmt = $pdo->prepare("SELECT * FROM administrateur WHERE Id_Admin = ?");
$stmt->execute([$adminId]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_student':
                // Ajouter un nouvel étudiant
                $nom = $_POST['nom'];
                $prenom = $_POST['prenom'];
                $email = $_POST['email'];
                $filiere = $_POST['filiere'];
                $classe = $_POST['classe'];
                $aspiration = $_POST['aspiration'] ?? '';
                $date_naissance = $_POST['date_naissance'] ?? null;

                try {
                    $stmt = $pdo->prepare("INSERT INTO etudiant (Nom_etudiant, Prenom_etudiant, email_etudiant, Filière, Classe, Aspiration, Date_de_naissance, Id_Admin_Administrateur) 
                                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$nom, $prenom, $email, $filiere, $classe, $aspiration, $date_naissance, $adminId]);
                    echo json_encode(['success' => true, 'message' => 'Étudiant ajouté avec succès']);
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout: ' . $e->getMessage()]);
                }
                exit;

            case 'delete_student':
                // Supprimer un étudiant
                $id = $_POST['id'];
                try {
                    // D'abord supprimer les notes associées
                    $pdo->prepare("DELETE FROM notes WHERE Id_Etudiant = ?")->execute([$id]);
                    // Puis supprimer l'étudiant
                    $stmt = $pdo->prepare("DELETE FROM etudiant WHERE Id_Etudiant = ?");
                    $stmt->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'Étudiant supprimé avec succès']);
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
                }
                exit;

            case 'update_profile_picture':
                // Mettre à jour la photo de profil
                if (isset($_FILES['profile_picture'])) {
                    $uploadDir = 'uploads/profiles/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }

                    $fileName = uniqid() . '_' . basename($_FILES['profile_picture']['name']);
                    $targetPath = $uploadDir . $fileName;

                    if (move_uploaded_file($_FILES['profile_picture']['tmp_name'], $targetPath)) {
                        // Mettre à jour la base de données
                        $stmt = $pdo->prepare("UPDATE administrateur SET profile_picture = ? WHERE Id_Admin = ?");
                        $stmt->execute([$targetPath, $adminId]);
                        $_SESSION['profile_picture'] = $targetPath;
                        echo json_encode(['success' => true, 'path' => $targetPath]);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Erreur lors du téléchargement']);
                    }
                }
                exit;
        }
    }
}

// Récupérer les statistiques
function getStats($pdo)
{
    $stats = [];

    // Nombre d'étudiants
    $stmt = $pdo->query("SELECT COUNT(*) FROM etudiant");
    $stats['student_count'] = $stmt->fetchColumn();

    // Moyenne générale (simplifiée)
    $stmt = $pdo->query("SELECT AVG(note) FROM notes");
    $stats['average_grade'] = number_format($stmt->fetchColumn(), 2);

    // Taux d'échec (notes < 10)
    $stmt = $pdo->query("SELECT COUNT(*) FROM notes WHERE note < 10");
    $fail_count = $stmt->fetchColumn();
    $stmt = $pdo->query("SELECT COUNT(*) FROM notes");
    $total_count = $stmt->fetchColumn();
    $stats['fail_rate'] = $total_count > 0 ? number_format(($fail_count / $total_count) * 100, 2) : 0;

    return $stats;
}

// Récupérer les étudiants avec pagination
function getStudents($pdo, $page = 1, $perPage = 5, $search = '', $filiere = '', $classe = '')
{
    $offset = ($page - 1) * $perPage;
    $params = [];
    $where = [];

    if (!empty($search)) {
        $where[] = "(Nom_etudiant LIKE ? OR Prenom_etudiant LIKE ? OR email_etudiant LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if (!empty($filiere)) {
        $where[] = "Filière = ?";
        $params[] = $filiere;
    }

    if (!empty($classe)) {
        $where[] = "Classe = ?";
        $params[] = $classe;
    }

    $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    // Modification ici - Ajout des paramètres de LIMIT directement dans la requête
    $sql = "SELECT * FROM etudiant $whereClause ORDER BY Id_Etudiant DESC LIMIT $perPage OFFSET $offset";

    // Exécution sans passer les paramètres de LIMIT/OFFSET
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Requête pour le nombre total
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiant $whereClause");
  
    $total = $stmt->fetchColumn();

    return [
        'students' => $students,
        'total' => $total,
        'total_pages' => ceil($total / $perPage)
    ];
}
// Récupérer les données initiales
$search = $_GET['search'] ?? '';
$filiere = $_GET['filiere'] ?? '';
$classe = $_GET['classe'] ?? '';
$page = $_GET['page'] ?? 1;

$studentsData = getStudents($pdo, $page, 5, $search, $filiere, $classe);
$stats = getStats($pdo);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Notes - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- <style>
        /* Styles CSS ici (identique à votre fichier Dashboard.css) */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .navbar {
            background-color: #2c3e50;
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .navbar-brand a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        #logo {
            height: 40px;
            margin-right: 10px;
        }
        
        .navbar-toggle {
            display: none;
            cursor: pointer;
        }
        
        .bar {
            display: block;
            width: 25px;
            height: 3px;
            margin: 5px auto;
            background-color: white;
            transition: all 0.3s ease;
        }
        
        .navbar-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .navbar-item {
            margin-left: 20px;
        }
        
        .navbar-link {
            color: white;
            text-decoration: none;
            font-size: 1rem;
            display: flex;
            align-items: center;
        }
        
        .navbar-link i {
            margin-right: 5px;
        }
        
        .profile-container {
            display: flex;
            align-items: center;
        }
        
        .profile-picture {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            margin-left: 20px;
        }
        
        #profile-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .upload-btn {
            position: absolute;
            bottom: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            border: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 10px;
        }
        
        #profile-upload {
            display: none;
        }
        
        .main-content {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }
        
        .dashboard-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .dashboard-title h1 {
            margin: 0;
            color: #2c3e50;
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            font-size: 0.9rem;
            color: #7f8c8d;
        }
        
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            display: flex;
            align-items: center;
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-size: 1.5rem;
        }
        
        .bg-blue {
            background-color: #3498db;
        }
        
        .bg-orange {
            background-color: #e67e22;
        }
        
        .bg-red {
            background-color: #e74c3c;
        }
        
        .card-info h3 {
            margin: 0 0 5px 0;
            font-size: 1rem;
            color: #7f8c8d;
        }
        
        .card-info p {
            margin: 0;
            font-size: 1.5rem;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .recent-students {
            margin-top: 30px;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .section-title {
            margin: 0;
            color: #2c3e50;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
            display: inline-flex;
            align-items: center;
        }
        
        .btn i {
            margin-right: 5px;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-export {
            background-color: #2ecc71;
            color: white;
            margin-right: 10px;
        }
        
        .btn-export:hover {
            background-color: #27ae60;
        }
        
        .search-filter {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .search-box {
            position: relative;
            flex-grow: 1;
        }
        
        .search-box i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
        }
        
        .search-box input {
            width: 100%;
            padding: 10px 10px 10px 35px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .filter-group {
            display: flex;
            gap: 10px;
        }
        
        .filter-select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
            background-color: white;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .data-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .data-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .btn-view, .btn-edit, .btn-delete {
            padding: 5px 8px;
            margin-right: 5px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
        }
        
        .btn-view {
            background-color: #3498db;
            color: white;
        }
        
        .btn-edit {
            background-color: #f39c12;
            color: white;
        }
        
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            gap: 15px;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            margin: 0;
            font-size: 1.2rem;
            color: #2c3e50;
        }
        
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #7f8c8d;
        }
        
        .form-group {
            margin-bottom: 15px;
            padding: 0 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #2c3e50;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .form-actions {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        @media (max-width: 768px) {
            .navbar-container {
                flex-wrap: wrap;
            }
            
            .navbar-toggle {
                display: block;
            }
            
            .navbar-menu {
                display: none;
                width: 100%;
                flex-direction: column;
                margin-top: 15px;
            }
            
            .navbar-menu.active {
                display: flex;
            }
            
            .navbar-item {
                margin: 5px 0;
            }
            
            .search-filter {
                flex-direction: column;
            }
            
            .filter-group {
                width: 100%;
            }
            
            .filter-select {
                flex-grow: 1;
            }
        }
    </style> -->
</head>

<body>
    <?php include('Navigation.php') ?>
    <div class="main-content">
        <div class="container">
            <div class="dashboard-title">
                <h1>Tableau de Bord</h1>
                <div class="user-info">
                    <span id="current-date"></span>
                    <span id="welcome-message">Bienvenue, <?= htmlspecialchars($admin['Username']) ?></span>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-icon bg-blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="card-info">
                        <h3>Étudiants</h3>
                        <p id="student-count"><?= $stats['student_count'] ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-orange">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="card-info">
                        <h3>Moyenne générale</h3>
                        <p id="grade-count"><?= $stats['average_grade'] ?></p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon bg-red">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="card-info">
                        <h3>Taux d'échec</h3>
                        <p id="ungraded-count"><?= $stats['fail_rate'] ?>%</p>
                    </div>
                </div>
            </div>

            <div class="recent-students">
                <div class="section-header">
                    <h2 class="section-title">Derniers étudiants enregistrés</h2>
                    <div>
                        <button class="btn btn-export" onclick="exportData()">
                            <i class="fas fa-file-export"></i> Exporter
                        </button>
                        <button class="btn btn-primary" onclick="openAddStudentModal()">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                    </div>
                </div>

                <div class="search-filter">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="search-input" placeholder="Rechercher un étudiant..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                    <div class="filter-group">
                        <select class="filter-select" id="filiere-filter">
                            <option value="">Toutes les filières</option>
                            <option value="Informatique" <?= $filiere === 'Informatique' ? 'selected' : '' ?>>Informatique</option>
                            <option value="Mathématiques" <?= $filiere === 'Mathématiques' ? 'selected' : '' ?>>Mathématiques</option>
                            <option value="Physique" <?= $filiere === 'Physique' ? 'selected' : '' ?>>Physique</option>
                            <option value="Chimie" <?= $filiere === 'Chimie' ? 'selected' : '' ?>>Chimie</option>
                            <option value="Biologie" <?= $filiere === 'Biologie' ? 'selected' : '' ?>>Biologie</option>
                        </select>
                        <select class="filter-select" id="class-filter">
                            <option value="">Toutes les classes</option>
                            <option value="L1" <?= $classe === 'L1' ? 'selected' : '' ?>>L1</option>
                            <option value="L2" <?= $classe === 'L2' ? 'selected' : '' ?>>L2</option>
                            <option value="L3" <?= $classe === 'L3' ? 'selected' : '' ?>>L3</option>
                            <option value="M1" <?= $classe === 'M1' ? 'selected' : '' ?>>M1</option>
                            <option value="M2" <?= $classe === 'M2' ? 'selected' : '' ?>>M2</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Filière</th>
                                <th>Classe</th>
                                <th>Date d'inscription</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="students-table-body">
                            <?php foreach ($studentsData['students'] as $student): ?>
                                <tr>
                                    <td><?= htmlspecialchars($student['Id_Etudiant']) ?></td>
                                    <td><?= htmlspecialchars($student['Nom_etudiant']) ?></td>
                                    <td><?= htmlspecialchars($student['Prenom_etudiant']) ?></td>
                                    <td><?= htmlspecialchars($student['email_etudiant']) ?></td>
                                    <td><?= htmlspecialchars($student['Filière']) ?></td>
                                    <td><?= htmlspecialchars($student['Classe']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($student['Date_de_naissance'])) ?></td>
                                    <td>
                                        <a href="student_details.php?id=<?= $student['Id_Etudiant'] ?>" class="btn btn-view"><i class="fas fa-eye"></i></a>
                             
                                        <a href="#" class="btn btn-delete" onclick="deleteStudent(<?= $student['Id_Etudiant'] ?>)"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($studentsData['students'])): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center;">Aucun étudiant trouvé</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <button class="btn" id="prev-page" <?= $page <= 1 ? 'disabled' : '' ?>>Précédent</button>
                    <span id="page-info">Page <?= $page ?> sur <?= $studentsData['total_pages'] ?></span>
                    <button class="btn" id="next-page" <?= $page >= $studentsData['total_pages'] ? 'disabled' : '' ?>>Suivant</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour ajouter un étudiant -->
    <div class="modal" id="add-student-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Ajouter un nouvel étudiant</h3>
                <button class="close-modal" onclick="closeModal('add-student-modal')">&times;</button>
            </div>
            <form id="add-student-form">
                <div class="form-group">
                    <label for="last-name">Nom</label>
                    <input type="text" id="last-name" name="nom" required>
                </div>
                <div class="form-group">
                    <label for="first-name">Prénom</label>
                    <input type="text" id="first-name" name="prenom" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="filiere">Filière</label>
                    <select id="filiere" name="filiere" required>
                        <option value="">Sélectionner une filière</option>
                        <option value="Informatique">Informatique</option>
                        <option value="Mathématiques">Mathématiques</option>
                        <option value="Physique">Physique</option>
                        <option value="Chimie">Chimie</option>
                        <option value="Biologie">Biologie</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="class">Classe</label>
                    <select id="class" name="classe" required>
                        <option value="">Sélectionner une classe</option>
                        <option value="L1">L1</option>
                        <option value="L2">L2</option>
                        <option value="L3">L3</option>
                        <option value="M1">M1</option>
                        <option value="M2">M2</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="aspiration">Aspiration</label>
                    <input type="text" id="aspiration" name="aspiration">
                </div>
                <div class="form-group">
                    <label for="date_naissance">Date de naissance</label>
                    <input type="date" id="date_naissance" name="date_naissance">
                </div>
                <div class="form-actions">
                    <button type="button" class="btn" onclick="closeModal('add-student-modal')">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Menu mobile
        const mobileMenu = document.getElementById('mobile-menu');
        const navbarMenu = document.querySelector('.navbar-menu');

        mobileMenu.addEventListener('click', function() {
            this.classList.toggle('active');
            navbarMenu.classList.toggle('active');
        });

        // Afficher la date actuelle
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        const today = new Date();
        document.getElementById('current-date').textContent = today.toLocaleDateString('fr-FR', options);

        // Gestion de la pagination
        document.getElementById('prev-page').addEventListener('click', function() {
            const currentPage = <?= $page ?>;
            if (currentPage > 1) {
                updateUrlParameter('page', currentPage - 1);
            }
        });

        document.getElementById('next-page').addEventListener('click', function() {
            const currentPage = <?= $page ?>;
            const totalPages = <?= $studentsData['total_pages'] ?>;
            if (currentPage < totalPages) {
                updateUrlParameter('page', currentPage + 1);
            }
        });

        // Gestion de la recherche et des filtres
        const searchInput = document.getElementById('search-input');
        const filiereFilter = document.getElementById('filiere-filter');
        const classFilter = document.getElementById('class-filter');

        [searchInput, filiereFilter, classFilter].forEach(element => {
            element.addEventListener('change', function() {
                updateFilters();
            });
        });

        searchInput.addEventListener('input', debounce(function() {
            updateFilters();
        }, 300));

        function updateFilters() {
            const params = new URLSearchParams(window.location.search);

            if (searchInput.value) {
                params.set('search', searchInput.value);
            } else {
                params.delete('search');
            }

            if (filiereFilter.value) {
                params.set('filiere', filiereFilter.value);
            } else {
                params.delete('filiere');
            }

            if (classFilter.value) {
                params.set('classe', classFilter.value);
            } else {
                params.delete('classe');
            }

            params.delete('page'); // Retour à la première page avec les nouveaux filtres
            window.location.search = params.toString();
        }

        function updateUrlParameter(param, value) {
            const url = new URL(window.location);
            url.searchParams.set(param, value);
            window.location.href = url.toString();
        }

        // Fonction debounce pour limiter les appels lors de la saisie
        function debounce(func, wait) {
            let timeout;
            return function() {
                const context = this,
                    args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(function() {
                    func.apply(context, args);
                }, wait);
            };
        }

        // Fonctions pour la modal
        function openAddStudentModal() {
            document.getElementById('add-student-modal').style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Gestion du formulaire d'ajout
        document.getElementById('add-student-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.append('action', 'add_student');

            fetch('dashboard.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        closeModal('add-student-modal');
                        window.location.reload();
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Une erreur est survenue lors de l\'ajout de l\'étudiant');
                });
        });

        // Fonction pour supprimer un étudiant
        function deleteStudent(id) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer l'étudiant ID: ${id}?`)) {
                const formData = new FormData();
                formData.append('action', 'delete_student');
                formData.append('id', id);

                fetch('dashboard.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            window.location.reload();
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Une erreur est survenue lors de la suppression');
                    });
            }
        }

        // Mise à jour de la photo de profil
        document.getElementById('profile-upload').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const formData = new FormData();
                formData.append('action', 'update_profile_picture');
                formData.append('profile_picture', e.target.files[0]);

                fetch('dashboard.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('profile-image').src = data.path;
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Une erreur est survenue lors du téléchargement');
                    });
            }
        });

        // Fonction pour exporter les données
        function exportData() {
    // Créer une modal de sélection
    const format = prompt(
        "Sélectionnez le format d'export:\n\n" +
        "1. CSV (pour Excel)\n" +
        "2. Excel (XLSX)\n" +
        "3. PDF (pour impression)\n\n" +
        "Entrez le numéro correspondant:", "3"
    );

    let formatStr;
    switch(format) {
        case '1': formatStr = 'csv'; break;
        case '2': formatStr = 'excel'; break;
        case '3': 
        default:  formatStr = 'pdf';
    }

    // Construire l'URL avec les filtres
    const params = new URLSearchParams();
    params.append('format', formatStr);
    
    const search = document.getElementById('search-input').value;
    const filiere = document.getElementById('filiere-filter').value;
    const classe = document.getElementById('class-filter').value;
    
    if (search) params.append('search', search);
    if (filiere) params.append('filiere', filiere);
    if (classe) params.append('classe', classe);

    // Ouvrir dans un nouvel onglet pour le PDF
    if (formatStr === 'pdf') {
        window.open(`export_students.php?${params.toString()}`, '_blank');
    } else {
        window.location.href = `export_students.php?${params.toString()}`;
    }
}

        // Fonction de déconnexion
        function logout() {
            if (confirm("Êtes-vous sûr de vouloir vous déconnecter ?")) {
                window.location.href = "logout.php";
            }
        }

        // Mettre à jour les statistiques périodiquement
        function updateStats() {
            fetch('get_stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data) {
                        document.getElementById('student-count').textContent = data.student_count;
                        document.getElementById('grade-count').textContent = data.average_grade;
                        document.getElementById('ungraded-count').textContent = data.fail_rate + '%';
                    }
                })
                .catch(error => console.error('Error fetching stats:', error));
        }

        // Mettre à jour toutes les 30 secondes
        setInterval(updateStats, 30000);
    </script>
</body>

</html>