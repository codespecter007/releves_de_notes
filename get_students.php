<?php
require_once 'data_functions.php';

$search = $_GET['search'] ?? '';
$students = getAllStudents($search);
header('Content-Type: application/json');
echo json_encode($students);
?>