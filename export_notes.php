<?php
require_once 'notes_operations.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=notes_export.csv');

$output = fopen('php://output', 'w');

// En-tête du CSV
fputcsv($output, [
    'ID Note', 
    'ID Étudiant', 
    'Nom Étudiant', 
    'Prénom Étudiant',
    'ID Matière', 
    'Nom Matière', 
    'Note', 
    'Semestre', 
    'Appréciation', 
    'Date'
]);

// Récupérer toutes les notes
$notes = getAllNotes();

foreach ($notes as $note) {
    fputcsv($output, [
        $note['id'],
        $note['Id_Etudiant'],
        $note['Nom_etudiant'],
        $note['Prenom_etudiant'],
        $note['Id_Matière'],
        $note['Nom_Matière'],
        $note['note'],
        $note['semestre'],
        $note['appreciation'],
        $note['date_creation']
    ]);
}

fclose($output);
exit;
?>