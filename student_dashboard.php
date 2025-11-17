<?php
session_start();

// Vérifier si l'étudiant est connecté
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header("Location: Login.php");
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

// Récupérer les informations de l'étudiant connecté
$studentId = $_SESSION['student_id'];
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Id_Etudiant = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Récupérer les notes de l'étudiant
$stmt = $pdo->prepare("
    SELECT n.*, m.Nom_Matière 
    FROM notes n
    JOIN matière m ON n.Id_Matière = m.Id_Matière
    WHERE n.Id_Etudiant = ?
    ORDER BY n.semestre, m.Nom_Matière
");
$stmt->execute([$studentId]);
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculer les moyennes par semestre
$moyennes = [];
foreach ($notes as $note) {
    $semestre = $note['semestre'];
    if (!isset($moyennes[$semestre])) {
        $moyennes[$semestre] = ['total' => 0, 'count' => 0];
    }
    $moyennes[$semestre]['total'] += $note['note'];
    $moyennes[$semestre]['count']++;
}

// Calculer la moyenne générale
$moyenne_generale = 0;
$total_notes = 0;
$count_notes = 0;
foreach ($moyennes as $semestre => $data) {
    $moyennes[$semestre]['moyenne'] = $data['total'] / $data['count'];
    $total_notes += $data['total'];
    $count_notes += $data['count'];
}
$moyenne_generale = $count_notes > 0 ? number_format($total_notes / $count_notes, 2) : 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Étudiant - Tableau de Bord</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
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
        
        .profile-container {
            display: flex;
            align-items: center;
        }
        
        .profile-picture {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            margin-left: 20px;
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2c3e50;
            font-weight: bold;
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
            margin-bottom: 20px;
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
        
        .bg-green {
            background-color: #2ecc71;
        }
        
        .bg-purple {
            background-color: #9b59b6;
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
        
        .table-responsive {
            overflow-x: auto;
            margin-bottom: 20px;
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
        
        .semester-title {
            margin: 30px 0 15px 0;
            color: #2c3e50;
            padding-bottom: 5px;
            border-bottom: 2px solid #3498db;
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
        }
        
        .btn-export:hover {
            background-color: #27ae60;
        }
        
        .note-success {
            color: #2ecc71;
            font-weight: bold;
        }
        
        .note-danger {
            color: #e74c3c;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .navbar-container {
                flex-wrap: wrap;
            }
            
            .navbar-menu {
                width: 100%;
                flex-direction: column;
                margin-top: 15px;
            }
            
            .navbar-item {
                margin: 5px 0;
            }
            
            .dashboard-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <a href="student_dashboard.php">Espace Étudiant</a>
            </div>
            <ul class="navbar-menu">
                <li class="navbar-item">
                    <a href="student_dashboard.php" class="navbar-link"><i class="fas fa-home"></i> Tableau de bord</a>
                </li>
                <li class="navbar-item">
                    <a href="#" class="navbar-link" onclick="generateTranscript()"><i class="fas fa-file-download"></i> Relevé de notes</a>
                </li>
                <li class="navbar-item">
                    <a href="Acceuil.php" class="navbar-link" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                </li>
                <li class="navbar-item">
                    <div class="profile-container">
                        <span><?= htmlspecialchars($student['Prenom_etudiant']) ?></span>
                        <div class="profile-picture">
                            <?= strtoupper(substr($student['Prenom_etudiant'], 0, 1) . substr($student['Nom_etudiant'], 0, 1)) ?>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-content">
        <div class="container">
            <div class="dashboard-title">
                <h1>Tableau de Bord Étudiant</h1>
                <div class="user-info">
                    <span id="current-date"></span>
                    <span id="welcome-message">Bienvenue, <?= htmlspecialchars($student['Prenom_etudiant'] . ' ' . $student['Nom_etudiant']) ?></span>
                </div>
            </div>

            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-icon bg-blue">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="card-info">
                        <h3>Filière</h3>
                        <p><?= htmlspecialchars($student['Filière']) ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-green">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="card-info">
                        <h3>Classe</h3>
                        <p><?= htmlspecialchars($student['Classe']) ?></p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-icon bg-purple">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="card-info">
                        <h3>Moyenne Générale</h3>
                        <p><?= $moyenne_generale ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Mes Notes</h2>
                <button class="btn btn-export" onclick="generateTranscript()">
                    <i class="fas fa-file-export"></i> Générer Relevé
                </button>
            </div>

            <?php
            // Grouper les notes par semestre
            $notes_par_semestre = [];
            foreach ($notes as $note) {
                $semestre = $note['semestre'];
                if (!isset($notes_par_semestre[$semestre])) {
                    $notes_par_semestre[$semestre] = [];
                }
                $notes_par_semestre[$semestre][] = $note;
            }

            // Afficher les notes par semestre
            foreach ($notes_par_semestre as $semestre => $notes_semestre):
            ?>
                <h3 class="semester-title">Semestre <?= htmlspecialchars($semestre) ?></h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Matière</th>
                                <th>Note</th>
                                <th>Appréciation</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($notes_semestre as $note): ?>
                                <tr>
                                    <td><?= htmlspecialchars($note['Nom_Matière']) ?></td>
                                    <td class="<?= $note['note'] >= 10 ? 'note-success' : 'note-danger' ?>">
                                        <?= number_format($note['note'], 2) ?>
                                    </td>
                                    <td><?= htmlspecialchars($note['appreciation'] ?? '') ?></td>
                                    <td><?= date('d/m/Y', strtotime($note['date_creation'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr style="background-color: #f8f9fa; font-weight: bold;">
                                <td colspan="3">Moyenne du semestre</td>
                                <td><?= isset($moyennes[$semestre]) ? number_format($moyennes[$semestre]['moyenne'], 2) : 'N/A' ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>

            <?php if (empty($notes)): ?>
                <p style="text-align: center;">Aucune note disponible pour le moment.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Afficher la date actuelle
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };
        const today = new Date();
        document.getElementById('current-date').textContent = today.toLocaleDateString('fr-FR', options);

        // Fonction pour générer le relevé de notes
        function generateTranscript() {
            const format = prompt(
                "Sélectionnez le format du relevé:\n\n" +
                "1. PDF (pour impression)\n" +
                "2. Excel (XLSX)\n" +
                "3. CSV (pour Excel)\n\n" +
                "Entrez le numéro correspondant:", "1"
            );

            let formatStr;
            switch(format) {
                case '2': formatStr = 'excel'; break;
                case '3': formatStr = 'csv'; break;
                case '1': 
                default:  formatStr = 'pdf';
            }

            // Ouvrir dans un nouvel onglet pour le PDF
            if (formatStr === 'pdf') {
                window.open(`generate_transcript.php?format=${formatStr}`, '_blank');
            } else {
                window.location.href = `generate_transcript.php?format=${formatStr}`;
            }
        }

        // Fonction de déconnexion
        function logout() {
            if (confirm("Êtes-vous sûr de vouloir vous déconnecter ?")) {
                window.location.href = "logout_student.php";
            }
        }

        // Rafraîchir les données périodiquement (toutes les 5 minutes)
        setTimeout(() => {
            window.location.reload();
        }, 300000);
    </script>
</body>
</html>