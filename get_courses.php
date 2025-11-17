<?php
require_once 'data_functions.php';

$courses = getAllCourses();
header('Content-Type: application/json');
echo json_encode($courses);
?>