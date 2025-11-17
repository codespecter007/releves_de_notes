<?php
require_once 'data_functions.php';

if (!isset($_GET['id'])) {
    echo json_encode(null);
    exit;
}

$student = getStudentById($_GET['id']);
header('Content-Type: application/json');
echo json_encode($student);
?>