<?php
session_start();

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

// Récupérer les données du formulaire
$username = $_POST['Nometudiant'] ?? '';
$password = $_POST['password'] ?? '';

// Vérifier les identifiants
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Nom_etudiant = ?");
$stmt->execute([$username]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if ($student && password_verify($password, $student['password'])) {
    // Authentification réussie
    $_SESSION['student_logged_in'] = true;
    $_SESSION['student_id'] = $student['Id_Etudiant'];
    $_SESSION['student_name'] = $student['Prenom_etudiant'] . ' ' . $student['Nom_etudiant'];
    
    header("Location: student_dashboard.php");
    exit;
} else {
    // Authentification échouée
    $_SESSION['login_error'] = "Nom d'utilisateur ou mot de passe incorrect";
    header("Location: Login.php");
    exit;
}
?>