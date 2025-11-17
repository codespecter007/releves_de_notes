<?php
// Début de la session et inclusions nécessaires
session_start();
include 'header.php'; // Si vous avez un header commun
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - Système de Relevés de Notes</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .about-section {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        
        h1 {
            color: #2c3e50;
            text-align: center;
            margin-bottom: 30px;
        }
        
        h2 {
            color: #3498db;
            margin-top: 30px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        
        .team {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
            margin-top: 30px;
        }
        
        .team-member {
            width: 30%;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 5px solid #3498db;
        }
        
        .features {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        
        .feature {
            width: 48%;
            background: #f1f9fe;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        @media (max-width: 768px) {
            .team-member, .feature {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; // Si vous avez une barre de navigation ?>

    <div class="container">
        <div class="about-section">
            <h1>À Propos de Notre Système de Relevés de Notes</h1>
            
            <p>Bienvenue sur notre plateforme de gestion des relevés de notes, conçue pour simplifier le suivi académique des étudiants et faciliter le travail des administrateurs.</p>
            
            <h2>Notre Mission</h2>
            <p>Notre objectif est de fournir une solution complète et intuitive pour la gestion des notes académiques, permettant aux établissements d'enseignement de suivre efficacement les performances des étudiants tout en offrant à ces derniers un accès transparent à leurs résultats.</p>
            
            <h2>Fonctionnalités Clés</h2>
            <div class="features">
                <div class="feature">
                    <h3>Gestion Centralisée</h3>
                    <p>Toutes les notes et observations sont stockées dans une base de données sécurisée et accessible en temps réel.</p>
                </div>
                
                <div class="feature">
                    <h3>Classements Automatiques</h3>
                    <p>Le système génère automatiquement des classements basés sur les performances des étudiants.</p>
                </div>
                
                <div class="feature">
                    <h3>Modules et Matières</h3>
                    <p>Organisation des cours par modules et matières avec crédits associés.</p>
                </div>
                
                <div class="feature">
                    <h3>Tableau de Bord Complet</h3>
                    <p>Visualisation claire des données avec graphiques et statistiques.</p>
                </div>
            </div>
            
            <h2>Notre Équipe</h2>
            <div class="team">
                <div class="team-member">
                    <img src="images/team1.jpg" alt="Odyssée Berthold">
                    <h3>Odyssée Berthold</h3>
                    <p>Développeur Principal & Administrateur</p>
                    <p>odysseeberthold@gmail.com</p>
                </div>
                
                <!-- Ajoutez d'autres membres de l'équipe si nécessaire -->
            </div>
            
            <h2>Contact</h2>
            <p>Pour toute question ou suggestion, n'hésitez pas à nous contacter à l'adresse : <a href="mailto:support@relevesdenotes.com">support@relevesdenotes.com</a></p>
        </div>
    </div>

    <?php include 'footer.php'; // Si vous avez un pied de page commun ?>
</body>
</html>