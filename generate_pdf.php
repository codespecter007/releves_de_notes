<?php
require_once 'config.php';
require_once 'functions.php';



if (isset($_POST['student_id'])) {
    $student = getStudentById($pdo, $_POST['student_id']);
    $notes = getStudentNotesForReleve($pdo, $_POST['student_id']);
    
    if ($student && $notes) {
        // Calculer la moyenne et les crédits
        $totalNotes = 0;
        $totalCredits = 0;
        
        foreach ($notes as $note) {
            $totalNotes += $note['note'];
            $totalCredits += $note['Crédit'];
        }
        
        $average = $totalNotes / count($notes);
        
        // Déterminer la mention
        $mention = '';
        if ($average >= 16) $mention = 'Excellent';
        else if ($average >= 14) $mention = 'Très Bien';
        else if ($average >= 12) $mention = 'Bien';
        else if ($average >= 10) $mention = 'Assez Bien';
        else $mention = 'Non Admis';
        
        // Inclure la bibliothèque TCPDF
        require_once('tcpdf/tcpdf.php');
        
        // Créer un nouveau document PDF
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        // Configuration du document
        $pdf->SetCreator('Gestion des Notes');
        $pdf->SetAuthor('Université XYZ');
        $pdf->SetTitle('Relevé de Notes - ' . $student['Nom_etudiant'] . ' ' . $student['Prenom_etudiant']);
        $pdf->SetSubject('Relevé de Notes');
        
        // Ajouter une page
        $pdf->AddPage();
        
        // Contenu du PDF
        $html = '
            <style>
                h1 { color: #2c3e50; text-align: center; }
                h2 { color: #2c3e50; }
                .header { text-align: center; margin-bottom: 20px; }
                .student-info { margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                th { background-color: #f2f2f2; font-weight: bold; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .summary { background-color: #f8f9fa; padding: 15px; border-radius: 4px; }
                .summary-item { display: flex; justify-content: space-between; margin-bottom: 10px; }
                .summary-label { font-weight: bold; }
                .footer { text-align: center; margin-top: 30px; font-size: 12px; color: #555; }
                .signature { margin-top: 50px; padding-top: 10px; border-top: 1px solid #333; display: inline-block; }
                .excellent { color: #28a745; font-weight: bold; }
                .good { color: #17a2b8; }
                .average { color: #ffc107; }
                .poor { color: #dc3545; }
            </style>
            
            <div class="header">
                <h1>UNIVERSITÉ XYZ</h1>
                <h2>Relevé de notes officiel</h2>
            </div>
            
            <div class="student-info">
                <p><strong>Nom:</strong> ' . $student['Nom_etudiant'] . ' ' . $student['Prenom_etudiant'] . '</p>
                <p><strong>ID Étudiant:</strong> ' . $student['Id_Etudiant'] . '</p>
                <p><strong>Programme:</strong> ' . $student['Filière'] . ' - ' . $student['Classe'] . '</p>
                <p><strong>Année académique:</strong> ' . date('Y') . '-' . (date('Y')+1) . '</p>
            </div>
            
            <table>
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
                <tbody>';
        
        foreach ($notes as $note) {
            $noteClass = '';
            if ($note['note'] >= 16) $noteClass = 'excellent';
            else if ($note['note'] >= 14) $noteClass = 'good';
            else if ($note['note'] >= 10) $noteClass = 'average';
            else $noteClass = 'poor';
            
            $html .= '
                <tr>
                    <td>' . $note['Id_Matière'] . '</td>
                    <td>' . $note['Nom_Matière'] . '</td>
                    <td class="' . $noteClass . '">' . number_format($note['note'], 2) . '/20</td>
                    <td>' . $note['Crédit'] . '</td>
                    <td>' . $note['semestre'] . '</td>
                    <td>' . ($note['appreciation'] ?: 'Aucune') . '</td>
                </tr>';
        }
        
        $html .= '
                </tbody>
            </table>
            
            <div class="summary">
                <div class="summary-item">
                    <span class="summary-label">Moyenne Générale:</span>
                    <span>' . number_format($average, 2) . '</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Crédits Obtenus:</span>
                    <span>' . $totalCredits . '</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Mention:</span>
                    <span>' . $mention . '</span>
                </div>
            </div>
            
            <div class="footer">
                <p>Ce relevé est un document officiel de l\'Université XYZ</p>
                <div class="signature">Le Directeur des Études</div>
            </div>';
        
        // Écrire le contenu HTML dans le PDF
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Envoyer le PDF au navigateur
        $pdf->Output('releve_notes_' . $student['Nom_etudiant'] . '_' . $student['Prenom_etudiant'] . '.pdf', 'D');
    } else {
        die('Erreur: Données de l\'étudiant non trouvées');
    }
} else {
    die('Erreur: ID étudiant non fourni');
}
?>