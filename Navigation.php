
<style>
:root {
    --primary-color: #7494ec;
    --secondary-color: #fff;
    --dark-color: #2c3e50;
    --light-color: #ecf0f1;
    --danger-color: #e74c3c;
    --success-color: #2ecc71;
    --warning-color: #f39c12;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: #f5f7fa;
    color: #333;
    line-height: 1.6;
    display: flex;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    flex-grow: 1;
}

/* Navbar Styles - Modifié pour être sur le côté gauche */
.navbar {
    background-color: var(--primary-color);
    color: var(--secondary-color);
    width: 250px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    display: flex;
    flex-direction: column;
    box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    z-index: 1000;
}

.navbar-container {
    padding: 1rem;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.navbar-brand {
    padding: 1rem 0;
    margin-bottom: 1rem;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.navbar-brand a {
    color: var(--secondary-color);
    text-decoration: none;
    font-size: 1.3rem;
    font-weight: bold;
    display: flex;
    align-items: center;
}

.navbar-brand img {
    height: 30px;
    margin-right: 10px;
}

.navbar-menu {
    list-style: none;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.navbar-item {
    margin: 0.5rem 0;
    width: 100%;
}

.navbar-link {
    color: var(--secondary-color);
    text-decoration: none;
    font-size: 1rem;
    padding: 0.75rem 1rem;
    border-radius: 4px;
    display: flex;
    align-items: center;
    transition: background-color 0.3s;
}

.navbar-link:hover {
    background-color: rgba(255,255,255,0.1);
}

.navbar-link i {
    margin-right: 0.75rem;
    width: 20px;
    text-align: center;
}

.navbar-toggle {
    display: none;
    cursor: pointer;
}

/* Dashboard Styles - Ajusté pour la navbar à gauche */
.main-content {
    margin-left: 250px; /* Largeur de la navbar */
    margin-top: 0;
    width: calc(100% - 250px);
    padding: 20px;
}

/* Le reste du CSS reste inchangé */
.dashboard-title {
    margin: 2rem 0;
    color: var(--dark-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 2rem;
}

.card {
    background-color: var(--secondary-color);
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    display: flex;
    align-items: center;
    transition: transform 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 1.5rem;
    font-size: 1.5rem;
    color: var(--secondary-color);
}

.bg-blue {
    background-color: var(--primary-color);
}

.bg-green {
    background-color: var(--success-color);
}

.bg-orange {
    background-color: var(--warning-color);
}

.bg-red {
    background-color: var(--danger-color);
}

.card-info h3 {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
    color: var(--dark-color);
}

.card-info p {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--dark-color);
}

/* Table Styles */
.recent-students {
    background-color: var(--secondary-color);
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.section-title {
    color: var(--dark-color);
    font-size: 1.5rem;
}

.table-responsive {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1rem;
}

.data-table th, .data-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

.data-table th {
    background-color: var(--primary-color);
    color: var(--secondary-color);
    font-weight: 600;
    position: sticky;
    top: 0;
}

.data-table tr:hover {
    background-color: #f5f5f5;
}

/* Button Styles */
.btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background-color: var(--primary-color);
    color: var(--secondary-color);
}

.btn-primary:hover {
    background-color: #5a7bd6;
}

.btn-view {
    background-color: var(--primary-color);
    color: var(--secondary-color);
    padding: 5px 10px;
    margin-right: 5px;
}

.btn-edit {
    background-color: var(--warning-color);
    color: var(--secondary-color);
    padding: 5px 10px;
    margin-right: 5px;
}

.btn-delete {
    background-color: var(--danger-color);
    color: var(--secondary-color);
    padding: 5px 10px;
}

.btn-export {
    background-color: var(--success-color);
    color: var(--secondary-color);
    padding: 8px 15px;
    display: flex;
    align-items: center;
}

.btn-export i {
    margin-right: 5px;
}

/* Search and Filter */
.search-filter {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 10px;
}

.search-box {
    flex: 1;
    min-width: 250px;
    position: relative;
}

.search-box input {
    width: 100%;
    padding: 10px 15px 10px 40px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.search-box i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #777;
}

.filter-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.filter-select {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    min-width: 150px;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    z-index: 2000;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    width: 90%;
    max-width: 500px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.modal-title {
    font-size: 1.25rem;
    color: var(--dark-color);
}

.close-modal {
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: #777;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
}

.form-group input, 
.form-group select, 
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

/* Responsive Styles */
@media (max-width: 992px) {
    .navbar {
        width: 200px;
    }
    .main-content {
        margin-left: 200px;
        width: calc(100% - 200px);
    }
}

@media (max-width: 768px) {
    .navbar {
        width: 100%;
        height: auto;
        position: relative;
        flex-direction: row;
        flex-wrap: wrap;
        padding: 0.5rem;
    }
    
    .navbar-container {
        flex-direction: row;
        flex-wrap: wrap;
        width: 100%;
    }
    
    .navbar-brand {
        width: 100%;
        margin-bottom: 0;
        padding: 0.5rem;
        border-bottom: none;
    }
    
    .navbar-menu {
        flex-direction: row;
        flex-wrap: wrap;
        width: 100%;
        display: none;
    }
    
    .navbar-menu.active {
        display: flex;
    }
    
    .navbar-item {
        margin: 0.25rem;
        width: auto;
    }
    
    .navbar-link {
        padding: 0.5rem;
    }
    
    .navbar-toggle {
        display: block;
        padding: 0.5rem;
    }
    
    .main-content {
        margin-left: 0;
        width: 100%;
        padding: 15px;
    }
    
    .dashboard-cards {
        grid-template-columns: 1fr;
    }

    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }

    .search-filter {
        flex-direction: column;
    }
}

.profile-container {
    display: flex;
    justify-content: center;
    margin: 2rem 0;
}

.profile-picture {
    position: relative;
    width: 150px;
    height: 150px;
    border: 4px solid #7494ec;
    border-radius: 50%;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.profile-picture img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}

.upload-btn {
    position: absolute;
    bottom: 5px;
    right: 5px;
    background-color: #7494ec;
    color: white;
    border-radius: 50%;
    padding: 6px;
    font-size: 0.9rem;
    cursor: pointer;
    box-shadow: 0 2px 5px rgba(0,0,0,0.2);
}

.upload-btn:hover {
    background-color: #5a7bd6;
}

#profile-upload {
    display: none;
}
</style>

<nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-brand">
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
            <div class="profile-container">
    <div class="profile-picture">
        <img src="l-informatique-verte-la-technologie-verte-l-informatique-verte-la-rse-et-le-concept-d-ethique-informatique-futuriste-2hgh28t.jpg" alt="Photo de profil" id="profile-image">
        <label for="profile-upload" class="upload-btn"><i class="fas fa-camera"></i></label>
        <input type="file" id="profile-upload" accept="image/*" onchange="loadProfileImage(event)">
    </div>
</div>
<script>
    function loadProfileImage(event) {
        const image = document.getElementById('profile-image');
        image.src = URL.createObjectURL(event.target.files[0]);
    }
</script>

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
                    <a href="Paramètre.php" class="navbar-link"><i class="fas fa-cog"></i> Paramètres</a>
                </li>
                <li class="navbar-item">
                    <a href = "Acceuil.php" onclick="logout()" class="navbar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                </li>
            </ul>
        </div>
    </nav>
    <script>
    function logout() {
            const confirmed = confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
            if (confirmed) {
        
                // Rediriger vers la page de login ou d'accueil
                window.location.href = "login_form.php"; 
            }}
    </script>