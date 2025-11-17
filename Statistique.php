<?php
// Statistiques.php

// Connexion à la base de données
$host = 'localhost:3306';
$dbname = 'relevesdenotes';
$username = 'root'; // À remplacer par vos identifiants
$password = ''; // À remplacer par votre mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Récupération des données en fonction des filtres
$semester = isset($_GET['semester']) ? $_GET['semester'] : '';
$year = isset($_GET['year']) ? $_GET['year'] : '';

// Requête pour les notes
$sqlNotes = "SELECT * FROM notes";
$conditions = [];
$params = [];

if (!empty($semester)) {
    $conditions[] = "semestre = ?";
    $params[] = $semester;
}

if (!empty($year)) {
    $conditions[] = "YEAR(date_creation) = ?";
    $params[] = $year;
}

if (!empty($conditions)) {
    $sqlNotes .= " WHERE " . implode(" AND ", $conditions);
}

$stmtNotes = $pdo->prepare($sqlNotes);
$stmtNotes->execute($params);
$notesData = $stmtNotes->fetchAll(PDO::FETCH_ASSOC);

// Requête pour les matières
$stmtCourses = $pdo->query("SELECT Id_Matière as id, Nom_Matière as name FROM matière");
$coursesData = $stmtCourses->fetchAll(PDO::FETCH_ASSOC);

// Calcul des statistiques
$totalNotes = count($notesData);
$average = 0;
$successRate = 0;
$bestGrade = 0;

if ($totalNotes > 0) {
    $sum = 0;
    $successCount = 0;
    $bestGrade = $notesData[0]['note'];
    
    foreach ($notesData as $note) {
        $sum += $note['note'];
        if ($note['note'] >= 10) $successCount++;
        if ($note['note'] > $bestGrade) $bestGrade = $note['note'];
    }
    
    $average = round($sum / $totalNotes, 2);
    $successRate = round(($successCount / $totalNotes) * 100);
}

// Préparation des données pour les graphiques
$coursesDistribution = [];
$gradeRanges = [
    '0-5' => 0,
    '6-10' => 0,
    '11-15' => 0,
    '16-20' => 0
];
$semesterData = [
    'S1' => ['success' => 0, 'fail' => 0],
    'S2' => ['success' => 0, 'fail' => 0]
];

foreach ($coursesData as $course) {
    $coursesDistribution[$course['name']] = 0;
}

foreach ($notesData as $note) {
    // Répartition par cours
    $courseName = '';
    foreach ($coursesData as $course) {
        if ($course['id'] == $note['Id_Matière']) {
            $courseName = $course['name'];
            break;
        }
    }
    if ($courseName && isset($coursesDistribution[$courseName])) {
        $coursesDistribution[$courseName]++;
    }
    
    // Distribution des notes
    $noteValue = $note['note'];
    if ($noteValue <= 5) $gradeRanges['0-5']++;
    elseif ($noteValue <= 10) $gradeRanges['6-10']++;
    elseif ($noteValue <= 15) $gradeRanges['11-15']++;
    else $gradeRanges['16-20']++;
    
    // Réussite par semestre
    $semester = $note['semestre'];
    if (isset($semesterData[$semester])) {
        if ($noteValue >= 10) $semesterData[$semester]['success']++;
        else $semesterData[$semester]['fail']++;
    }
}

// Évolution des moyennes (données historiques simulées)
$evolutionData = [
    '2021' => ['S1' => 12.5, 'S2' => 13.2],
    '2022' => ['S1' => 14.3, 'S2' => 15.0],
    '2023' => ['S1' => 15.2, 'S2' => 14.8]
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques - Gestion des Notes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #7494EC;
            --secondary-color: #4A6FC7;
            --success-color: #2ECC71;
            --danger-color: #E74C3C;
            --warning-color: #F39C12;
            --light-color: #F5F7FA;
            --dark-color: #34495E;
            --gray-color: #95A5A6;
            --white-color: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #F5F7FA;
            color: #333;
            transition: all 0.3s ease;
        }

        body.collapsed #sidebar {
            width: 80px;
        }

        body.collapsed .sidebar-header h3,
        body.collapsed .menu-item span,
        body.collapsed .menu-dropdown .dropdown-header {
            display: none;
        }

        body.collapsed .menu-item {
            justify-content: center;
        }

        body.collapsed .menu-dropdown .dropdown-btn {
            padding: 10px 15px;
        }

        body.collapsed .menu-dropdown-content {
            position: absolute;
            left: 80px;
            width: 200px;
            border-radius: 0 5px 5px 0;
        }

        #sidebar {
            width: 280px;
            height: 100vh;
            background: var(--primary-color);
            color: var(--white-color);
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h3 {
            margin: 0;
            font-weight: 600;
        }

        #toggle-btn {
            background: transparent;
            border: none;
            color: var(--white-color);
            font-size: 20px;
            cursor: pointer;
            padding: 5px;
        }

        .sidebar-menu {
            padding: 15px 0;
        }

        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            color: var(--white-color);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left: 3px solid var(--white-color);
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 3px solid var(--white-color);
        }

        .menu-item i {
            margin-right: 10px;
            font-size: 18px;
        }

        .menu-dropdown {
            overflow: hidden;
        }

        .dropdown-btn {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--white-color);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .dropdown-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .dropdown-btn i {
            transition: all 0.3s ease;
        }

        .dropdown-btn.active i {
            transform: rotate(180deg);
        }

        .menu-dropdown-content {
            max-height: 0;
            overflow: hidden;
            transition: all 0.3s ease;
            background: rgba(0, 0, 0, 0.1);
        }

        .menu-dropdown-content.show {
            max-height: 500px;
        }

        .dropdown-item {
            padding: 10px 20px 10px 40px;
            display: block;
            color: var(--white-color);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .main-content {
            margin-left: 280px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        body.collapsed .main-content {
            margin-left: 80px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }

        .page-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .user-profile {
            display: flex;
            align-items: center;
        }

        .user-info {
            margin-right: 15px;
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: var(--dark-color);
        }

        .user-role {
            font-size: 12px;
            color: var(--gray-color);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: var(--white-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .filter-group {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }

        .filter-select {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background: var(--white-color);
            font-size: 14px;
            min-width: 200px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-item {
            background: var(--white-color);
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-label {
            font-size: 14px;
            color: var(--gray-color);
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: var(--white-color);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .stat-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--dark-color);
        }

        .chart-container {
            padding: 20px;
            height: 300px;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 999;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 15px;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .mobile-menu-btn i {
            margin-right: 5px;
        }

        @media (max-width: 768px) {
            #sidebar {
                left: -280px;
            }

            #sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }

            body.collapsed .main-content {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: flex;
                align-items: center;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }
        }

        /* Animation pour les éléments de statistiques */
        .stat-item:nth-child(1) { animation-delay: 0.1s; }
        .stat-item:nth-child(2) { animation-delay: 0.2s; }
        .stat-item:nth-child(3) { animation-delay: 0.3s; }
        .stat-item:nth-child(4) { animation-delay: 0.4s; }

        /* Animation pour les cartes de graphiques */
        .stat-card:nth-child(1) { animation-delay: 0.2s; }
        .stat-card:nth-child(2) { animation-delay: 0.3s; }
        .stat-card:nth-child(3) { animation-delay: 0.4s; }
        .stat-card:nth-child(4) { animation-delay: 0.5s; }
    </style> 
</head>
<body>
    <?php include('Navigation.php') ?>

    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn" id="mobile-menu-btn" style="display: none;">
        <i class="fas fa-bars"></i>
        <span>Menu</span>
    </button>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">Statistiques des Notes</h1>
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-name">Admin</div>
                    <div class="user-role">Administrateur</div>
                </div>
                <div class="user-avatar">A</div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="filter-group">
            <select id="semester-filter" class="filter-select">
                <option value="">Tous les semestres</option>
                <option value="S1" <?= $semester === 'S1' ? 'selected' : '' ?>>Semestre 1</option>
                <option value="S2" <?= $semester === 'S2' ? 'selected' : '' ?>>Semestre 2</option>
            </select>
            <select id="year-filter" class="filter-select">
                <option value="">Toutes les années</option>
                <option value="2023" <?= $year === '2023' ? 'selected' : '' ?>>2022-2023</option>
                <option value="2022" <?= $year === '2022' ? 'selected' : '' ?>>2021-2022</option>
                <option value="2021" <?= $year === '2021' ? 'selected' : '' ?>>2020-2021</option>
            </select>
        </div>

        <!-- Statistiques globales -->
        <div class="stats-grid">
            <div class="stat-item fade-in">
                <div class="stat-label">Nombre total de notes</div>
                <div class="stat-value" id="total-notes"><?= $totalNotes ?></div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-label">Moyenne générale</div>
                <div class="stat-value" id="average-grade"><?= $average ?></div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-label">Taux de réussite</div>
                <div class="stat-value" id="success-rate"><?= $successRate ?>%</div>
            </div>
            <div class="stat-item fade-in">
                <div class="stat-label">Meilleure note</div>
                <div class="stat-value" id="best-grade"><?= $bestGrade ?></div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="stats-container">
            <!-- Répartition par cours -->
            <div class="stat-card fade-in">
                <div class="stat-header">
                    <h2 class="section-title">Répartition par cours</h2>
                </div>
                <div class="chart-container">
                    <canvas id="coursesChart"></canvas>
                </div>
            </div>

            <!-- Distribution des notes -->
            <div class="stat-card fade-in">
                <div class="stat-header">
                    <h2 class="section-title">Distribution des notes</h2>
                </div>
                <div class="chart-container">
                    <canvas id="gradesDistributionChart"></canvas>
                </div>
            </div>

            <!-- Réussite par semestre -->
            <div class="stat-card fade-in">
                <div class="stat-header">
                    <h2 class="section-title">Réussite par semestre</h2>
                </div>
                <div class="chart-container">
                    <canvas id="semesterSuccessChart"></canvas>
                </div>
            </div>

            <!-- Évolution des moyennes -->
            <div class="stat-card fade-in">
                <div class="stat-header">
                    <h2 class="section-title">Évolution des moyennes</h2>
                </div>
                <div class="chart-container">
                    <canvas id="averageEvolutionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Données PHP converties en JS
        const notesData = <?= json_encode($notesData) ?>;
        const coursesData = <?= json_encode($coursesData) ?>;
        const coursesDistribution = <?= json_encode($coursesDistribution) ?>;
        const gradeRanges = <?= json_encode($gradeRanges) ?>;
        const semesterData = <?= json_encode($semesterData) ?>;
        const evolutionData = <?= json_encode($evolutionData) ?>;

        // Initialisation des graphiques
        let coursesChart, gradesDistributionChart, semesterSuccessChart, averageEvolutionChart;

        // Fonction pour filtrer les données via AJAX
        function filterData() {
            const semester = document.getElementById('semester-filter').value;
            const year = document.getElementById('year-filter').value;
            
            // Construire l'URL avec les paramètres
            let url = 'Statistique.php?';
            if (semester) url += `semester=${semester}&`;
            if (year) url += `year=${year}`;
            
            // Recharger la page avec les nouveaux filtres
            window.location.href = url;
        }

        // Créer/actualiser le graphique des cours
        function createCoursesChart() {
            const ctx = document.getElementById('coursesChart').getContext('2d');
            const labels = Object.keys(coursesDistribution);
            const values = Object.values(coursesDistribution);
            
            coursesChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: [
                            'rgba(116, 148, 236, 0.7)',
                            'rgba(231, 76, 60, 0.7)',
                            'rgba(46, 204, 113, 0.7)',
                            'rgba(241, 196, 15, 0.7)',
                            'rgba(155, 89, 182, 0.7)'
                        ],
                        borderColor: [
                            'rgba(116, 148, 236, 1)',
                            'rgba(231, 76, 60, 1)',
                            'rgba(46, 204, 113, 1)',
                            'rgba(241, 196, 15, 1)',
                            'rgba(155, 89, 182, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Créer/actualiser le graphique de distribution des notes
        function createGradesDistributionChart() {
            const ctx = document.getElementById('gradesDistributionChart').getContext('2d');
            const labels = Object.keys(gradeRanges);
            const values = Object.values(gradeRanges);
            
            gradesDistributionChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Nombre de notes',
                        data: values,
                        backgroundColor: 'rgba(116, 148, 236, 0.7)',
                        borderColor: 'rgba(116, 148, 236, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Nombre de notes'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Intervalle de notes'
                            }
                        }
                    }
                }
            });
        }

        // Créer/actualiser le graphique de réussite par semestre
        function createSemesterSuccessChart() {
            const ctx = document.getElementById('semesterSuccessChart').getContext('2d');
            
            semesterSuccessChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Semestre 1', 'Semestre 2'],
                    datasets: [
                        {
                            label: 'Réussite',
                            data: [semesterData.S1.success, semesterData.S2.success],
                            backgroundColor: 'rgba(46, 204, 113, 0.7)',
                            borderColor: 'rgba(46, 204, 113, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Échec',
                            data: [semesterData.S1.fail, semesterData.S2.fail],
                            backgroundColor: 'rgba(231, 76, 60, 0.7)',
                            borderColor: 'rgba(231, 76, 60, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            stacked: true,
                            title: {
                                display: true,
                                text: 'Nombre d\'étudiants'
                            }
                        },
                        x: {
                            stacked: true
                        }
                    }
                }
            });
        }

        // Créer/actualiser le graphique d'évolution des moyennes
        function createAverageEvolutionChart() {
            const ctx = document.getElementById('averageEvolutionChart').getContext('2d');
            const years = Object.keys(evolutionData);
            const s1Data = years.map(year => evolutionData[year].S1);
            const s2Data = years.map(year => evolutionData[year].S2);
            
            averageEvolutionChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: years,
                    datasets: [
                        {
                            label: 'Semestre 1',
                            data: s1Data,
                            borderColor: 'rgba(116, 148, 236, 1)',
                            backgroundColor: 'rgba(116, 148, 236, 0.1)',
                            borderWidth: 2,
                            tension: 0.1,
                            fill: true
                        },
                        {
                            label: 'Semestre 2',
                            data: s2Data,
                            borderColor: 'rgba(231, 76, 60, 1)',
                            backgroundColor: 'rgba(231, 76, 60, 0.1)',
                            borderWidth: 2,
                            tension: 0.1,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 10,
                            max: 20,
                            title: {
                                display: true,
                                text: 'Moyenne'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Année académique'
                            }
                        }
                    }
                }
            });
        }

        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            // Configurer les écouteurs d'événements
            document.getElementById('semester-filter').addEventListener('change', filterData);
            document.getElementById('year-filter').addEventListener('change', filterData);
            
            // Initialiser les graphiques
            createCoursesChart();
            createGradesDistributionChart();
            createSemesterSuccessChart();
            createAverageEvolutionChart();
            
            // Gestion du sidebar
            document.getElementById('toggle-btn').addEventListener('click', toggleSidebar);
            
            // Gestion des menus déroulants
            const dropdownBtns = document.querySelectorAll('.dropdown-btn');
            dropdownBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    this.classList.toggle('active');
                    const content = this.nextElementSibling;
                    content.classList.toggle('show');
                });
            });
            
            // Gestion du menu mobile
            if (window.innerWidth <= 768) {
                document.getElementById('mobile-menu-btn').style.display = 'block';
                document.getElementById('mobile-menu-btn').addEventListener('click', toggleMobileMenu);
                document.body.classList.remove('collapsed');
            }
            
            // Vérifier la taille de l'écran lors du redimensionnement
            window.addEventListener('resize', checkScreenSize);
            
            // Restaurer l'état du sidebar
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (sidebarCollapsed) {
                document.body.classList.add('collapsed');
            }
        });

        // Fonctions pour le sidebar
        function toggleSidebar() {
            document.body.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', document.body.classList.contains('collapsed'));
        }

        function toggleMobileMenu() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        function checkScreenSize() {
            if (window.innerWidth <= 768) {
                document.getElementById('mobile-menu-btn').style.display = 'block';
                document.body.classList.remove('collapsed');
            } else {
                document.getElementById('mobile-menu-btn').style.display = 'none';
                document.getElementById('sidebar').classList.remove('show');
                
                // Restaurer l'état du sidebar
                const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
                if (sidebarCollapsed) {
                    document.body.classList.add('collapsed');
                }
            }
        }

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