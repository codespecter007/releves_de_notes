<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduNote - Gestion Scolaire Intelligente</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        header {
            background-color: #2c3e50;
            color: white;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #3498db;
            display: flex;
            align-items: center;
        }
        
        .logo i {
            margin-right: 10px;
            color: #e74c3c;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav ul li {
            margin-left: 1.5rem;
            position: relative;
        }
        
        nav ul li a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
            padding: 0.5rem 0;
        }
        
        nav ul li a:hover {
            color: #3498db;
        }
        
        nav ul li a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: #3498db;
            bottom: 0;
            left: 0;
            transition: width 0.3s;
        }
        
        nav ul li a:hover::after {
            width: 100%;
        }
        
        .btn {
            padding: 0.6rem 1.8rem;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
        }
        
        .btn-outline {
            border: 2px solid #3498db;
            color: #3498db;
            margin-left: 1rem;
        }
        
        .btn-outline:hover {
            background-color: #3498db;
            color: white;
            transform: translateY(-2px);
        }
        
        .hero {
            display: flex;
            align-items: center;
            padding: 5rem 10%;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -50px;
            left: -50px;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
        }
        
        .hero-content {
            flex: 1;
            padding-right: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            max-width: 600px;
            opacity: 0.9;
        }
        
        .hero-buttons {
            display: flex;
            margin-top: 2rem;
        }
        
        .hero-image {
            flex: 1;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2;
        }
        
        .hero-image img {
            width: 100%;
            max-width: 500px;
            animation: float 3s ease-in-out infinite;
        }
        
        .floating-image {
            position: absolute;
            width: 150px;
            animation: float 4s ease-in-out infinite;
            animation-delay: 0.5s;
        }
        
        .floating-image.left {
            top: 50px;
            left: 50px;
        }
        
        .floating-image.right {
            bottom: 50px;
            right: 50px;
        }
        
        @keyframes float {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        
        .features {
            padding: 5rem 10%;
            text-align: center;
            position: relative;
        }
        
        .section-title {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #2c3e50;
            position: relative;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            width: 50%;
            height: 4px;
            background: #3498db;
            bottom: -10px;
            left: 25%;
            border-radius: 2px;
        }
        
        .section-subtitle {
            color: #7f8c8d;
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2.5rem 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 0;
            background: #3498db;
            transition: height 0.3s;
        }
        
        .feature-card:hover::before {
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            color: #3498db;
            margin-bottom: 1.5rem;
            transition: all 0.3s;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1);
            color: #e74c3c;
        }
        
        .feature-card h3 {
            margin-bottom: 1rem;
            color: #2c3e50;
            font-size: 1.4rem;
        }
        
        .feature-card p {
            color: #7f8c8d;
            font-size: 0.95rem;
        }
        
        .testimonials {
            padding: 5rem 10%;
            background: #f8f9fa;
            text-align: center;
        }
        
        footer {
            background-color: #2c3e50;
            color: white;
            padding: 3rem 10%;
            margin-top: 3rem;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: left;
        }
        
        .footer-column h3 {
            margin-bottom: 1.5rem;
            color: #3498db;
            font-size: 1.2rem;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 0.8rem;
        }
        
        .footer-column ul li a {
            color: #ecf0f1;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-column ul li a:hover {
            color: #3498db;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-links a {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background: #3498db;
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #bdc3c7;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 3rem 5%;
            }
            
            .hero-content {
                padding-right: 0;
                margin-bottom: 2rem;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .hero h1 {
                font-size: 2.2rem;
            }
            
            header {
                flex-direction: column;
                padding: 1rem;
            }
            
            nav ul {
                margin-top: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            nav ul li {
                margin: 0.5rem;
            }
            
            .floating-image {
                display: none;
            }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <i class="fas fa-graduation-cap"></i>EduNote
        </div>
        <nav>
            <ul>
                <li><a href="Acceuil.php">Accueil</a></li>
                <li><a href="#fonctionnalités">Fonctionnalités</a></li>
                <li><a href="#avantages">Avantages</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="loginetu.php" class="btn btn-primary">Espace Étudiant</a></li>
                <li><a href="login_form.php" class="btn btn-primary">Espace Admin</a></li>
            </ul>
        </nav>
    </header>
    
    <section class="hero">
        <div class="hero-content">
            <h1>Révolutionnez la gestion scolaire avec EduNote</h1>
            <p>La plateforme tout-en-un pour une gestion simplifiée des notes, bulletins et résultats académiques. Optimisez le temps des enseignants et offrez une transparence totale aux étudiants.</p>
            <div class="hero-buttons">
                <a href="login_form.php" class="btn btn-primary">Commencer maintenant</a>
                <a href="#" class="btn btn-outline">Voir la démo</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="6fe27fc037dd1eb2755f925fde7727be-removebg-preview.png" alt="Interface EduNotes">
            <img src="https://cdn-icons-png.flaticon.com/512/3132/3132735.png" alt="Étudiant heureux" class="floating-image left">
            <img src="https://cdn-icons-png.flaticon.com/512/3132/3132693.png" alt="Enseignant" class="floating-image right">
        </div>
    </section>
    
    <section id="fonctionnalités" class="features">
        <h2 class="section-title">Fonctionnalités Innovantes</h2>
        <p class="section-subtitle">Découvrez comment EduNote transforme la gestion académique</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h3>Analyse Intelligente</h3>
                <p>Notre IA analyse les performances et suggère des pistes d'amélioration pour chaque étudiant.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Accès Mobile</h3>
                <p>Consultez les résultats et gérez les notes depuis n'importe où, sur tous vos appareils.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-pie"></i>
                </div>
                <h3>Tableaux de Bord</h3>
                <p>Visualisations claires des données avec graphiques et statistiques en temps réel.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Notifications</h3>
                <p>Alertes instantanées pour les nouvelles notes et les échéances importantes.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-file-export"></i>
                </div>
                <h3>Export Complet</h3>
                <p>Générez des bulletins et relevés de notes aux formats PDF, Excel ou CSV en un clic.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h3>Sécurité Maximale</h3>
                <p>Chiffrement des données et authentification à deux facteurs pour une protection optimale.</p>
            </div>
        </div>
    </section>
    
    <section id="avantages" class="features" style="background: #f8f9fa;">
        <h2 class="section-title">Pourquoi Choisir EduNote?</h2>
        <p class="section-subtitle">Les avantages qui font la différence</p>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Gain de Temps</h3>
                <p>Réduisez de 70% le temps passé à gérer les bulletins et relevés de notes.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Précision</h3>
                <p>Éliminez les erreurs de calcul et de saisie grâce à notre système automatisé.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Collaboration</h3>
                <p>Plusieurs enseignants peuvent travailler simultanément sur le même groupe classe.</p>
            </div>
        </div>
    </section>
    
    <footer id="contact">
        <div class="footer-content">
            <div class="footer-column">
                <h3>EduNote</h3>
                <p>La solution innovante pour une gestion scolaire moderne et efficace.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-column">
                <h3>Liens Utiles</h3>
                <ul>
                    <li><a href="Acceuil.php">Accueil</a></li>
                    <li><a href="#fonctionnalités">Fonctionnalités</a></li>
                    <li><a href="#avantages">Avantages</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Accès</h3>
                <ul>
                    <li><a href="loginetu.php">Espace Étudiant</a></li>
                    <li><a href="login_form.php">Espace Administrateur</a></li>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">FAQ</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> contact@edunote.com</li>
                    <li><i class="fas fa-phone"></i> +33 1 23 45 67 89</li>
                    <li><i class="fas fa-map-marker-alt"></i> 123 Rue de l'Éducation, Paris</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; 2025 EduNote. Tous droits réservés. Conçu avec <i class="fas fa-heart" style="color: #e74c3c;"></i> pour l'éducation.</p>
        </div>
    </footer>
</body>
</html>