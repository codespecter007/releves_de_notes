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
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérification de l'authentification de l'admin
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Récupération des données pour les listes déroulantes
$students = $pdo->query("SELECT * FROM etudiant")->fetchAll(PDO::FETCH_ASSOC);
$matieres = $pdo->query("SELECT * FROM matière")->fetchAll(PDO::FETCH_ASSOC);
$modules = $pdo->query("SELECT * FROM module")->fetchAll(PDO::FETCH_ASSOC);

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {

        function exportWithPhpSpreadsheet($data, $format = 'excel')
        {
            require 'vendor/autoload.php';

            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // En-têtes
            $sheet->setCellValue('A1', 'ID');
            $sheet->setCellValue('B1', 'Nom Étudiant');
            $sheet->setCellValue('C1', 'Prénom Étudiant');
            $sheet->setCellValue('D1', 'Matière');
            $sheet->setCellValue('E1', 'Note (/20)');
            $sheet->setCellValue('F1', 'Crédits');
            $sheet->setCellValue('G1', 'Semestre');
            $sheet->setCellValue('H1', 'Appréciation');
            $sheet->setCellValue('I1', 'Date');

            // Données
            $row = 2;
            foreach ($data as $note) {
                $sheet->setCellValue('A' . $row, $note['id']);
                $sheet->setCellValue('B' . $row, $note['Nom_etudiant']);
                $sheet->setCellValue('C' . $row, $note['Prenom_etudiant']);
                $sheet->setCellValue('D' . $row, $note['Nom_Matière']);
                $sheet->setCellValue('E' . $row, $note['note']);
                $sheet->setCellValue('F' . $row, $note['Crédit']);
                $sheet->setCellValue('G' . $row, $note['semestre']);
                $sheet->setCellValue('H' . $row, $note['appreciation'] ?? '');
                $sheet->setCellValue('I' . $row, date('d/m/Y H:i', strtotime($note['date_creation'])));
                $row++;
            }

            // Formatage automatique des colonnes
            foreach (range('A', 'I') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // En-têtes selon le format
            if ($format === 'excel') {
                header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
                header('Content-Disposition: attachment;filename="export_notes_' . date('Y-m-d') . '.xlsx"');
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            } else {
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment;filename="export_notes_' . date('Y-m-d') . '.csv"');
                $writer = new \PhpOffice\PhpSpreadsheet\Writer\Csv($spreadsheet);
                $writer->setDelimiter(';');
                $writer->setEnclosure('');
                $writer->setLineEnding("\r\n");
                $writer->setSheetIndex(0);
            }

            $writer->save('php://output');
            exit;
        }

        function exportExcel($data)
        {
            require_once 'vendor/autoload.php';

            $header = [
                'ID' => 'integer',
                'Nom Étudiant' => 'string',
                'Prénom Étudiant' => 'string',
                'Matière' => 'string',
                'Note (/20)' => '0.0',
                'Crédits' => 'integer',
                'Semestre' => 'string',
                'Appréciation' => 'string',
                'Date' => 'datetime'
            ];

            $rows = [];
            foreach ($data as $note) {
                $rows[] = [
                    $note['id'],
                    $note['Nom_etudiant'],
                    $note['Prenom_etudiant'],
                    $note['Nom_Matière'],
                    $note['note'],
                    $note['Crédit'],
                    $note['semestre'],
                    $note['appreciation'] ?? '',
                    date('Y-m-d H:i:s', strtotime($note['date_creation']))
                ];
            }

            $writer = new XLSXWriter();
            $writer->writeSheetHeader('Notes', $header);
            $writer->writeSheet($rows);

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="export_notes_' . date('Y-m-d') . '.xlsx"');
            $writer->writeToStdOut();
            exit;
        }
        function exportCSV($data)
        {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=export_notes_' . date('Y-m-d') . '.csv');

            $output = fopen('php://output', 'w');

            // En-têtes CSV
            fputcsv($output, [
                'ID',
                'Nom Étudiant',
                'Prénom Étudiant',
                'Matière',
                'Note (/20)',
                'Crédits',
                'Semestre',
                'Appréciation',
                'Date'
            ], ';');

            // Données
            foreach ($data as $note) {
                fputcsv($output, [
                    $note['id'],
                    $note['Nom_etudiant'],
                    $note['Prenom_etudiant'],
                    $note['Nom_Matière'],
                    $note['note'],
                    $note['Crédit'],
                    $note['semestre'],
                    $note['appreciation'] ?? '',
                    date('d/m/Y H:i', strtotime($note['date_creation']))
                ], ';');
            }

            fclose($output);
        }

        switch ($_POST['action']) {
            case 'add_note':
                $id_etudiant = $_POST['id_etudiant'];
                $id_matiere = $_POST['id_matiere'];
                $note = $_POST['note'];
                $semestre = $_POST['semestre'];
                $appreciation = $_POST['appreciation'];

                $stmt = $pdo->prepare("INSERT INTO notes (Id_Etudiant, Id_Matière, note, semestre, appreciation) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$id_etudiant, $id_matiere, $note, $semestre, $appreciation]);

                // Insérer aussi dans la table observation
                $stmt = $pdo->prepare("INSERT INTO observation (Note, Appréciation, Id_Etudiant_Etudiant, Id_Matière_Matière) VALUES (?, ?, ?, ?)");
                $stmt->execute([$note, $appreciation, $id_etudiant, $id_matiere]);

                echo json_encode(['success' => true, 'message' => 'Note ajoutée avec succès']);
                exit;

            case 'update_note':
                $id = $_POST['id'];
                $note = $_POST['note'];
                $semestre = $_POST['semestre'];
                $appreciation = $_POST['appreciation'];

                $stmt = $pdo->prepare("UPDATE notes SET note = ?, semestre = ?, appreciation = ? WHERE id = ?");
                $stmt->execute([$note, $semestre, $appreciation, $id]);

                echo json_encode(['success' => true, 'message' => 'Note mise à jour avec succès']);
                exit;

            case 'delete_note':
                $id = $_POST['id'];

                $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
                $stmt->execute([$id]);

                echo json_encode(['success' => true, 'message' => 'Note supprimée avec succès']);
                exit;
            case 'export_notes':
                // Récupérer les paramètres de filtre
                $search = isset($_POST['search']) ? "%" . $_POST['search'] . "%" : "%";
                $student_filter = isset($_POST['student_filter']) ? $_POST['student_filter'] : '';
                $course_filter = isset($_POST['course_filter']) ? $_POST['course_filter'] : '';
                $semester_filter = isset($_POST['semester_filter']) ? $_POST['semester_filter'] : '';

                // Construire la requête avec les mêmes filtres que pour l'affichage
                $sql = "SELECT n.id, e.Nom_etudiant, e.Prenom_etudiant, m.Nom_Matière, n.note, n.semestre, 
                   n.appreciation, n.date_creation, m.Crédit
            FROM notes n
            JOIN etudiant e ON n.Id_Etudiant = e.Id_Etudiant
            JOIN matière m ON n.Id_Matière = m.Id_Matière
            WHERE (e.Nom_etudiant LIKE ? OR e.Prenom_etudiant LIKE ? OR m.Nom_Matière LIKE ?)";

                $params = [$search, $search, $search];

                if (!empty($student_filter)) {
                    $sql .= " AND n.Id_Etudiant = ?";
                    $params[] = $student_filter;
                }

                if (!empty($course_filter)) {
                    $sql .= " AND n.Id_Matière = ?";
                    $params[] = $course_filter;
                }

                if (!empty($semester_filter)) {
                    $sql .= " AND n.semestre = ?";
                    $params[] = $semester_filter;
                }

                $sql .= " ORDER BY n.date_creation DESC";

                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $format = isset($_POST['format']) ? $_POST['format'] : 'excel';
                exportWithPhpSpreadsheet($notes, $format);
                break;

            // Fonction pour exporter en CSV

            // Fonction pour exporter en Excel (utilisant PHP_XLSXWriter)

            case 'get_notes':
                $search = isset($_POST['search']) ? "%" . $_POST['search'] . "%" : "%";
                $student_filter = isset($_POST['student_filter']) ? $_POST['student_filter'] : '';
                $course_filter = isset($_POST['course_filter']) ? $_POST['course_filter'] : '';
                $semester_filter = isset($_POST['semester_filter']) ? $_POST['semester_filter'] : '';

                $sql = "SELECT n.*, e.Nom_etudiant, e.Prenom_etudiant, m.Nom_Matière 
                        FROM notes n
                        JOIN etudiant e ON n.Id_Etudiant = e.Id_Etudiant
                        JOIN matière m ON n.Id_Matière = m.Id_Matière
                        WHERE (e.Nom_etudiant LIKE ? OR e.Prenom_etudiant LIKE ? OR m.Nom_Matière LIKE ?)";

                $params = [$search, $search, $search];

                if (!empty($student_filter)) {
                    $sql .= " AND n.Id_Etudiant = ?";
                    $params[] = $student_filter;
                }

                if (!empty($course_filter)) {
                    $sql .= " AND n.Id_Matière = ?";
                    $params[] = $course_filter;
                }

                if (!empty($semester_filter)) {
                    $sql .= " AND n.semestre = ?";
                    $params[] = $semester_filter;
                }

                $sql .= " ORDER BY n.date_creation DESC";

                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                echo json_encode($notes);
                exit;
            case 'generate_pdf':
                $student_id = $_POST['student_id'];

                // Récupérer les données comme pour le relevé
                $stmt = $pdo->prepare("SELECT n.*, m.Nom_Matière, m.Crédit 
                          FROM notes n
                          JOIN matière m ON n.Id_Matière = m.Id_Matière
                          WHERE n.Id_Etudiant = ?");
                $stmt->execute([$student_id]);
                $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Récupérer les infos étudiant
                $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Id_Etudiant = ?");
                $stmt->execute([$student_id]);
                $student = $stmt->fetch(PDO::FETCH_ASSOC);

                // Calculer la moyenne et la mention (comme précédemment)
                $total = 0;
                $credits = 0;
                foreach ($notes as $note) {
                    $total += $note['note'] * $note['Crédit'];
                    $credits += $note['Crédit'];
                }
                $average = $credits > 0 ? $total / $credits : 0;

                if ($average >= 16) $mention = "Excellent";
                elseif ($average >= 14) $mention = "Très Bien";
                elseif ($average >= 12) $mention = "Bien";
                elseif ($average >= 10) $mention = "Assez Bien";
                else $mention = "Non Admis";

                // Générer le HTML du PDF
                ob_start();
                include('releve_pdf_template.php');
                $html = ob_get_clean();

                // Utiliser une bibliothèque pour générer le PDF
                require_once 'vendor/autoload.php'; // Pour dompdf

                $dompdf = new \Dompdf\Dompdf();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('A4', 'portrait');
                $dompdf->render();

                // Envoyer le PDF au navigateur
                $dompdf->stream("releve_notes_{$student_id}.pdf", [
                    "Attachment" => true
                ]);
                exit;
            case 'get_student_notes':
                $student_id = $_POST['student_id'];

                $stmt = $pdo->prepare("SELECT n.*, m.Nom_Matière, m.Crédit 
                                      FROM notes n
                                      JOIN matière m ON n.Id_Matière = m.Id_Matière
                                      WHERE n.Id_Etudiant = ?");
                $stmt->execute([$student_id]);
                $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Calcul de la moyenne
                $total = 0;
                $credits = 0;
                foreach ($notes as $note) {
                    $total += $note['note'] * $note['Crédit'];
                    $credits += $note['Crédit'];
                }
                $average = $credits > 0 ? $total / $credits : 0;

                // Détermination de la mention
                if ($average >= 16) $mention = "Excellent";
                elseif ($average >= 14) $mention = "Très Bien";
                elseif ($average >= 12) $mention = "Bien";
                elseif ($average >= 10) $mention = "Assez Bien";
                else $mention = "Non Admis";

                // Récupération des infos étudiant
                $stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Id_Etudiant = ?");
                $stmt->execute([$student_id]);
                $student = $stmt->fetch(PDO::FETCH_ASSOC);

                echo json_encode([
                    'notes' => $notes,
                    'average' => round($average, 2),
                    'credits' => $credits,
                    'mention' => $mention,
                    'student' => $student
                ]);
                exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Notes - Notes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Styles de base */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
        }

        /* Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            font-size: 1.5rem;
            color: #2c3e50;
        }

        .user-profile {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: #7494ec;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: 10px;
        }

        /* Conteneur principal */
        .main-content {
            padding: 20px;
        }

        /* Notes Container */
        .notes-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
        }

        .notes-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 1.3rem;
            color: #2c3e50;
        }

        .notes-actions {
            display: flex;
            gap: 10px;
        }

        /* Boutons */
        .btn {
            padding: 8px 16px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: #7494ec;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5167d6;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        /* Search and Filter */
        .search-filter {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 20px;
        }

        .search-box {
            position: relative;
            flex: 1;
        }

        .search-box i {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }

        .search-box input {
            width: 100%;
            padding: 10px 10px 10px 35px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .filter-group {
            display: flex;
            gap: 10px;
        }

        .filter-select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            flex: 1;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        /* Note colors */
        .note-excellent {
            color: #28a745;
            font-weight: bold;
        }

        .note-good {
            color: #17a2b8;
        }

        .note-average {
            color: #ffc107;
        }

        .note-poor {
            color: #dc3545;
        }

        /* Actions buttons */
        .action-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            margin: 0 3px;
            color: #6c757d;
        }

        .action-btn:hover {
            color: #5167d6;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
        }

        /* Modals */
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

        .modal.show {
            display: flex;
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
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.2rem;
            color: #2c3e50;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6c757d;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Form styles */
        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }

        .form-group {
            flex: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        textarea.form-control {
            min-height: 100px;
        }

        /* Releve modal specific */
        .releve-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .releve-title {
            font-size: 1.5rem;
            color: #2c3e50;
        }

        .releve-subtitle {
            color: #6c757d;
        }

        .releve-student-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .releve-student-details p {
            margin-bottom: 5px;
        }

        .releve-student-photo img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #eee;
        }

        .releve-summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }

        .releve-summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .releve-summary-item:last-child {
            margin-bottom: 0;
        }

        .releve-summary-label {
            font-weight: 500;
        }

        .releve-footer {
            margin-top: 20px;
            text-align: center;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .releve-signature {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #333;
            display: inline-block;
        }

        /* Alert */
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background-color: #28a745;
            color: white;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateX(200%);
            transition: transform 0.3s;
            z-index: 1100;
        }

        .alert.show {
            transform: translateX(0);
        }

        .alert-danger {
            background-color: #dc3545;
        }

        .alert-warning {
            background-color: #ffc107;
            color: #212529;
        }

        .alert-info {
            background-color: #17a2b8;
        }

        /* Mobile menu button */
        .mobile-menu-btn {
            display: none;
            padding: 10px 15px;
            background-color: #7494ec;
            color: white;
            border: none;
            border-radius: 4px;
            align-items: center;
            gap: 8px;
            margin: 10px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .notes-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .filter-group {
                flex-direction: column;
                gap: 10px;
            }

            .form-row {
                flex-direction: column;
                gap: 15px;
            }

            .mobile-menu-btn {
                display: flex;
            }
        }
    </style>
</head>

<body>
    <?php include('Navigation.php') ?>
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" id="mobile-menu-btn">
        <i class="fas fa-bars"></i>
        <span>Menu</span>
    </button>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">Gestion des Notes</h1>
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-name">Admin</div>
                    <div class="user-role">Administrateur</div>
                </div>
                <div class="user-avatar">A</div>
            </div>
        </div>

        <!-- Notes Container -->
        <div class="notes-container">
            <div class="notes-header">
                <h2 class="section-title">Liste des Notes</h2>
                <div class="notes-actions">
                    <button class="btn btn-success" id="export-notes-btn">
                        <i class="fas fa-file-export"></i> Exporter
                    </button>
                    <button class="btn btn-primary" id="add-note-btn">
                        <i class="fas fa-plus"></i> Ajouter
                    </button>
                    <button class="btn btn-primary" id="generate-releve-btn">
                        <i class="fas fa-file-pdf"></i> Générer Relevé
                    </button>
                </div>
            </div>

            <div class="search-filter">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-notes-input" placeholder="Rechercher une note...">
                </div>
                <div class="filter-group">
                    <select id="student-filter" class="filter-select">
                        <option value="">Tous les étudiants</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student['Id_Etudiant'] ?>">
                                <?= $student['Nom_etudiant'] ?> <?= $student['Prenom_etudiant'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <select id="course-filter" class="filter-select">
                        <option value="">Tous les cours</option>
                        <?php foreach ($matieres as $matiere): ?>
                            <option value="<?= $matiere['Id_Matière'] ?>"><?= $matiere['Nom_Matière'] ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select id="semester-filter" class="filter-select">
                        <option value="">Tous les semestres</option>
                        <option value="S1">Semestre 1</option>
                        <option value="S2">Semestre 2</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Étudiant</th>
                            <th>Cours</th>
                            <th>Note</th>
                            <th>Appréciation</th>
                            <th>Semestre</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="notes-table-body">
                        <!-- Les données seront chargées dynamiquement -->
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <button class="btn" id="prev-page" disabled>Précédent</button>
                <span class="page-info" id="page-info">Page 1 sur 1</span>
                <button class="btn btn-primary" id="next-page">Suivant</button>
            </div>
        </div>
    </div>

    <!-- Add Note Modal -->
    <div class="modal" id="add-note-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Ajouter une nouvelle note</h3>
                <button class="close-btn" id="close-add-modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="add-note-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="add-student">Étudiant</label>
                            <select id="add-student" class="form-control" required>
                                <option value="">Sélectionner un étudiant</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?= $student['Id_Etudiant'] ?>">
                                        <?= $student['Nom_etudiant'] ?> <?= $student['Prenom_etudiant'] ?> (<?= $student['Classe'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="add-course">Cours</label>
                            <select id="add-course" class="form-control" required>
                                <option value="">Sélectionner un cours</option>
                                <?php foreach ($matieres as $matiere): ?>
                                    <option value="<?= $matiere['Id_Matière'] ?>">
                                        <?= $matiere['Nom_Matière'] ?> (<?= $matiere['Crédit'] ?> crédits)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="add-note">Note (/20)</label>
                            <input type="number" id="add-note" min="0" max="20" step="0.5" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="add-semester">Semestre</label>
                            <select id="add-semester" class="form-control" required>
                                <option value="">Sélectionner un semestre</option>
                                <option value="S1">Semestre 1</option>
                                <option value="S2">Semestre 2</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="add-appreciation">Appréciation</label>
                        <textarea id="add-appreciation" class="form-control" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn" id="cancel-add">Annuler</button>
                <button class="btn btn-primary" id="save-note">Enregistrer</button>
            </div>
        </div>
    </div>

    <!-- Edit Note Modal -->
    <div class="modal" id="edit-note-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Modifier la note</h3>
                <button class="close-btn" id="close-edit-modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="edit-note-form">
                    <input type="hidden" id="edit-note-id">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit-student">Étudiant</label>
                            <select id="edit-student" class="form-control" required disabled>
                                <option value="">Sélectionner un étudiant</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="edit-course">Cours</label>
                            <select id="edit-course" class="form-control" required disabled>
                                <option value="">Sélectionner un cours</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="edit-note">Note (/20)</label>
                            <input type="number" id="edit-note" min="0" max="20" step="0.5" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-semester">Semestre</label>
                            <select id="edit-semester" class="form-control" required>
                                <option value="">Sélectionner un semestre</option>
                                <option value="S1">Semestre 1</option>
                                <option value="S2">Semestre 2</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="edit-appreciation">Appréciation</label>
                        <textarea id="edit-appreciation" class="form-control" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn" id="cancel-edit">Annuler</button>
                <button class="btn btn-primary" id="update-note">Mettre à jour</button>
            </div>
        </div>
    </div>

    <!-- Releve Modal -->
    <div class="modal" id="releve-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Relevé de Notes</h3>
                <button class="close-btn" id="close-releve-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="releve-header">
                    <h2 class="releve-title">UNIVERSITÉ XYZ</h2>
                    <p class="releve-subtitle">Relevé de notes officiel</p>
                </div>

                <div class="releve-student-info">
                    <div class="releve-student-details">
                        <p><strong>Nom:</strong> <span id="releve-student-name"></span></p>
                        <p><strong>ID Étudiant:</strong> <span id="releve-student-id"></span></p>
                        <p><strong>Programme:</strong> <span id="releve-student-program"></span></p>
                        <p><strong>Année académique:</strong> 2024-2025</p>
                    </div>
                    <div class="releve-student-details">
                        <div class="releve-student-photo">
                            <img src="https://via.placeholder.com/100" alt="Photo étudiant" id="releve-student-photo">
                        </div>
                    </div>
                </div>

                <table class="releve-table">
                    <thead>
                        <tr>
                            <th>Code Cours</th>
                            <th>Nom du Cours</th>
                            <th>Note</th>
                            <th>Crédits</th>
                            <th>Semestre</th>
                            <th>Appréciation</th>
                        </tr>
                    </thead>
                    <tbody id="releve-notes-body">
                        <!-- Les notes seront chargées dynamiquement -->
                    </tbody>
                </table>

                <div class="releve-summary">
                    <div class="releve-summary-item">
                        <span class="releve-summary-label">Moyenne Générale:</span>
                        <span class="releve-summary-value" id="releve-average"></span>
                    </div>
                    <div class="releve-summary-item">
                        <span class="releve-summary-label">Crédits Obtenus:</span>
                        <span class="releve-summary-value" id="releve-credits"></span>
                    </div>
                    <div class="releve-summary-item">
                        <span class="releve-summary-label">Mention:</span>
                        <span class="releve-summary-value" id="releve-mention"></span>
                    </div>
                </div>

                <div class="releve-footer">
                    <p>Ce relevé est un document officiel de l'Université XYZ</p>
                    <div class="releve-signature">Le Directeur des Études</div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn" id="cancel-releve">Fermer</button>
                <button class="btn btn-primary" id="print-releve">
                    <i class="fas fa-print"></i> Imprimer
                </button>
                <button class="btn btn-success" id="download-releve">
                    <i class="fas fa-download"></i> Télécharger PDF
                </button>
            </div>
        </div>
    </div>

    <!-- Select Student Modal -->
    <div class="modal" id="select-student-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Sélectionner un étudiant</h3>
                <button class="close-btn" id="close-select-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="search-box" style="margin-bottom: 20px;">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-student-input" placeholder="Rechercher un étudiant...">
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Programme</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="students-table-body">
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= $student['Id_Etudiant'] ?></td>
                                    <td><?= $student['Nom_etudiant'] ?> <?= $student['Prenom_etudiant'] ?></td>
                                    <td><?= $student['Filière'] ?> - <?= $student['Classe'] ?></td>
                                    <td>
                                        <button class="btn btn-primary" onclick="generateReleve('<?= $student['Id_Etudiant'] ?>')">
                                            <i class="fas fa-file-alt"></i> Générer Relevé
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn" id="cancel-select">Annuler</button>
            </div>
        </div>
    </div>

    <!-- Alert Notification -->
    <div class="alert" id="alert">
        <i class="fas fa-check-circle"></i>
        <span id="alert-message">Opération réussie!</span>
    </div>

    <script>
        // Variables pour la pagination
        let currentPage = 1;
        const rowsPerPage = 5;
        let totalNotes = 0;

        // Initialisation de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Charger les données des notes
            loadNotes();

            // Gestion de la pagination
            document.getElementById('prev-page').addEventListener('click', prevPage);
            document.getElementById('next-page').addEventListener('click', nextPage);

            // Gestion de la recherche
            document.getElementById('search-notes-input').addEventListener('input', function() {
                currentPage = 1;
                loadNotes();
            });

            // Gestion des filtres
            document.getElementById('student-filter').addEventListener('change', function() {
                currentPage = 1;
                loadNotes();
            });
            document.getElementById('course-filter').addEventListener('change', function() {
                currentPage = 1;
                loadNotes();
            });
            document.getElementById('semester-filter').addEventListener('change', function() {
                currentPage = 1;
                loadNotes();
            });

            // Gestion du formulaire d'ajout
            document.getElementById('add-note-btn').addEventListener('click', openAddModal);
            document.getElementById('close-add-modal').addEventListener('click', closeAddModal);
            document.getElementById('cancel-add').addEventListener('click', closeAddModal);
            document.getElementById('save-note').addEventListener('click', saveNote);

            // Gestion du formulaire d'édition
            document.getElementById('close-edit-modal').addEventListener('click', closeEditModal);
            document.getElementById('cancel-edit').addEventListener('click', closeEditModal);
            document.getElementById('update-note').addEventListener('click', updateNote);

            // Gestion de l'export
            document.getElementById('export-notes-btn').addEventListener('click', exportNotes);

            // Gestion des relevés de notes
            document.getElementById('generate-releve-btn').addEventListener('click', openSelectStudentModal);
            document.getElementById('close-releve-modal').addEventListener('click', closeReleveModal);
            document.getElementById('cancel-releve').addEventListener('click', closeReleveModal);
            document.getElementById('print-releve').addEventListener('click', printReleve);
            document.getElementById('download-releve').addEventListener('click', downloadReleve);

            // Gestion de la sélection d'étudiant
            document.getElementById('close-select-modal').addEventListener('click', closeSelectStudentModal);
            document.getElementById('cancel-select').addEventListener('click', closeSelectStudentModal);
            document.getElementById('search-student-input').addEventListener('input', filterStudents);

            // Gestion du menu mobile
            document.getElementById('mobile-menu-btn').addEventListener('click', toggleMobileMenu);
        });

        // Fonction pour charger les notes depuis le serveur
        function loadNotes() {
            const search = document.getElementById('search-notes-input').value;
            const studentFilter = document.getElementById('student-filter').value;
            const courseFilter = document.getElementById('course-filter').value;
            const semesterFilter = document.getElementById('semester-filter').value;

            fetchNotes(search, studentFilter, courseFilter, semesterFilter)
                .then(notes => {
                    renderNotesTable(notes);
                    totalNotes = notes.length;
                    updatePagination();
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showAlert('Erreur lors du chargement des notes', 'danger');
                });
        }

        // Fonction pour récupérer les notes via AJAX
        function fetchNotes(search = '', studentFilter = '', courseFilter = '', semesterFilter = '') {
            return new Promise((resolve, reject) => {
                const formData = new FormData();
                formData.append('action', 'get_notes');
                if (search) formData.append('search', search);
                if (studentFilter) formData.append('student_filter', studentFilter);
                if (courseFilter) formData.append('course_filter', courseFilter);
                if (semesterFilter) formData.append('semester_filter', semesterFilter);

                fetch('', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => resolve(data))
                    .catch(error => reject(error));
            });
        }

        // Fonction pour afficher le tableau des notes
        function renderNotesTable(notes = []) {
            const tbody = document.getElementById('notes-table-body');
            tbody.innerHTML = '';

            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            const paginatedNotes = notes.slice(start, end);

            if (paginatedNotes.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" style="text-align: center;">Aucune note trouvée</td></tr>`;
                return;
            }

            paginatedNotes.forEach(note => {
                const row = document.createElement('tr');

                // Déterminer la classe CSS en fonction de la note
                let noteClass = '';
                if (note.note >= 16) noteClass = 'note-excellent';
                else if (note.note >= 14) noteClass = 'note-good';
                else if (note.note >= 10) noteClass = 'note-average';
                else noteClass = 'note-poor';

                // Formater la date
                const date = new Date(note.date_creation);
                const formattedDate = date.toLocaleDateString('fr-FR');

                row.innerHTML = `
                    <td>${note.id}</td>
                    <td>${note.Nom_etudiant} ${note.Prenom_etudiant}</td>
                    <td>${note.Nom_Matière}</td>
                    <td class="${noteClass}">${note.note}/20</td>
                    <td>${note.appreciation || ''}</td>
                    <td>${note.semestre}</td>
                    <td>${formattedDate}</td>
                    <td>
                        <button class="action-btn view-btn" onclick="viewNote(${note.id})">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="action-btn edit-btn" onclick="editNote(${note.id})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="action-btn delete-btn" onclick="deleteNote(${note.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        // Fonction pour mettre à jour la pagination
        function updatePagination() {
            const totalPages = Math.ceil(totalNotes / rowsPerPage);
            document.getElementById('page-info').textContent = `Page ${currentPage} sur ${totalPages}`;

            document.getElementById('prev-page').disabled = currentPage === 1;
            document.getElementById('next-page').disabled = currentPage === totalPages || totalPages === 0;
        }

        // Fonctions de pagination
        function prevPage() {
            if (currentPage > 1) {
                currentPage--;
                loadNotes();
            }
        }

        function nextPage() {
            const totalPages = Math.ceil(totalNotes / rowsPerPage);
            if (currentPage < totalPages) {
                currentPage++;
                loadNotes();
            }
        }

        // Fonctions pour la modal d'ajout
        function openAddModal() {
            document.getElementById('add-note-modal').classList.add('show');
        }

        function closeAddModal() {
            document.getElementById('add-note-modal').classList.remove('show');
            document.getElementById('add-note-form').reset();
        }

        function saveNote() {
            const student = document.getElementById('add-student').value;
            const course = document.getElementById('add-course').value;
            const note = document.getElementById('add-note').value;
            const semester = document.getElementById('add-semester').value;
            const appreciation = document.getElementById('add-appreciation').value;

            if (!student || !course || !note || !semester) {
                showAlert('Veuillez remplir tous les champs obligatoires', 'danger');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'add_note');
            formData.append('id_etudiant', student);
            formData.append('id_matiere', course);
            formData.append('note', note);
            formData.append('semestre', semester);
            formData.append('appreciation', appreciation);

            fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        closeAddModal();
                        currentPage = 1;
                        loadNotes();
                    } else {
                        showAlert('Erreur lors de l\'ajout de la note', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showAlert('Erreur lors de l\'ajout de la note', 'danger');
                });
        }

        // Fonctions pour la modal d'édition
        function editNote(id) {
            // Dans une application réelle, on récupérerait la note depuis le serveur
            // Pour cette démo, on utilise les données existantes

            const search = document.getElementById('search-notes-input').value;
            const studentFilter = document.getElementById('student-filter').value;
            const courseFilter = document.getElementById('course-filter').value;
            const semesterFilter = document.getElementById('semester-filter').value;

            fetchNotes(search, studentFilter, courseFilter, semesterFilter)
                .then(notes => {
                    const note = notes.find(n => n.id == id);
                    if (!note) return;

                    document.getElementById('edit-note-id').value = note.id;

                    const studentSelect = document.getElementById('edit-student');
                    studentSelect.innerHTML = `<option value="${note.Id_Etudiant}">${note.Nom_etudiant} ${note.Prenom_etudiant}</option>`;

                    const courseSelect = document.getElementById('edit-course');
                    courseSelect.innerHTML = `<option value="${note.Id_Matière}">${note.Nom_Matière}</option>`;

                    document.getElementById('edit-note').value = note.note;
                    document.getElementById('edit-semester').value = note.semestre;
                    document.getElementById('edit-appreciation').value = note.appreciation || '';

                    document.getElementById('edit-note-modal').classList.add('show');
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showAlert('Erreur lors du chargement de la note', 'danger');
                });
        }

        function closeEditModal() {
            document.getElementById('edit-note-modal').classList.remove('show');
        }

        function updateNote() {
            const id = document.getElementById('edit-note-id').value;
            const note = document.getElementById('edit-note').value;
            const semester = document.getElementById('edit-semester').value;
            const appreciation = document.getElementById('edit-appreciation').value;

            if (!note || !semester) {
                showAlert('Veuillez remplir tous les champs obligatoires', 'danger');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'update_note');
            formData.append('id', id);
            formData.append('note', note);
            formData.append('semestre', semester);
            formData.append('appreciation', appreciation);

            fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showAlert(data.message, 'success');
                        closeEditModal();
                        loadNotes();
                    } else {
                        showAlert('Erreur lors de la mise à jour de la note', 'danger');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showAlert('Erreur lors de la mise à jour de la note', 'danger');
                });
        }

        // Fonctions pour les actions sur les notes
        function viewNote(id) {
            // Dans une application réelle, on récupérerait la note depuis le serveur
            // Pour cette démo, on utilise les données existantes

            const search = document.getElementById('search-notes-input').value;
            const studentFilter = document.getElementById('student-filter').value;
            const courseFilter = document.getElementById('course-filter').value;
            const semesterFilter = document.getElementById('semester-filter').value;

            fetchNotes(search, studentFilter, courseFilter, semesterFilter)
                .then(notes => {
                    const note = notes.find(n => n.id == id);
                    if (note) {
                        alert(`Détails de la note:\n\nID: ${note.id}\nÉtudiant: ${note.Nom_etudiant} ${note.Prenom_etudiant}\nCours: ${note.Nom_Matière}\nNote: ${note.note}/20\nAppréciation: ${note.appreciation || 'Aucune'}\nSemestre: ${note.semestre}`);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showAlert('Erreur lors du chargement de la note', 'danger');
                });
        }

        function deleteNote(id) {
            if (confirm(`Êtes-vous sûr de vouloir supprimer la note ID: ${id}?`)) {
                const formData = new FormData();
                formData.append('action', 'delete_note');
                formData.append('id', id);

                fetch('', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showAlert(data.message, 'success');
                            loadNotes();
                        } else {
                            showAlert('Erreur lors de la suppression de la note', 'danger');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        showAlert('Erreur lors de la suppression de la note', 'danger');
                    });
            }
        }

        // Fonction pour exporter les notes
        function exportNotes() {
            // Afficher un menu de sélection de format
            Swal.fire({
                title: 'Choisissez le format d\'export',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Excel',
                cancelButtonText: 'CSV',
                showDenyButton: true,
                denyButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    doExport('excel');
                } else if (result.isDismissed && result.dismiss === Swal.DismissReason.cancel) {
                    doExport('csv');
                }
            });
        }

        function doExport(format) {
            showAlert('Exportation en cours...', 'info');

            const search = document.getElementById('search-notes-input').value;
            const studentFilter = document.getElementById('student-filter').value;
            const courseFilter = document.getElementById('course-filter').value;
            const semesterFilter = document.getElementById('semester-filter').value;

            // Créer un formulaire dynamique
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';
            form.style.display = 'none';

            // Ajouter les paramètres
            const addField = (name, value) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.appendChild(input);
            };

            addField('action', 'export_notes');
            addField('format', format);
            if (search) addField('search', search);
            if (studentFilter) addField('student_filter', studentFilter);
            if (courseFilter) addField('course_filter', courseFilter);
            if (semesterFilter) addField('semester_filter', semesterFilter);

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        }
        // Fonctions pour les relevés de notes
        function openSelectStudentModal() {
            document.getElementById('select-student-modal').classList.add('show');
        }

        function closeSelectStudentModal() {
            document.getElementById('select-student-modal').classList.remove('show');
        }

        function filterStudents() {
            const searchTerm = document.getElementById('search-student-input').value.toLowerCase();
            const rows = document.querySelectorAll('#students-table-body tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function generateReleve(studentId) {
            const formData = new FormData();
            formData.append('action', 'get_student_notes');
            formData.append('student_id', studentId);

            fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.notes.length === 0) {
                        showAlert('Aucune note trouvée pour cet étudiant', 'warning');
                        return;
                    }

                    // Remplir les informations de l'étudiant
                    document.getElementById('releve-student-name').textContent =
                        `${data.student.Nom_etudiant} ${data.student.Prenom_etudiant}`;
                    document.getElementById('releve-student-id').textContent = data.student.Id_Etudiant;
                    document.getElementById('releve-student-program').textContent =
                        `${data.student.Filière} - ${data.student.Classe}`;

                    // Remplir le tableau des notes
                    const tbody = document.getElementById('releve-notes-body');
                    tbody.innerHTML = '';

                    data.notes.forEach(note => {
                        const row = document.createElement('tr');

                        // Déterminer la classe CSS en fonction de la note
                        let noteClass = '';
                        if (note.note >= 16) noteClass = 'note-excellent';
                        else if (note.note >= 14) noteClass = 'note-good';
                        else if (note.note >= 10) noteClass = 'note-average';
                        else noteClass = 'note-poor';

                        row.innerHTML = `
                        <td>${note.Id_Matière}</td>
                        <td>${note.Nom_Matière}</td>
                        <td class="${noteClass}">${note.note}/20</td>
                        <td>${note.Crédit}</td>
                        <td>${note.semestre}</td>
                        <td>${note.appreciation || ''}</td>
                    `;
                        tbody.appendChild(row);
                    });

                    // Remplir le résumé
                    document.getElementById('releve-average').textContent = data.average;
                    document.getElementById('releve-credits').textContent = data.credits;
                    document.getElementById('releve-mention').textContent = data.mention;

                    // Fermer la modal de sélection et ouvrir la modal de relevé
                    closeSelectStudentModal();
                    document.getElementById('releve-modal').classList.add('show');
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showAlert('Erreur lors de la génération du relevé', 'danger');
                });
        }

        function closeReleveModal() {
            document.getElementById('releve-modal').classList.remove('show');
        }

        // Fonction pour imprimer le relevé


        // Fonction pour télécharger le PDF
        function downloadReleve() {
            const studentId = document.getElementById('releve-student-id').textContent;

            showAlert('Génération du PDF en cours...', 'info');

            const formData = new FormData();
            formData.append('action', 'generate_pdf');
            formData.append('student_id', studentId);

            fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (response.ok) {
                        return response.blob();
                    }
                    throw new Error('Erreur lors de la génération du PDF');
                })
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `releve_notes_${studentId}.pdf`;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    showAlert('PDF généré avec succès!', 'success');
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showAlert('Erreur lors de la génération du PDF', 'danger');
                });
        }

        // Fonction pour afficher les alertes
        function showAlert(message, type) {
            const alert = document.getElementById('alert');
            alert.className = `alert alert-${type}`;
            document.getElementById('alert-message').textContent = message;
            alert.classList.add('show');

            setTimeout(() => {
                alert.classList.remove('show');
            }, 3000);
        }

        // Fonction pour le menu mobile
        function toggleMobileMenu() {
            // Dans une application réelle, cela basculerait le menu de navigation
            showAlert('Menu mobile cliqué', 'info');
        }
    </script>


</body>

</html>

<script src="note.js"></script>