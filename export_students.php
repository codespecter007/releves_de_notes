<?php
session_start();
// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("HTTP/1.1 401 Unauthorized");
    exit;
}
// Connexion à la base de données
$host = 'localhost:3306';
$dbname = 'relevesdenotes';
$username = 'root';
$password = '';
// Connexion à la base de données
require 'config.php'; // Fichier avec les infos de connexion
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    header("HTTP/1.1 500 Internal Server Error");
    exit("Erreur de connexion à la base de données");
}

// Récupérer les paramètres
$search = $_GET['search'] ?? '';
$filiere = $_GET['filiere'] ?? '';
$classe = $_GET['classe'] ?? '';
$format = strtolower($_GET['format'] ?? 'csv'); // Par défaut CSV

// Valider le format
if (!in_array($format, ['csv', 'excel', 'pdf'])) {
    $format = 'csv';
}

// Construire la requête SQL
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

try {
    // Récupérer les étudiants
    $stmt = $pdo->prepare("SELECT * FROM etudiant $whereClause ORDER BY Id_Etudiant DESC");
    $stmt->execute($params);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($students)) {
        header("HTTP/1.1 404 Not Found");
        exit("Aucun étudiant trouvé avec ces critères");
    }

    // Exporter selon le format choisi
    switch ($format) {
        case 'excel':
            exportExcel($students);
            break;
        case 'pdf':
            exportPDF($students);
            break;
        case 'csv':
        default:
            exportCSV($students);
    }
} catch (PDOException $e) {
    header("HTTP/1.1 500 Internal Server Error");
    exit("Erreur lors de l'export des données: " . $e->getMessage());
}

// Fonction d'export CSV
function exportCSV($data) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=etudiants_' . date('Y-m-d') . '.csv');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Nom', 'Prénom', 'Email', 'Filière', 'Classe', 'Date Naissance', 'Aspiration'], ';');
    
    foreach ($data as $student) {
        fputcsv($output, [
            $student['Id_Etudiant'],
            $student['Nom_etudiant'],
            $student['Prenom_etudiant'],
            $student['email_etudiant'],
            $student['Filière'],
            $student['Classe'],
            $student['Date_de_naissance'],
            $student['Aspiration'] ?? ''
        ], ';');
    }
    fclose($output);
    exit;
}

// Fonction d'export Excel (nécessite PhpSpreadsheet)
function exportExcel($data) {
    require 'vendor/autoload.php';
    
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // En-têtes
    $sheet->setCellValue('A1', 'ID');
    $sheet->setCellValue('B1', 'Nom');
    $sheet->setCellValue('C1', 'Prénom');
    $sheet->setCellValue('D1', 'Email');
    $sheet->setCellValue('E1', 'Filière');
    $sheet->setCellValue('F1', 'Classe');
    $sheet->setCellValue('G1', 'Date Naissance');
    $sheet->setCellValue('H1', 'Aspiration');
    
    // Données
    $row = 2;
    foreach ($data as $student) {
        $sheet->setCellValue('A'.$row, $student['Id_Etudiant']);
        $sheet->setCellValue('B'.$row, $student['Nom_etudiant']);
        $sheet->setCellValue('C'.$row, $student['Prenom_etudiant']);
        $sheet->setCellValue('D'.$row, $student['email_etudiant']);
        $sheet->setCellValue('E'.$row, $student['Filière']);
        $sheet->setCellValue('F'.$row, $student['Classe']);
        $sheet->setCellValue('G'.$row, $student['Date_de_naissance']);
        $sheet->setCellValue('H'.$row, $student['Aspiration'] ?? '');
        $row++;
    }
    
    // Formatage
    foreach(range('A','H') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
    
    // Envoyer le fichier
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="etudiants_' . date('Y-m-d') . '.xlsx"');
    
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}

// Fonction d'export PDF (nécessite TCPDF)
function exportPDF($data) {
    require 'vendor/autoload.php';
    
    $html = '<h1 style="text-align:center">Liste des étudiants</h1>';
    $html .= '<table border="1" cellpadding="5" cellspacing="0" width="100%">';
    $html .= '<tr style="background-color:#f2f2f2">';
    $html .= '<th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Filière</th><th>Classe</th><th>Date Naiss.</th>';
    $html .= '</tr>';
    
    foreach ($data as $student) {
        $html .= '<tr>';
        $html .= '<td>'.$student['Id_Etudiant'].'</td>';
        $html .= '<td>'.$student['Nom_etudiant'].'</td>';
        $html .= '<td>'.$student['Prenom_etudiant'].'</td>';
        $html .= '<td>'.$student['email_etudiant'].'</td>';
        $html .= '<td>'.$student['Filière'].'</td>';
        $html .= '<td>'.$student['Classe'].'</td>';
        $html .= '<td>'.$student['Date_de_naissance'].'</td>';
        $html .= '</tr>';
    }
    
    $html .= '</table>';
    
    $mpdf = new \Mpdf\Mpdf();
    $mpdf->WriteHTML($html);
    $mpdf->Output('etudiants_' . date('Y-m-d') . '.pdf', 'D');
    exit;
}