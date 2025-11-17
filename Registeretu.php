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
$nom = $_POST['Nometudiant'] ?? '';
$email = $_POST['emailetudiant'] ?? '';
$password = $_POST['password'] ?? '';

// Vérifier si l'utilisateur existe déjà
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE Nom_etudiant = ? OR email_etudiant = ?");
$stmt->execute([$nom, $email]);
$existingStudent = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existingStudent) {
    $_SESSION['register_error'] = "Un étudiant avec ce nom ou cet email existe déjà";
    header("Location: Login.php");
    exit;
}

// Hasher le mot de passe
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insérer le nouvel étudiant (avec des valeurs par défaut pour les autres champs)
$stmt = $pdo->prepare("
    INSERT INTO etudiant 
    (Nom_etudiant, Prenom_etudiant, email_etudiant, Filière, Classe, password, Date_de_naissance, Id_Admin_Administrateur) 
    VALUES (?, ?, ?, 'Informatique', 'L1', ?, NULL, 4)
");
$stmt->execute([$nom, $nom, $email, $hashedPassword]);

// Récupérer l'ID du nouvel étudiant
$studentId = $pdo->lastInsertId();

// Connecter automatiquement l'étudiant
$_SESSION['student_logged_in'] = true;
$_SESSION['student_id'] = $studentId;
$_SESSION['student_name'] = $nom;

header("Location: student_dashboard.php");
exit;
?>