<?php
// Ce template sera utilisé pour générer le PDF
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Relevé de Notes - <?= $student['Nom_etudiant'] ?> <?= $student['Prenom_etudiant'] ?></title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; }
        .subtitle { font-size: 16px; color: #555; }
        .student-info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .summary { margin-top: 20px; padding: 10px; background-color: #f9f9f9; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #777; }
        .signature { margin-top: 50px; border-top: 1px solid #000; width: 200px; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">UNIVERSITÉ XYZ</div>
        <div class="subtitle">Relevé de notes officiel</div>
    </div>
    
    <div class="student-info">
        <p><strong>Nom:</strong> <?= $student['Nom_etudiant'] ?> <?= $student['Prenom_etudiant'] ?></p>
        <p><strong>ID Étudiant:</strong> <?= $student['Id_Etudiant'] ?></p>
        <p><strong>Programme:</strong> <?= $student['Filière'] ?> - <?= $student['Classe'] ?></p>
        <p><strong>Année académique:</strong> 2024-2025</p>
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
        <tbody>
            <?php foreach ($notes as $note): ?>
                <tr>
                    <td><?= $note['Id_Matière'] ?></td>
                    <td><?= $note['Nom_Matière'] ?></td>
                    <td><?= $note['note'] ?>/20</td>
                    <td><?= $note['Crédit'] ?></td>
                    <td><?= $note['semestre'] ?></td>
                    <td><?= $note['appreciation'] ?? '' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="summary">
        <div class="summary-item">
            <span>Moyenne Générale:</span>
            <span><?= round($average, 2) ?></span>
        </div>
        <div class="summary-item">
            <span>Crédits Obtenus:</span>
            <span><?= $credits ?></span>
        </div>
        <div class="summary-item">
            <span>Mention:</span>
            <span><?= $mention ?></span>
        </div>
    </div>
    
    <div class="footer">
        <p>Ce relevé est un document officiel de l'Université XYZ</p>
        <div class="signature">Le Directeur des Études</div>
    </div>
</body>
</html>