<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduNote-Gestion des notes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
        }
        
        header {
            background-color: #2c3e50;
            color: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #3498db;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 2rem;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        nav ul li a:hover {
            color: #3498db;
        }
        
        .btn {
            padding: 0.5rem 1.5rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-outline {
            border: 2px solid #3498db;
            color: #3498db;
            margin-left: 1rem;
        }
        
        .btn-outline:hover {
            background-color: #3498db;
            color: white;
        }
        
        .hero {
            display: flex;
            align-items: center;
            padding: 5rem 10%;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
        }
        
        .hero-content {
            flex: 1;
            padding-right: 2rem;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        .hero-buttons {
            display: flex;
        }
        
        .hero-image {
            flex: 1;
            position: relative;
        }
        
        .hero-image img {
            width: 100%;
            max-width: 500px;
            animation: float 2s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        .features {
            padding: 5rem 10%;
            text-align: center;
        }
        
        .features h2 {
            font-size: 2rem;
            margin-bottom: 3rem;
            color: #2c3e50;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: #3498db;
            margin-bottom: 1.5rem;
        }
        
        .feature-card h3 {
            margin-bottom: 1rem;
            color: #2c3e50;
        }
        
        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 3rem;
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">EduNote</div>
        <nav>
            <ul>
                <li><a href="Acceuil.php">Accueil</a></li>
                <li><a href="#fonctionnalités">Fonctionnalités</a></li>
           
                <li><a href="#">À propos</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="loginetu.php" class="btn btn-primary">Etudiant</a></li>
                <li><a href="login_form.php" class="btn btn-primary">Administrateur</a></li>
            </ul>
        </nav>
    </header>
    
    <section class="hero">
        <div class="hero-content">
            <h1>Generation et gestion des relevés de classe</h1>
            <p>EduNote est une application web de gestion des relevés de classe. Elle permet aux étudiants de consulter leurs résultats et aux administrateurs de les gérer efficacement.</p>
            <div class="hero-buttons">
                <a href="login_form.php" class="btn btn-primary">Commencer maintenant</a>
                <a href="#" class="btn btn-outline">Voir la démo</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="6fe27fc037dd1eb2755f925fde7727be-removebg-preview.png" alt="Interface EduNotes">
        </div>
    </section>
    
    <section id="fonctionnalités" class="features">
        <h2>Nos fonctionnalités clés</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Sécurité renforcée</h3>
                <p>Technologie avancée de détection des mots de passe peu sécurisés</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Analyses détaillées</h3>
                <p>Rapports complets sur les performances  des étudiants par semestre</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h3>Expérience étudiante</h3>
                <p>Interface intuitive et accessible pour tous les étudiants.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <h3>Intégration facile</h3>
                <p>Une application facile d'utilisation pour les étudiants et administrateurs</p>
            </div>
        </div>
    </section>
    
    <footer>
        <p>&copy; 2025 EduNote. Tous droits réservés.</p>
    </footer>
</body>
</html>