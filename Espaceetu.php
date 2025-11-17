<?php
session_start();
require 'Db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: Espaceetu.php");
    exit();
}

$studentId = $_SESSION['student_id'];

// Récupérer les informations de l'étudiant
$stmt = $conn->prepare("SELECT * FROM etudiant WHERE Id_Etudiant = ?");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    session_destroy();
    header("Location: Espaceetu.php");
    exit();
}

// Récupérer les notes et observations
$stmt = $conn->prepare("
    SELECT o.Note, o.Appréciation, m.Nom_Matière, m.Crédit, mod.Nom_Module, mod.Description
    FROM observation o
    LEFT JOIN matière m ON o.Id_Matière_Matière = m.Id_Matière
    LEFT JOIN module mod ON o.Id_Module_Module = mod.Id_Module
    WHERE o.Id_Etudiant_Etudiant = ?
    ORDER BY mod.Nom_Module, m.Nom_Matière
");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$grades = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Organiser les notes par module
$gradesByModule = [];
foreach ($grades as $grade) {
    $moduleName = $grade['Nom_Module'] ?? 'Autres';
    if (!isset($gradesByModule[$moduleName])) {
        $gradesByModule[$moduleName] = [
            'description' => $grade['Description'] ?? '',
            'grades' => []
        ];
    }
    $gradesByModule[$moduleName]['grades'][] = $grade;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relevés de Notes - Espace Étudiant</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2ecc71;
            --dark-color: #2c3e50;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--light-color);
            color: #333;
        }
        
        .header {
            background-color: var(--primary-color);
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem;
        }
        
        .student-info {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .student-identity {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .student-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.5rem;
        }
        
        .student-details h2 {
            margin: 0;
            color: var(--dark-color);
        }
        
        .student-details p {
            margin: 0.25rem 0;
            color: #666;
        }
        
        .student-actions {
            display: flex;
            gap: 1rem;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .module-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            overflow: hidden;
        }
        
        .module-header {
            background-color: var(--primary-color);
            color: white;
            padding: 0.75rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .module-title {
            margin: 0;
            font-size: 1.1rem;
        }
        
        .module-description {
            padding: 0.5rem 1rem;
            color: #666;
            font-size: 0.9rem;
            border-bottom: 1px solid #eee;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: var(--dark-color);
        }
        
        tr:hover {
            background-color: #f8f9fa;
        }
        
        .grade-A {
            color: #27ae60;
            font-weight: bold;
        }
        
        .grade-B {
            color: #2ecc71;
            font-weight: bold;
        }
        
        .grade-C {
            color: #f39c12;
            font-weight: bold;
        }
        
        .grade-D {
            color: #e67e22;
            font-weight: bold;
        }
        
        .grade-F {
            color: #e74c3c;
            font-weight: bold;
        }
        
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #666;
        }
        
        .empty-state i {
            font-size: 3rem;
            color: #ddd;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .student-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .student-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .btn {
                flex: 1;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Relevés de Notes</h1>
        <form action="logout.php" method="post">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
    </div>
    
    <div class="container">
        <div class="student-info">
            <div class="student-identity">
                <div class="student-avatar">
                    <?php 
                    $initials = '';
                    if (isset($student['Prenom_etudiant']) && isset($student['Nom_etudiant'])) {
                        $initials = strtoupper(substr($student['Prenom_etudiant'], 0, 1) . substr($student['Nom_etudiant'], 0, 1));
                    }
                    echo htmlspecialchars($initials); 
                    ?>
                </div>
                <div class="student-details">
                    <h2><?php echo htmlspecialchars(($student['Prenom_etudiant'] ?? '') . ' ' . ($student['Nom_etudiant'] ?? '')); ?></h2>
                    <p><?php echo htmlspecialchars(($student['Filière'] ?? '') . ' - ' . ($student['Classe'] ?? '')); ?></p>
                </div>
            </div>
            <div class="student-actions">
                <button class="btn btn-primary" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button class="btn btn-primary">
                    <i class="fas fa-cog"></i> Paramètres
                </button>
            </div>
        </div>
        
        <?php if (count($grades) > 0): ?>
            <?php foreach ($gradesByModule as $moduleName => $moduleData): ?>
                <div class="module-card">
                    <div class="module-header">
                        <h3 class="module-title"><?php echo htmlspecialchars($moduleName); ?></h3>
                    </div>
                    
                    <?php if (!empty($moduleData['description'])): ?>
                        <div class="module-description">
                            <?php echo htmlspecialchars($moduleData['description']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>Matière</th>
                                <th>Crédits</th>
                                <th>Note</th>
                                <th>Appréciation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($moduleData['grades'] as $grade): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($grade['Nom_Matière'] ?? 'Non spécifié'); ?></td>
                                    <td><?php echo $grade['Crédit'] ?? '-'; ?></td>
                                    <td>
                                        <?php if ($grade['Note'] !== null): ?>
                                            <?php 
                                            $noteClass = '';
                                            if ($grade['Note'] >= 16) $noteClass = 'grade-A';
                                            elseif ($grade['Note'] >= 14) $noteClass = 'grade-B';
                                            elseif ($grade['Note'] >= 12) $noteClass = 'grade-C';
                                            elseif ($grade['Note'] >= 10) $noteClass = 'grade-D';
                                            else $noteClass = 'grade-F';
                                            ?>
                                            <span class="<?php echo $noteClass; ?>">
                                                <?php echo number_format($grade['Note'], 2); ?>/20
                                            </span>
                                        <?php else: ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $grade['Appréciation'] ? htmlspecialchars($grade['Appréciation']) : 'Aucune appréciation'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h3>Aucune note enregistrée</h3>
                <p>Vos relevés de notes apparaîtront ici une fois disponibles.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>