<?php
session_start();
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_form.php");
    exit;
}

// Vérifier que l'ID étudiant est fourni
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$studentId = $_GET['id'];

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

// Récupérer les informations de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Id_Etudiant = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    header("Location: dashboard.php");
    exit;
}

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

// Calculer les statistiques
$stats = [
    'total_notes' => 0,
    'moyenne_generale' => 0,
    'notes_s1' => [],
    'notes_s2' => [],
    'matieres' => []
];

foreach ($notes as $note) {
    $stats['total_notes']++;
    $stats['moyenne_generale'] += $note['note'];
    
    if ($note['semestre'] === 'S1') {
        $stats['notes_s1'][] = $note['note'];
    } else {
        $stats['notes_s2'][] = $note['note'];
    }
    
    if (!isset($stats['matieres'][$note['Id_Matière']])) {
        $stats['matieres'][$note['Id_Matière']] = [
            'nom' => $note['Nom_Matière'],
            'notes' => [],
            'moyenne' => 0
        ];
    }
    $stats['matieres'][$note['Id_Matière']]['notes'][] = $note['note'];
}

// Calcul des moyennes
if ($stats['total_notes'] > 0) {
    $stats['moyenne_generale'] = number_format($stats['moyenne_generale'] / $stats['total_notes'], 2);
    
    foreach ($stats['matieres'] as &$matiere) {
        $matiere['moyenne'] = number_format(array_sum($matiere['notes']) / count($matiere['notes']), 2);
    }
    unset($matiere);
}

// Récupérer les observations
$stmt = $pdo->prepare("SELECT * FROM observation WHERE Id_Etudiant_Etudiant = ?");
$stmt->execute([$studentId]);
$observations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'Étudiant - <?= htmlspecialchars($student['Nom_etudiant']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Styles de base similaires au dashboard */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f7fa;
            color: #333;
            margin-left: 200px;
           
        }
        
        
        
        .card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            margin-bottom: 20px;
            flex-direction: column;
        }
        
        .student-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .student-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: #3498db;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-right: 20px;
            
        }
        
        .student-info h1 {
            margin: 0;
            color: #2c3e50;
            
        }
        
        .student-meta {
            color: #7f8c8d;
            margin-top: 5px;
        }
        
        .stats-grid {
            display: flex;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
            flex-direction: row;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 15px;
            text-align: center;
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
            margin: 10px 0;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 0.9rem;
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
        
        .semester-section {
            margin-bottom: 30px;
        }
        
        .semester-title {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
            margin-bottom: 15px;
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
            text-decoration: none;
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
        
        .btn-back {
            background-color: #7f8c8d;
            color: white;
            margin-bottom: 20px;
        }
        
        .btn-back:hover {
            background-color: #6c7a7d;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .badge-success {
            background-color: #2ecc71;
            color: white;
        }
        
        .badge-warning {
            background-color: #f39c12;
            color: white;
        }
        
        .badge-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .observation-card {
            background-color: #f8f9fa;
            border-left: 4px solid #3498db;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 0 4px 4px 0;
        }
        
        .observation-date {
            color: #7f8c8d;
            font-size: 0.8rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <?php include('Navigation.php') ?>
    
    <div class="container">
        <a href="dashboard.php" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Retour au tableau de bord
        </a>
        
        <div class="card">
            <div class="student-header">
                <div class="student-avatar">
                    <?= strtoupper(substr($student['Prenom_etudiant'], 0, 1) . substr($student['Nom_etudiant'], 0, 1)) ?>
                </div>
                <div class="student-info">
                    <h1><?= htmlspecialchars($student['Prenom_etudiant'] . ' ' . $student['Nom_etudiant']) ?></h1>
                    <div class="student-meta">
                        <span><i class="fas fa-envelope"></i> <?= htmlspecialchars($student['email_etudiant']) ?></span>
                        <span style="margin: 0 10px;">|</span>
                        <span><i class="fas fa-graduation-cap"></i> <?= htmlspecialchars($student['Filière']) ?> - <?= htmlspecialchars($student['Classe']) ?></span>
                        <?php if ($student['Date_de_naissance']): ?>
                            <span style="margin: 0 10px;">|</span>
                            <span><i class="fas fa-birthday-cake"></i> <?= date('d/m/Y', strtotime($student['Date_de_naissance'])) ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($student['Aspiration']): ?>
                        <div class="student-meta" style="margin-top: 10px;">
                            <i class="fas fa-bullseye"></i> <strong>Aspiration:</strong> <?= htmlspecialchars($student['Aspiration']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Moyenne Générale</div>
                    <div class="stat-value"><?= $stats['moyenne_generale'] ?></div>
                    <div>
                        <?php 
                        $badgeClass = 'badge-';
                        if ($stats['moyenne_generale'] >= 14) $badgeClass .= 'success';
                        elseif ($stats['moyenne_generale'] >= 10) $badgeClass .= 'warning';
                        else $badgeClass .= 'danger';
                        ?>
                        <span class="badge <?= $badgeClass ?>">
                            <?= $stats['moyenne_generale'] >= 10 ? 'Admis' : 'Non admis' ?>
                        </span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Notes S1</div>
                    <div class="stat-value"><?= count($stats['notes_s1']) ?></div>
                    <div class="stat-label">
                        <?= count($stats['notes_s1']) > 0 ? 'Moyenne: ' . number_format(array_sum($stats['notes_s1']) / count($stats['notes_s1']), 2) : 'Aucune note' ?>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Notes S2</div>
                    <div class="stat-value"><?= count($stats['notes_s2']) ?></div>
                    <div class="stat-label">
                        <?= count($stats['notes_s2']) > 0 ? 'Moyenne: ' . number_format(array_sum($stats['notes_s2']) / count($stats['notes_s2']), 2) : 'Aucune note' ?>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-label">Total Notes</div>
                    <div class="stat-value"><?= $stats['total_notes'] ?></div>
                    <div class="stat-label"><?= count($stats['matieres']) ?> matières</div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <h2 class="semester-title">Notes par Semestre</h2>
            
            <div class="semester-section">
                <h3>Semestre 1</h3>
                <?php if (count($stats['notes_s1']) > 0): ?>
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
                                <?php foreach ($notes as $note): ?>
                                    <?php if ($note['semestre'] === 'S1'): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($note['Nom_Matière']) ?></td>
                                            <td>
                                                <?= $note['note'] ?>
                                                <?php 
                                                $badgeClass = 'badge-';
                                                if ($note['note'] >= 14) $badgeClass .= 'success';
                                                elseif ($note['note'] >= 10) $badgeClass .= 'warning';
                                                else $badgeClass .= 'danger';
                                                ?>
                                                <span class="badge <?= $badgeClass ?>">
                                                    <?= $note['note'] >= 10 ? 'Validé' : 'Non validé' ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($note['appreciation']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($note['date_creation'])) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>Aucune note enregistrée pour le semestre 1.</p>
                <?php endif; ?>
            </div>
            
            <div class="semester-section">
                <h3>Semestre 2</h3>
                <?php if (count($stats['notes_s2']) > 0): ?>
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
                                <?php foreach ($notes as $note): ?>
                                    <?php if ($note['semestre'] === 'S2'): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($note['Nom_Matière']) ?></td>
                                            <td>
                                                <?= $note['note'] ?>
                                                <?php 
                                                $badgeClass = 'badge-';
                                                if ($note['note'] >= 14) $badgeClass .= 'success';
                                                elseif ($note['note'] >= 10) $badgeClass .= 'warning';
                                                else $badgeClass .= 'danger';
                                                ?>
                                                <span class="badge <?= $badgeClass ?>">
                                                    <?= $note['note'] >= 10 ? 'Validé' : 'Non validé' ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($note['appreciation']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($note['date_creation'])) ?></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>Aucune note enregistrée pour le semestre 2.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <h2>Moyennes par Matière</h2>
            <?php if (count($stats['matieres']) > 0): ?>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Matière</th>
                                <th>Nombre de notes</th>
                                <th>Moyenne</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['matieres'] as $matiere): ?>
                                <tr>
                                    <td><?= htmlspecialchars($matiere['nom']) ?></td>
                                    <td><?= count($matiere['notes']) ?></td>
                                    <td><?= $matiere['moyenne'] ?></td>
                                    <td>
                                        <?php 
                                        $badgeClass = 'badge-';
                                        if ($matiere['moyenne'] >= 14) $badgeClass .= 'success';
                                        elseif ($matiere['moyenne'] >= 10) $badgeClass .= 'warning';
                                        else $badgeClass .= 'danger';
                                        ?>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= $matiere['moyenne'] >= 10 ? 'Validé' : 'Non validé' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>Aucune moyenne disponible pour les matières.</p>
            <?php endif; ?>
        </div>
        
        <?php if (!empty($observations)): ?>
            <div class="card">
                <h2>Observations</h2>
                <?php foreach ($observations as $observation): ?>
                    <div class="observation-card">
                        <div class="observation-text">
                            <strong>Note: <?= $observation['Note'] ?></strong>
                            <p><?= htmlspecialchars($observation['Appréciation']) ?></p>
                        </div>
                        <?php if ($observation['Id_Matière_Matière']): ?>
                            <?php 
                            $stmt = $pdo->prepare("SELECT Nom_Matière FROM matière WHERE Id_Matière = ?");
                            $stmt->execute([$observation['Id_Matière_Matière']]);
                            $matiere = $stmt->fetch(PDO::FETCH_ASSOC);
                            ?>
                            <div class="observation-meta">
                                <span>Matière: <?= htmlspecialchars($matiere['Nom_Matière']) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        
    
    <script>
        // Fonction pour exporter les données de l'étudiant
        function exportStudentData() {
            const format = prompt(
                "Sélectionnez le format d'export:\n\n" +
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
                window.open(`export_student.php?id=<?= $student['Id_Etudiant'] ?>&format=${formatStr}`, '_blank');
            } else {
                window.location.href = `export_student.php?id=<?= $student['Id_Etudiant'] ?>&format=${formatStr}`;
            }
        }

        // Ajouter un bouton d'export si nécessaire
        document.addEventListener('DOMContentLoaded', function() {
            const actionsCard = document.querySelector('.card:last-child');
            if (actionsCard) {
                const exportBtn = document.createElement('a');
                exportBtn.className = 'btn btn-primary';
                exportBtn.innerHTML = '<i class="fas fa-file-export"></i> Exporter les données';
                exportBtn.style.marginLeft = '10px';
                exportBtn.onclick = exportStudentData;
                actionsCard.appendChild(exportBtn);
            }
        });
    </script>
</body>
</html>