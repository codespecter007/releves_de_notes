<?php
session_start();

$dsn = "mysql:host=localhost;dbname=relevesdenotes";
$username = "root"; // Database username
$password = ""; // Database password

try {
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Préparer la requête SQL
    $sql = "SELECT * FROM administrateur WHERE Username = :username AND Password = :password";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // Authentification réussie : on affiche la page de transition
        $_SESSION['user_id'] = $username;
         $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $user['Id_Admin'];
        $_SESSION['admin_username'] = $user['Username'];
        $_SESSION['admin_email'] = $user['Email'];
        

        ?>
        <!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Connexion réussie</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f9f9f9;
            font-family: Arial, sans-serif;
        }

        .loader {
            width: 150px;
            height: 150px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            align-self: center;
        }

        .loader_cube {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 30px;
        }

        .loader_cube--glowing {
            z-index: 2;
            background-color: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .loader_cube--color {
            z-index: 1;
            filter: blur(2px);
            background: linear-gradient(135deg, #1afbf0, #da00ff);
            animation: loadtwo 2.5s ease-in-out infinite;
        }

        @keyframes loadtwo {
            50% {
                transform: rotate(-80deg);
            }
        }

        .message {
            margin-top: 20px;
            font-size: 1.2em;
            color: #333;
            text-align: center;
        }
    </style>
    <script>
        // Redirection après 3 secondes
        setTimeout(() => {
            window.location.href = 'Dashboard.php';
        }, 1500);
    </script>
</head>
<body>
    <div class="loader">
        <div class="loader_cube loader_cube--color"></div>
        <div class="loader_cube loader_cube--glowing"></div>
    </div>
    <div class="message">Connexion réussie ! Redirection en cours...</div>
</body>
</html>

        <?php
        exit;
    } else {
        // Identifiants invalides
        echo "<script>alert('Nom d’utilisateur ou mot de passe incorrect.'); window.location.href='login_form.html';</script>";
    }
}
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Afficher les messages d'erreur
    <?php if (isset($_SESSION['login_error'])): ?>
        alert("<?= $_SESSION['login_error'] ?>");
        <?php unset($_SESSION['login_error']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['register_error'])): ?>
        alert("<?= $_SESSION['register_error'] ?>");
        <?php unset($_SESSION['register_error']); ?>
    <?php endif; ?>
});
</script>