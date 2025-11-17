<?php
session_start();

// Vérifier si l'étudiant est connecté
if (!isset($_SESSION['student_logged_in']) ){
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

// Récupérer les informations de l'étudiant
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

// Grouper les notes par semestre et calculer les moyennes
$notes_par_semestre = [];
$moyennes = [];
$total_notes = 0;
$count_notes = 0;

foreach ($notes as $note) {
    $semestre = $note['semestre'];
    if (!isset($notes_par_semestre[$semestre])) {
        $notes_par_semestre[$semestre] = [];
        $moyennes[$semestre] = ['total' => 0, 'count' => 0];
    }
    $notes_par_semestre[$semestre][] = $note;
    $moyennes[$semestre]['total'] += $note['note'];
    $moyennes[$semestre]['count']++;
    $total_notes += $note['note'];
    $count_notes++;
}

foreach ($moyennes as $semestre => $data) {
    $moyennes[$semestre]['moyenne'] = $data['total'] / $data['count'];
}

$moyenne_generale = $count_notes > 0 ? $total_notes / $count_notes : 0;

// Récupérer le format demandé
$format = $_GET['format'] ?? 'pdf';

// Générer le relevé selon le format demandé
if ($format === 'pdf') {
    require 'vendor/autoload.php';
    
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    
    // En-tête
    $pdf->Cell(0, 10, 'Releve de Notes', 0, 1, 'C');
    $pdf->Ln(10);
    
    // Informations étudiant
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(0, 10, 'Nom: ' . $student['Nom_etudiant'] . ' ' . $student['Prenom_etudiant'], 0, 1);
    $pdf->Cell(0, 10, 'Filiere: ' . $student['Filière'], 0, 1);
    $pdf->Cell(0, 10, 'Classe: ' . $student['Classe'], 0, 1);
    $pdf->Ln(10);
    
    // Notes par semestre
    foreach ($notes_par_semestre as $semestre => $notes_semestre) {
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 10, 'Semestre ' . $semestre, 0, 1);
        $pdf->SetFont('Arial', '', 12);
        
        // En-tête du tableau
        $pdf->Cell(80, 10, 'Matiere', 1);
        $pdf->Cell(30, 10, 'Note', 1);
        $pdf->Cell(80, 10, 'Appreciation', 1);
        $pdf->Ln();
        
        // Notes
        foreach ($notes_semestre as $note) {
            $pdf->Cell(80, 10, $note['Nom_Matière'], 1);
            $pdf->Cell(30, 10, number_format($note['note'], 2), 1);
            $pdf->Cell(80, 10, $note['appreciation'] ?? '', 1);
            $pdf->Ln();
        }
        
        // Moyenne du semestre
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(110, 10, 'Moyenne du semestre', 1);
        $pdf->Cell(80, 10, number_format($moyennes[$semestre]['moyenne'], 2), 1);
        $pdf->Ln(15);
    }
    
    // Moyenne générale
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, 'Moyenne Generale: ' . number_format($moyenne_generale, 2), 0, 1);
    
    // Date
    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(0, 10, 'Emis le ' . date('d/m/Y'), 0, 1);
    
    // Output
    $pdf->Output('D', 'Releve_Notes_' . $student['Nom_etudiant'] . '.pdf');
    
} elseif ($format === 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="Releve_Notes_' . $student['Nom_etudiant'] . '.xlsx"');
    
    // Vous pouvez utiliser une bibliothèque comme PhpSpreadsheet pour un meilleur résultat
    // Ici, une version simplifiée en CSV avec extension xlsx
    
    $output = fopen('php://output', 'w');
    
    // En-tête
    fputcsv($output, ['Releve de Notes'], ';');
    fputcsv($output, [], ';');
    fputcsv($output, ['Nom:', $student['Nom_etudiant'] . ' ' . $student['Prenom_etudiant']], ';');
    fputcsv($output, ['Filiere:', $student['Filière']], ';');
    fputcsv($output, ['Classe:', $student['Classe']], ';');
    fputcsv($output, [], ';');
    
    // Notes par semestre
    foreach ($notes_par_semestre as $semestre => $notes_semestre) {
        fputcsv($output, ['Semestre ' . $semestre], ';');
        fputcsv($output, ['Matiere', 'Note', 'Appreciation'], ';');
        
        foreach ($notes_semestre as $note) {
            fputcsv($output, [
                $note['Nom_Matière'],
                number_format($note['note'], 2),
                $note['appreciation'] ?? ''
            ], ';');
        }
        
        fputcsv($output, ['Moyenne du semestre', number_format($moyennes[$semestre]['moyenne'], 2), ''], ';');
        fputcsv($output, [], ';');
    }
    
    // Moyenne générale
    fputcsv($output, ['Moyenne Generale', number_format($moyenne_generale, 2), ''], ';');
    fputcsv($output, [], ';');
    fputcsv($output, ['Emis le', date('d/m/Y'), ''], ';');
    
    fclose($output);
    
} else { // CSV par défaut
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename="Releve_Notes_' . $student['Nom_etudiant'] . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    // En-tête
    fputcsv($output, ['Releve de Notes']);
    fputcsv($output, []);
    fputcsv($output, ['Nom:', $student['Nom_etudiant'] . ' ' . $student['Prenom_etudiant']]);
    fputcsv($output, ['Filiere:', $student['Filière']]);
    fputcsv($output, ['Classe:', $student['Classe']]);
    fputcsv($output, []);
    
    // Notes par semestre
    foreach ($notes_par_semestre as $semestre => $notes_semestre) {
        fputcsv($output, ['Semestre ' . $semestre]);
        fputcsv($output, ['Matiere', 'Note', 'Appreciation']);
        
        foreach ($notes_semestre as $note) {
            fputcsv($output, [
                $note['Nom_Matière'],
                number_format($note['note'], 2),
                $note['appreciation'] ?? ''
            ]);
        }
        
        fputcsv($output, ['Moyenne du semestre', number_format($moyennes[$semestre]['moyenne'], 2), '']);
        fputcsv($output, []);
    }
    
    // Moyenne générale
    fputcsv($output, ['Moyenne Generale', number_format($moyenne_generale, 2), '']);
    fputcsv($output, []);
    fputcsv($output, ['Emis le', date('d/m/Y'), '']);
    
    fclose($output);
}
?>