<?php
include("Login.php");

// Connexion à la base de données
$dsn = "mysql:host=localhost;dbname=relevesdenotes";
$db_user = "root";
$db_pass = "";

try {
    $conn = new PDO($dsn, $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connexion échouée : " . $e->getMessage());
}

// Vérification de la session
if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Récupération des informations utilisateur
$stmt = $conn->prepare("SELECT Username, Email FROM administrateur WHERE Id_Admin = :user_id");
$stmt->execute([':user_id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Traitement du formulaire de modification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $current_password = $_POST['current_password'] ?? '';

    // Validation des données
    if (empty($username)) {
        $error = "Le nom d'utilisateur est requis.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Adresse email invalide.";
    } else {
        try {
            // Vérification du mot de passe actuel si on veut changer le mot de passe
            if (!empty($password)) {
                $stmt = $conn->prepare("SELECT Password FROM administrateur WHERE Id_Admin = :id");
                $stmt->execute([':id' => $user_id]);
                $db_user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!password_verify($current_password, $db_user['Password'])) {
                    $error = "Mot de passe actuel incorrect.";
                } else {
                    // Mise à jour avec nouveau mot de passe
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "UPDATE administrateur SET Username = :username, Email = :email, Password = :password WHERE Id_Admin = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([
                        ':username' => $username,
                        ':email' => $email,
                        ':password' => $hashed_password,
                        ':id' => $user_id
                    ]);
                    $success = "Informations et mot de passe mis à jour avec succès.";
                }
            } else {
                // Mise à jour sans changer le mot de passe
                $sql = "UPDATE administrateur SET Username = :username, Email = :email WHERE Id_Admin = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':id' => $user_id
                ]);
                $success = "Informations mises à jour avec succès.";
            }
            
            // Recharger les informations utilisateur après mise à jour
            $stmt = $conn->prepare("SELECT Username, Email, profile_picture FROM administrateur WHERE Id_Admin = :id");
            $stmt->execute([':id' => $user_id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            $error = "Erreur lors de la mise à jour : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paramètres du compte</title>
    <link rel="stylesheet" href="Dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .settings-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .settings-header {
            background-color: #7494ec;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .settings-header h2 {
            margin: 0;
            font-size: 1.8rem;
        }

        .settings-body {
            padding: 30px;
        }

        .profile-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }

        .profile-picture-container {
            position: relative;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            border: 5px solid #f0f0f0;
            margin-bottom: 20px;
        }

        .profile-picture {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-upload-btn {
            position: absolute;
            bottom: 0;
            right: 0;
            background-color: #7494ec;
            color: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .profile-upload-btn:hover {
            background-color: #5a7bd6;
        }

        .profile-upload-btn input {
            display: none;
        }

        .profile-name {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .profile-email {
            color: #666;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #7494ec;
            outline: none;
            box-shadow: 0 0 0 3px rgba(116, 148, 236, 0.2);
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }

        .btn-primary {
            background-color: #7494ec;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5a7bd6;
        }

        .btn-secondary {
            background-color: #f0f0f0;
            color: #555;
            margin-right: 10px;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .password-toggle {
            position: relative;
        }

        .password-toggle-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .settings-container {
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
                <div class="brand-circle"></div>
                <a href="Dashboard.php">
                    <img src="icons8_copybook_64px_1.png" alt="Logo" id="logo">
                    GestionNotes
                </a>
            </div>
            <div class="navbar-toggle" id="mobile-menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
            <ul class="navbar-menu">
                <li class="navbar-item">
                    <a href="dashboard.php" class="navbar-link"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li class="navbar-item">
                    <a href="étudiant.php" class="navbar-link"><i class="fas fa-users"></i> Étudiants</a>
                </li>
                <li class="navbar-item">
                    <a href="Note.php" class="navbar-link"><i class="fas fa-graduation-cap"></i> Notes</a>
                </li>
                <li class="navbar-item">
                    <a href="Statistique.php" class="navbar-link"><i class="fas fa-chart-pie"></i> Statistiques</a>
                </li>
                <li class="navbar-item">
                    <a href="Paramètre.php" class="navbar-link active"><i class="fas fa-cog"></i> Paramètres</a>
                </li>
                <li class="navbar-item">
                    <a href="login_form.php" onclick="logout()" class="navbar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-content">
        <div class="settings-container">
            <div class="settings-header">
                <h2><i class="fas fa-user-cog"></i> Paramètres du compte</h2>
            </div>
            
            <div class="settings-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?= $success ?>
                    </div>
                <?php elseif ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="profile-section">
                        <div class="profile-picture-container">
                            <?php if (!empty($user['profile_picture'])): ?>
                                <img src="uploads/profiles/<?= htmlspecialchars($user['profile_picture']) ?>" class="profile-picture" id="profile-image-preview">
                            <?php else: ?>
                                <img src="l-informatique-verte-la-technologie-verte-l-informatique-verte-la-rse-et-le-concept-d-ethique-informatique-futuriste-2hgh28t.jpg" class="profile-picture" id="profile-image-preview">
                            <?php endif; ?>
                            <label class="profile-upload-btn">
                                <i class="fas fa-camera"></i>
                                <input type="file" name="profile_picture" id="profile-upload" accept="image/*">
                            </label>
                        </div>
                        <div class="profile-name"><?= htmlspecialchars($user['Username']) ?></div>
                        <div class="profile-email"><?= htmlspecialchars($user['Email']) ?></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="username">Nom d'utilisateur</label>
                        <input type="text" id="username" name="username" class="form-control" value="<?= htmlspecialchars($user['Username']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Adresse email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($user['Email']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Changer le mot de passe</label>
                        <div class="password-toggle">
                            <input type="password" id="current_password" name="current_password" class="form-control" placeholder="Mot de passe actuel (requis pour changer)">
                            <i class="fas fa-eye password-toggle-icon" onclick="togglePassword('current_password')"></i>
                        </div>
                        <small class="text-muted">Laissez vide pour ne pas changer</small>
                    </div>
                    
                    <div class="form-group">
                        <div class="password-toggle">
                            <input type="password" id="password" name="password" class="form-control" placeholder="Nouveau mot de passe">
                            <i class="fas fa-eye password-toggle-icon" onclick="togglePassword('password')"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="password-toggle">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirmer le nouveau mot de passe">
                            <i class="fas fa-eye password-toggle-icon" onclick="togglePassword('confirm_password')"></i>
                        </div>
                    </div>
                    
                    <div class="form-group" style="text-align: right;">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Afficher la prévisualisation de l'image de profil
        document.getElementById('profile-upload').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('profile-image-preview').src = event.target.result;
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        // Basculer entre afficher/masquer le mot de passe
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = input.nextElementSibling;
            
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Validation du formulaire
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const currentPassword = document.getElementById('current_password').value;
            
            // Vérifier si le mot de passe est rempli mais pas la confirmation
            if (password && !confirmPassword) {
                alert("Veuillez confirmer votre nouveau mot de passe.");
                e.preventDefault();
                return false;
            }
            
            // Vérifier la correspondance des mots de passe
            if (password && password !== confirmPassword) {
                alert("Les mots de passe ne correspondent pas.");
                e.preventDefault();
                return false;
            }
            
            // Vérifier si le mot de passe actuel est fourni quand on veut changer le mot de passe
            if (password && !currentPassword) {
                alert("Veuillez entrer votre mot de passe actuel pour changer de mot de passe.");
                e.preventDefault();
                return false;
            }
            
            return true;
        });

        // Fonction de déconnexion
        function logout() {
            const confirmed = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
            if (confirmed) {
        
                // Rediriger vers la page de login ou d'accueil
                window.location.href = "login_form.php"; 
            }
        }
    </script>
</body>
</html>













