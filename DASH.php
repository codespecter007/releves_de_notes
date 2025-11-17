<!DOCTYPE html> 

<html lang="fr"> 

<head> 

    <meta charset="UTF-8"> 

    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

    <title>Système de Gestion des Relevés de Notes</title> 

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet"> 

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 

    <style> 

        :root { 

            --primary-color: #7494ec; 

            --white: #fff; 

            --text-dark: #333; 

            --border-color: #e2e8f0; 

            --light-bg: #f8fafc; 

            --error: #ef4444; 

            --success: #10b981; 

        } 

 

        .dark { 

            --text-dark: #e2e8f0; 

            --border-color: #1f2937; 

            --light-bg: #111827; 

        } 

 

        body { 

            font-family: 'Arial', sans-serif; 

            transition: background-color 0.3s, color 0.3s; 

        } 

 

        .primary-bg { 

            background-color: var(--primary-color); 

        } 

 

        .primary-text { 

            color: var(--primary-color); 

        } 

 

        .btn-primary { 

            background-color: var(--primary-color); 

            color: var(--white); 

            padding: 0.5rem 1rem; 

            border-radius: 0.375rem; 

            font-weight: 500; 

            transition: opacity 0.3s; 

        } 

 

        .btn-primary:hover { 

            opacity: 0.9; 

        } 

 

        .btn-outline { 

            border: 1px solid var(--primary-color); 

            color: var(--primary-color); 

            padding: 0.5rem 1rem; 

            border-radius: 0.375rem; 

            font-weight: 500; 

            transition: background-color 0.3s, color 0.3s; 

        } 

 

        .btn-outline:hover { 

            background-color: var(--primary-color); 

            color: var(--white); 

        } 

 

        .card { 

            background-color: var(--white); 

            border-radius: 0.5rem; 

            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06); 

            border: 1px solid var(--border-color); 

            transition: transform 0.3s, box-shadow 0.3s; 

        } 

 

        .card:hover { 

            transform: translateY(-2px); 

            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); 

        } 

 

        .dashboard-stats { 

            display: grid; 

            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); 

            gap: 1rem; 

        } 

 

        .form-input { 

            width: 100%; 

            padding: 0.5rem; 

            border: 1px solid var(--border-color); 

            border-radius: 0.375rem; 

            font-size: 1rem; 

            background-color: var(--white); 

            color: var(--text-dark); 

        } 

 

        .form-input:focus { 

            outline: none; 

            border-color: var(--primary-color); 

            box-shadow: 0 0 0 3px rgba(116, 148, 236, 0.2); 

        } 

 

        .table-responsive { 

            overflow-x: auto; 

        } 

 

        table { 

            width: 100%; 

            border-collapse: collapse; 

        } 

 

        table th { 

            background-color: var(--light-bg); 

            color: var(--text-dark); 

            text-align: left; 

            padding: 0.75rem; 

            border-bottom: 2px solid var(--border-color); 

        } 

 

        table td { 

            padding: 0.75rem; 

            border-bottom: 1px solid var(--border-color); 

            color: var(--text-dark); 

        } 

 

        .loading { 

            display: inline-block; 

            width: 24px; 

            height: 24px; 

            border: 3px solid rgba(116, 148, 236, 0.3); 

            border-radius: 50%; 

            border-top-color: var(--primary-color); 

            animation: spin 1s ease-in-out infinite; 

            margin-right: 0.5rem; 

        } 

 

        @keyframes spin { 

            to { transform: rotate(360deg); } 

        } 

 

        .tab-active { 

            border-bottom: 3px solid var(--primary-color); 

            color: var(--primary-color); 

        } 

 

        .tab { 

            cursor: pointer; 

            padding: 0.5rem 1rem; 

            transition: all 0.3s; 

        } 

 

        .tab:hover { 

            color: var(--primary-color); 

        } 

 

        .dark body { 

            background-color: #1a202c; 

            color: #e2e8f0; 

        } 

 

        .dark .card { 

            background-color: #2d3748; 

        } 

 

        @media (max-width: 768px) { 

            .dashboard-stats { 

                grid-template-columns: 1fr; 

            } 

        } 

    </style> 

</head> 

<body class="bg-gray-50 dark:bg-gray-900"> 

    <div id="app"> 

        <!-- Login Screen --> 

        <div id="login-screen" class="min-h-screen flex items-center justify-center"> 

            <div class="card w-full max-w-md p-8"> 

                <div class="text-center mb-8"> 

                    <h1 class="text-3xl font-bold primary-text">Système de Gestion des Notes</h1> 

                    <p class="text-gray-600 dark:text-gray-400 mt-2">Connectez-vous pour accéder à votre compte</p> 

                </div> 

                <div id="login-error" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 hidden"> 

                    Identifiants incorrects. Veuillez réessayer. 

                </div> 

                <form id="login-form" class="space-y-6"> 

                    <div> 

                        <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom d'utilisateur</label> 

                        <input type="text" id="username" name="username" class="form-input mt-1 text-base" required> 

                    </div> 

                    <div> 

                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mot de passe</label> 

                        <input type="password" id="password" name="password" class="form-input mt-1 text-base" required> 

                    </div> 

                    <div> 

                        <button type="submit" class="w-full btn-primary">Se connecter</button> 

                    </div> 

                </form> 

            </div> 

        </div> 

 

        <!-- Admin Dashboard --> 

        <div id="admin-dashboard" class="hidden"> 

            <header class="primary-bg text-white shadow-md"> 

                <div class="container mx-auto px-4 py-4 flex justify-between items-center"> 

                    <h1 class="text-2xl font-bold">Administration</h1> 

                    <div class="flex items-center space-x-4"> 

                        <span id="admin-name">Admin</span> 

                        <button id="admin-logout" class="bg-white text-primary-bg px-4 py-2 rounded hover:bg-gray-100 transition"> 

                            Déconnexion 

                        </button> 

                    </div> 

                </div> 

            </header> 

 

            <div class="container mx-auto px-4 py-8"> 

                <div class="flex flex-wrap items-center justify-between mb-8"> 

                    <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Tableau de bord</h2> 

                    <div class="flex space-x-2 mt-2 sm:mt-0"> 

                        <button id="add-student-btn" class="btn-primary flex items-center"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor"> 

                                <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" /> 

                            </svg> 

                            Ajouter un étudiant 

                        </button> 

                        <button id="add-module-btn" class="btn-primary flex items-center"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor"> 

                                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z" /> 

                            </svg> 

                            Ajouter un module 

                        </button> 

                        <button id="generate-reports-btn" class="btn-outline flex items-center"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor"> 

                                <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V8z" clip-rule="evenodd" /> 

                            </svg> 

                            Générer les relevés 

                        </button> 

                    </div> 

                </div> 

 

                <div class="dashboard-stats mb-8"> 

                    <div class="card p-6"> 

                        <h3 class="text-gray-500 dark:text-gray-400 text-sm uppercase font-semibold">Total Étudiants</h3> 

                        <p class="text-3xl font-bold primary-text" id="total-students">0</p> 

                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400"> 

                            <span class="text-green-500 font-semibold">+5%</span> depuis le dernier mois 

                        </div> 

                    </div> 

                    <div class="card p-6"> 

                        <h3 class="text-gray-500 dark:text-gray-400 text-sm uppercase font-semibold">Total Modules</h3> 

                        <p class="text-3xl font-bold primary-text" id="total-modules">0</p> 

                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400"> 

                            <span class="text-green-500 font-semibold">+2</span> nouveaux modules 

                        </div> 

                    </div> 

                    <div class="card p-6"> 

                        <h3 class="text-gray-500 dark:text-gray-400 text-sm uppercase font-semibold">Moyenne Globale</h3> 

                        <p class="text-3xl font-bold primary-text" id="average-grade">0</p> 

                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400"> 

                            <span class="text-red-500 font-semibold">-0.5</span> depuis la dernière période 

                        </div> 

                    </div> 

                    <div class="card p-6"> 

                        <h3 class="text-gray-500 dark:text-gray-400 text-sm uppercase font-semibold">Relevés Générés</h3> 

                        <p class="text-3xl font-bold primary-text" id="reports-generated">0</p> 

                        <div class="mt-2 text-sm text-gray-600 dark:text-gray-400"> 

                            <span class="text-green-500 font-semibold">+12</span> ce mois-ci 

                        </div> 

                    </div> 

                </div> 

 

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8"> 

                    <div class="lg:col-span-2"> 

                        <div class="card p-6"> 

                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Répartition des notes</h3> 

                            <canvas id="grades-chart" height="300"></canvas> 

                        </div> 

                    </div> 

                    <div> 

                        <div class="card p-6"> 

                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Meilleurs étudiants</h3> 

                            <div id="top-students" class="space-y-4"> 

                                <!-- Top students will be loaded here --> 

                            </div> 

                        </div> 

                    </div> 

                </div> 

 

                <div class="mb-8"> 

                    <div class="card overflow-hidden"> 

                        <div class="border-b border-gray-200 dark:border-gray-700"> 

                            <div class="flex overflow-x-auto"> 

                                <button class="tab tab-active" data-tab="students">Étudiants</button> 

                                <button class="tab" data-tab="modules">Modules</button> 

                                <button class="tab" data-tab="grades">Notes</button> 

                            </div> 

                        </div> 

                        <div class="p-6"> 

                            <div id="students-tab" class="tab-content"> 

                                <div class="flex justify-between items-center mb-4"> 

                                    <div class="flex items-center"> 

                                        <div class="relative"> 

                                            <input type="text" id="search-students" placeholder="Rechercher un étudiant..." class="form-input pl-10 text-base"> 

                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 absolute left-3 top-3" viewBox="0 0 20 20" fill="currentColor"> 

                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /> 

                                            </svg> 

                                        </div> 

                                        <select id="filter-class" class="form-input ml-2 text-base"> 

                                            <option value="">Toutes les classes</option> 

                                            <option value="L1">L1</option> 

                                            <option value="L2">L2</option> 

                                            <option value="L3">L3</option> 

                                            <option value="M1">M1</option> 

                                            <option value="M2">M2</option> 

                                        </select> 

                                    </div> 

                                </div> 

                                <div class="table-responsive"> 

                                    <table class="min-w-full"> 

                                        <thead> 

                                            <tr> 

                                                <th>ID</th> 

                                                <th>Nom</th> 

                                                <th>Prénom</th> 

                                                <th>Classe</th> 

                                                <th>Filière</th> 

                                                <th>Actions</th> 

                                            </tr> 

                                        </thead> 

                                        <tbody id="students-table"> 

                                            <!-- Students will be loaded here --> 

                                        </tbody> 

                                    </table> 

                                </div> 

                            </div> 

                            <div id="modules-tab" class="tab-content hidden"> 

                                <div class="flex justify-between items-center mb-4"> 

                                    <div class="flex items-center"> 

                                        <div class="relative"> 

                                            <input type="text" id="search-modules" placeholder="Rechercher un module..." class="form-input pl-10 text-base"> 

                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 absolute left-3 top-3" viewBox="0 0 20 20" fill="currentColor"> 

                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /> 

                                            </svg> 

                                        </div> 

                                    </div> 

                                </div> 

                                <div class="table-responsive"> 

                                    <table class="min-w-full"> 

                                        <thead> 

                                            <tr> 

                                                <th>ID</th> 

                                                <th>Nom du Module</th> 

                                                <th>Classe</th> 

                                                <th>Coefficient</th> 

                                                <th>Matières</th> 

                                                <th>Actions</th> 

                                            </tr> 

                                        </thead> 

                                        <tbody id="modules-table"> 

                                            <!-- Modules will be loaded here --> 

                                        </tbody> 

                                    </table> 

                                </div> 

                            </div> 

                            <div id="grades-tab" class="tab-content hidden"> 

                                <div class="flex justify-between items-center mb-4"> 

                                    <div class="flex items-center"> 

                                        <div class="relative"> 

                                            <input type="text" id="search-grades" placeholder="Rechercher par étudiant..." class="form-input pl-10 text-base"> 

                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 absolute left-3 top-3" viewBox="0 0 20 20" fill="currentColor"> 

                                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /> 

                                            </svg> 

                                        </div> 

                                        <select id="filter-module" class="form-input ml-2 text-base"> 

                                            <option value="">Tous les modules</option> 

                                            <!-- Modules will be loaded here --> 

                                        </select> 

                                    </div> 

                                    <button id="add-grade-btn" class="btn-primary flex items-center"> 

                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor"> 

                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" /> 

                                        </svg> 

                                        Ajouter une note 

                                    </button> 

                                </div> 

                                <div class="table-responsive"> 

                                    <table class="min-w-full"> 

                                        <thead> 

                                            <tr> 

                                                <th>ID</th> 

                                                <th>Étudiant</th> 

                                                <th>Module</th> 

                                                <th>Matière</th> 

                                                <th>Note</th> 

                                                <th>Appréciation</th> 

                                                <th>Actions</th> 

                                            </tr> 

                                        </thead> 

                                        <tbody id="grades-table"> 

                                            <!-- Grades will be loaded here --> 

                                        </tbody> 

                                    </table> 

                                </div> 

                            </div> 

                        </div> 

                    </div> 

                </div> 

            </div> 

 

            <!-- Add Student Modal --> 

            <div id="add-student-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden"> 

                <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-md p-6 relative"> 

                    <button class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" id="close-student-modal"> 

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"> 

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> 

                        </svg> 

                    </button> 

                    <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white">Ajouter un étudiant</h2> 

                    <form id="add-student-form" class="space-y-4"> 

                        <div> 

                            <label for="student-lastname" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom</label> 

                            <input type="text" id="student-lastname" name="student-lastname" class="form-input mt-1 text-base" required> 

                        </div> 

                        <div> 

                            <label for="student-firstname" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Prénom</label> 

                            <input type="text" id="student-firstname" name="student-firstname" class="form-input mt-1 text-base" required> 

                        </div> 

                        <div> 

                            <label for="student-class" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Classe</label> 

                            <select id="student-class" name="student-class" class="form-input mt-1 text-base" required> 

                                <option value="">Sélectionner une classe</option> 

                                <option value="L1">L1</option> 

                                <option value="L2">L2</option> 

                                <option value="L3">L3</option> 

                                <option value="M1">M1</option> 

                                <option value="M2">M2</option> 

                            </select> 

                        </div> 

                        <div> 

                            <label for="student-major" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Filière</label> 

                            <input type="text" id="student-major" name="student-major" class="form-input mt-1 text-base" required> 

                        </div> 

                        <div> 

                            <label for="student-username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom d'utilisateur</label> 

                            <input type="text" id="student-username" name="student-username" class="form-input mt-1 text-base" required> 

                        </div> 

                        <div> 

                            <label for="student-password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mot de passe</label> 

                            <input type="password" id="student-password" name="student-password" class="form-input mt-1 text-base" required> 

                        </div> 

                        <div class="flex justify-end"> 

                            <button type="button" class="btn-outline mr-2" id="cancel-student-modal">Annuler</button> 

                            <button type="submit" class="btn-primary">Ajouter</button> 

                        </div> 

                    </form> 

                </div> 

            </div> 

 

            <!-- Add Module Modal --> 

            <div id="add-module-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden"> 

                <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-md p-6 relative"> 

                    <button class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" id="close-module-modal"> 

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"> 

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> 

                        </svg> 

                    </button> 

                    <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white">Ajouter un module</h2> 

                    <form id="add-module-form" class="space-y-4"> 

                        <div> 

                            <label for="module-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nom du module</label> 

                            <input type="text" id="module-name" name="module-name" class="form-input mt-1 text-base" required> 

                        </div> 

                        <div> 

                            <label for="module-class" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Classe</label> 

                            <select id="module-class" name="module-class" class="form-input mt-1 text-base" required> 

                                <option value="">Sélectionner une classe</option> 

                                <option value="L1">L1</option> 

                                <option value="L2">L2</option> 

                                <option value="L3">L3</option> 

                                <option value="M1">M1</option> 

                                <option value="M2">M2</option> 

                            </select> 

                        </div> 

                        <div> 

                            <label for="module-coefficient" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Coefficient</label> 

                            <input type="number" id="module-coefficient" name="module-coefficient" min="1" max="10" class="form-input mt-1 text-base" required> 

                        </div> 

                        <div> 

                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Matières</label> 

                            <div id="subjects-container" class="space-y-2"> 

                                <div class="flex items-center space-x-2"> 

                                    <input type="text" name="subject-name[]" placeholder="Nom de la matière" class="form-input text-base flex-grow"> 

                                    <input type="number" name="subject-coefficient[]" placeholder="Coef" class="form-input text-base w-20" min="1" max="10"> 

                                    <button type="button" class="text-red-500 hover:text-red-700 remove-subject hidden"> 

                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /> 

                                        </svg> 

                                    </button> 

                                </div> 

                            </div> 

                            <button type="button" id="add-subject-btn" class="mt-2 text-primary-text hover:text-indigo-700 text-sm flex items-center"> 

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor"> 

                                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" /> 

                                </svg> 

                                Ajouter une matière 

                            </button> 

                        </div> 

                        <div class="flex justify-end"> 

                            <button type="button" class="btn-outline mr-2" id="cancel-module-modal">Annuler</button> 

                            <button type="submit" class="btn-primary">Ajouter</button> 

                        </div> 

                    </form> 

                </div> 

            </div> 

 

            <!-- Add Grade Modal --> 

            <div id="add-grade-modal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden"> 

                <div class="bg-white dark:bg-gray-800 rounded-lg w-full max-w-md p-6 relative"> 

                    <button class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300" id="close-grade-modal"> 

                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"> 

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /> 

                        </svg> 

                    </button> 

                    <h2 class="text-xl font-semibold mb-4 text-gray-800 dark:text-white">Ajouter une note</h2> 

                    <form id="add-grade-form" class="space-y-4"> 

                        <div> 

                            <label for="grade-student" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Étudiant</label> 

                            <select id="grade-student" name="grade-student" class="form-input mt-1 text-base" required> 

                                <option value="">Sélectionner un étudiant</option> 

                                <!-- Students will be loaded here --> 

                            </select> 

                        </div> 

                        <div> 

                            <label for="grade-module" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Module</label> 

                            <select id="grade-module" name="grade-module" class="form-input mt-1 text-base" required> 

                                <option value="">Sélectionner un module</option> 

                                <!-- Modules will be loaded here --> 

                            </select> 

                        </div> 

                        <div> 

                            <label for="grade-subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Matière</label> 

                            <select id="grade-subject" name="grade-subject" class="form-input mt-1 text-base" required disabled> 

                                <option value="">Sélectionner d'abord un module</option> 

                                <!-- Subjects will be loaded based on selected module --> 

                            </select> 

                        </div> 

                        <div> 

                            <label for="grade-value" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Note (sur 20)</label> 

                            <input type="number" id="grade-value" name="grade-value" min="0" max="20" step="0.25" class="form-input mt-1 text-base" required> 

                        </div> 

                        <div> 

                            <label for="grade-comment" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Appréciation</label> 

                            <textarea id="grade-comment" name="grade-comment" rows="3" class="form-input mt-1 text-base"></textarea> 

                        </div> 

                        <div class="flex justify-end"> 

                            <button type="button" class="btn-outline mr-2" id="cancel-grade-modal">Annuler</button> 

                            <button type="submit" class="btn-primary">Ajouter</button> 

                        </div> 

                    </form> 

                </div> 

            </div> 

        </div> 

 

        <!-- Student Dashboard --> 

        <div id="student-dashboard" class="hidden"> 

            <header class="primary-bg text-white shadow-md"> 

                <div class="container mx-auto px-4 py-4 flex justify-between items-center"> 

                    <h1 class="text-2xl font-bold">Espace Étudiant</h1> 

                    <div class="flex items-center space-x-4"> 

                        <span id="student-name">Étudiant</span> 

                        <button id="student-logout" class="bg-white text-primary-bg px-4 py-2 rounded hover:bg-gray-100 transition"> 

                            Déconnexion 

                        </button> 

                    </div> 

                </div> 

            </header> 

 

            <div class="container mx-auto px-4 py-8"> 

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8"> 

                    <div class="md:col-span-2"> 

                        <div class="card p-6"> 

                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Vos notes</h3> 

                            <div class="space-y-4"> 

                                <div id="student-modules" class="space-y-6"> 

                                    <!-- Student modules and grades will be loaded here --> 

                                </div> 

                            </div> 

                        </div> 

                    </div> 

                    <div> 

                        <div class="card p-6 mb-8"> 

                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Votre moyenne</h3> 

                            <div class="relative pt-1"> 

                                <div class="flex mb-2 items-center justify-between"> 

                                    <div> 

                                        <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-primary-bg bg-indigo-200"> 

                                            Progression 

                                        </span> 

                                    </div> 

                                    <div class="text-right"> 

                                        <span class="text-xs font-semibold inline-block primary-text" id="student-average"> 

                                            0/20 

                                        </span> 

                                    </div> 

                                </div> 

                                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-indigo-200"> 

                                    <div id="average-bar" class="primary-bg" style="width:0%"></div> 

                                </div> 

                            </div> 

                            <div id="average-comment" class="text-sm text-gray-600 dark:text-gray-400 mt-2"> 

                                Continuez vos efforts ! 

                            </div> 

                        </div> 

 

                        <div class="card p-6"> 

                            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Votre classement</h3> 

                            <div class="text-center"> 

                                <div class="text-3xl font-bold primary-text mb-2" id="student-rank">-</div> 

                                <p class="text-sm text-gray-600 dark:text-gray-400">sur <span id="total-class-students">0</span> étudiants</p> 

                            </div> 

                            <div class="mt-4"> 

                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Classement par module</h4> 

                                <div id="rank-by-module" class="space-y-2"> 

                                    <!-- Module rankings will be loaded here --> 

                                </div> 

                            </div> 

                        </div> 

                    </div> 

                </div> 

 

                <div class="mb-8"> 

                    <div class="card p-6"> 

                        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">Vos aspirations</h3> 

                        <div class="mb-4"> 

                            <label for="aspiration-text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Définissez vos objectifs académiques et professionnels</label> 

                            <textarea id="aspiration-text" rows="4" class="form-input text-base w-full" placeholder="Écrivez vos aspirations ici..."></textarea> 

                        </div> 

                        <div class="flex justify-end"> 

                            <button id="save-aspirations" class="btn-primary">Enregistrer</button> 

                        </div> 

                        <div class="mt-6"> 

                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Historique de vos aspirations</h4> 

                            <div id="aspirations-history" class="space-y-4 mt-2"> 

                                <!-- Aspirations history will be loaded here --> 

                            </div> 

                        </div> 

                    </div> 

                </div> 

            </div> 

        </div> 

    </div> 

 

    <script> 

        // Check for dark mode 

        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) { 

            document.documentElement.classList.add('dark'); 

        } 

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => { 

            if (event.matches) { 

                document.documentElement.classList.add('dark'); 

            } else { 

                document.documentElement.classList.remove('dark'); 

            } 

        }); 

 

        // Mock data for demonstration purposes 

        // In a real app, this would come from a database 

        let students = [ 

            { id: 1, lastName: "Dupont", firstName: "Marie", class: "L2", major: "Informatique", username: "etudiant1", password: "pass123" }, 

            { id: 2, lastName: "Martin", firstName: "Thomas", class: "L2", major: "Informatique", username: "etudiant2", password: "pass123" }, 

            { id: 3, lastName: "Dubois", firstName: "Julie", class: "L3", major: "Réseaux", username: "etudiant3", password: "pass123" }, 

            { id: 4, lastName: "Bernard", firstName: "Lucas", class: "L1", major: "Informatique", username: "etudiant4", password: "pass123" }, 

            { id: 5, lastName: "Petit", firstName: "Emma", class: "M1", major: "Cybersécurité", username: "etudiant5", password: "pass123" }, 

        ]; 

 

        let modules = [ 

            {  

                id: 1,  

                name: "Programmation",  

                class: "L2",  

                coefficient: 4, 

                subjects: [ 

                    { id: 1, name: "Java", coefficient: 2 }, 

                    { id: 2, name: "Python", coefficient: 1 }, 

                    { id: 3, name: "Algorithmes", coefficient: 1 } 

                ] 

            }, 

            {  

                id: 2,  

                name: "Bases de données",  

                class: "L2",  

                coefficient: 3, 

                subjects: [ 

                    { id: 4, name: "SQL", coefficient: 2 }, 

                    { id: 5, name: "NoSQL", coefficient: 1 } 

                ] 

            }, 

            {  

                id: 3,  

                name: "Réseaux",  

                class: "L3",  

                coefficient: 4, 

                subjects: [ 

                    { id: 6, name: "Protocoles", coefficient: 2 }, 

                    { id: 7, name: "Architecture", coefficient: 2 } 

                ] 

            }, 

            {  

                id: 4,  

                name: "Mathématiques",  

                class: "L1",  

                coefficient: 3, 

                subjects: [ 

                    { id: 8, name: "Algèbre", coefficient: 1 }, 

                    { id: 9, name: "Analyse", coefficient: 2 } 

                ] 

            }, 

            {  

                id: 5,  

                name: "Sécurité",  

                class: "M1",  

                coefficient: 5, 

                subjects: [ 

                    { id: 10, name: "Cryptographie", coefficient: 3 }, 

                    { id: 11, name: "Sécurité des réseaux", coefficient: 2 } 

                ] 

            }, 

        ]; 

 

        let grades = [ 

            { id: 1, studentId: 1, moduleId: 1, subjectId: 1, value: 14.5, comment: "Bon travail" }, 

            { id: 2, studentId: 1, moduleId: 1, subjectId: 2, value: 16, comment: "Très bon niveau" }, 

            { id: 3, studentId: 1, moduleId: 1, subjectId: 3, value: 12, comment: "Peut mieux faire" }, 

            { id: 4, studentId: 1, moduleId: 2, subjectId: 4, value: 15, comment: "Bon travail" }, 

            { id: 5, studentId: 2, moduleId: 1, subjectId: 1, value: 13, comment: "Assez bien" }, 

            { id: 6, studentId: 2, moduleId: 1, subjectId: 2, value: 11.5, comment: "Des efforts à fournir" }, 

            { id: 7, studentId: 3, moduleId: 3, subjectId: 6, value: 17, comment: "Excellent travail" }, 

            { id: 8, studentId: 4, moduleId: 4, subjectId: 8, value: 9, comment: "Insuffisant" }, 

            { id: 9, studentId: 5, moduleId: 5, subjectId: 10, value: 18.5, comment: "Excellent" }, 

        ]; 

 

        let aspirations = [ 

            { id: 1, studentId: 1, text: "Je souhaite devenir développeur full-stack et travailler dans une startup innovante.", date: "2025-04-15" }, 

            { id: 2, studentId: 1, text: "J'aimerais également approfondir mes connaissances en intelligence artificielle.", date: "2025-04-20" }, 

        ]; 

 

        let currentUser = null; 

        let reportsGenerated = 0; 

 

        // DOM elements 

        const loginScreen = document.getElementById('login-screen'); 

        const adminDashboard = document.getElementById('admin-dashboard'); 

        const studentDashboard = document.getElementById('student-dashboard'); 

        const loginForm = document.getElementById('login-form'); 

        const loginError = document.getElementById('login-error'); 

        const adminLogout = document.getElementById('admin-logout'); 

        const studentLogout = document.getElementById('student-logout'); 

         

        // Admin dashboard elements 

        const addStudentBtn = document.getElementById('add-student-btn'); 

        const addModuleBtn = document.getElementById('add-module-btn'); 

        const generateReportsBtn = document.getElementById('generate-reports-btn'); 

        const addStudentModal = document.getElementById('add-student-modal'); 

        const addModuleModal = document.getElementById('add-module-modal'); 

        const closeStudentModal = document.getElementById('close-student-modal'); 

        const cancelStudentModal = document.getElementById('cancel-student-modal'); 

        const closeModuleModal = document.getElementById('close-module-modal'); 

        const cancelModuleModal = document.getElementById('cancel-module-modal'); 

        const addStudentForm = document.getElementById('add-student-form'); 

        const addModuleForm = document.getElementById('add-module-form'); 

        const addSubjectBtn = document.getElementById('add-subject-btn'); 

        const subjectsContainer = document.getElementById('subjects-container'); 

        const addGradeBtn = document.getElementById('add-grade-btn'); 

        const addGradeModal = document.getElementById('add-grade-modal'); 

        const closeGradeModal = document.getElementById('close-grade-modal'); 

        const cancelGradeModal = document.getElementById('cancel-grade-modal'); 

        const addGradeForm = document.getElementById('add-grade-form'); 

        const gradeModule = document.getElementById('grade-module'); 

        const gradeSubject = document.getElementById('grade-subject'); 

         

        // Tab navigation 

        const tabs = document.querySelectorAll('.tab'); 

        const tabContents = document.querySelectorAll('.tab-content'); 

         

        // Student dashboard elements 

        const saveAspirations = document.getElementById('save-aspirations'); 

         

        // Initialize the application 

        function initApp() { 

            updateAdminStats(); 

            populateStudentsTable(); 

            populateModulesTable(); 

            populateGradesTable(); 

            initGradesChart(); 

            populateTopStudents(); 

             

            // Event listeners 

            loginForm.addEventListener('submit', handleLogin); 

            adminLogout.addEventListener('click', handleLogout); 

            studentLogout.addEventListener('click', handleLogout); 

             

            // Admin dashboard events 

            addStudentBtn.addEventListener('click', () => addStudentModal.classList.remove('hidden')); 

            closeStudentModal.addEventListener('click', () => addStudentModal.classList.add('hidden')); 

            cancelStudentModal.addEventListener('click', () => addStudentModal.classList.add('hidden')); 

             

            addModuleBtn.addEventListener('click', () => addModuleModal.classList.remove('hidden')); 

            closeModuleModal.addEventListener('click', () => addModuleModal.classList.add('hidden')); 

            cancelModuleModal.addEventListener('click', () => addModuleModal.classList.add('hidden')); 

             

            addStudentForm.addEventListener('submit', handleAddStudent); 

            addModuleForm.addEventListener('submit', handleAddModule); 

             

            addSubjectBtn.addEventListener('click', addSubjectField); 

             

            addGradeBtn.addEventListener('click', () => { 

                populateGradeStudents(); 

                populateGradeModules(); 

                addGradeModal.classList.remove('hidden'); 

            }); 

             

            closeGradeModal.addEventListener('click', () => addGradeModal.classList.add('hidden')); 

            cancelGradeModal.addEventListener('click', () => addGradeModal.classList.add('hidden')); 

             

            addGradeForm.addEventListener('submit', handleAddGrade); 

             

            gradeModule.addEventListener('change', function() { 

                const moduleId = parseInt(this.value); 

                populateGradeSubjects(moduleId); 

            }); 

             

            // Tab navigation 

            tabs.forEach(tab => { 

                tab.addEventListener('click', () => { 

                    const tabName = tab.getAttribute('data-tab'); 

                     

                    // Update active tab 

                    tabs.forEach(t => t.classList.remove('tab-active')); 

                    tab.classList.add('tab-active'); 

                     

                    // Show selected tab content 

                    tabContents.forEach(content => { 

                        if (content.id === `${tabName}-tab`) { 

                            content.classList.remove('hidden'); 

                        } else { 

                            content.classList.add('hidden'); 

                        } 

                    }); 

                }); 

            }); 

             

            // Filter students by class 

            document.getElementById('filter-class').addEventListener('change', function() { 

                populateStudentsTable(this.value); 

            }); 

             

            // Search students 

            document.getElementById('search-students').addEventListener('input', function() { 

                const searchValue = this.value.toLowerCase(); 

                const classFilter = document.getElementById('filter-class').value; 

                 

                const filteredStudents = students.filter(student => { 

                    const matchesSearch =  

                        student.lastName.toLowerCase().includes(searchValue) ||  

                        student.firstName.toLowerCase().includes(searchValue); 

                     

                    const matchesClass = !classFilter || student.class === classFilter; 

                     

                    return matchesSearch && matchesClass; 

                }); 

                 

                renderStudentsTable(filteredStudents); 

            }); 

             

            // Search modules 

            document.getElementById('search-modules').addEventListener('input', function() { 

                const searchValue = this.value.toLowerCase(); 

                 

                const filteredModules = modules.filter(module =>  

                    module.name.toLowerCase().includes(searchValue) 

                ); 

                 

                renderModulesTable(filteredModules); 

            }); 

             

            // Generate reports 

            generateReportsBtn.addEventListener('click', handleGenerateReports); 

             

            // Student aspirations 

            saveAspirations.addEventListener('click', handleSaveAspirations); 

        } 

         

        // Login handler 

        function handleLogin(e) { 

            e.preventDefault(); 

             

            const username = document.getElementById('username').value; 

            const password = document.getElementById('password').value; 

             

            // Admin login (hardcoded for demonstration) 

            if (username === 'admin' && password === 'admin') { 

                loginScreen.classList.add('hidden'); 

                adminDashboard.classList.remove('hidden'); 

                document.getElementById('admin-name').textContent = 'Administrateur'; 

                currentUser = { role: 'admin', name: 'Administrateur' }; 

                loginError.classList.add('hidden'); 

                return; 

            } 

             

            // Student login 

            const student = students.find(s => s.username === username && s.password === password); 

             

            if (student) { 

                loginScreen.classList.add('hidden'); 

                studentDashboard.classList.remove('hidden'); 

                document.getElementById('student-name').textContent = `${student.firstName} ${student.lastName}`; 

                currentUser = { role: 'student', ...student }; 

                loginError.classList.add('hidden'); 

                 

                // Load student data 

                loadStudentData(student.id); 

                return; 

            } 

             

            // Login failed 

            loginError.classList.remove('hidden'); 

        } 

         

        // Logout handler 

        function handleLogout() { 

            adminDashboard.classList.add('hidden'); 

            studentDashboard.classList.add('hidden'); 

            loginScreen.classList.remove('hidden'); 

            document.getElementById('username').value = ''; 

            document.getElementById('password').value = ''; 

            currentUser = null; 

        } 

         

        // Update admin dashboard statistics 

        function updateAdminStats() { 

            document.getElementById('total-students').textContent = students.length; 

            document.getElementById('total-modules').textContent = modules.length; 

             

            // Calculate average grade 

            if (grades.length > 0) { 

                const sum = grades.reduce((acc, grade) => acc + grade.value, 0); 

                const average = sum / grades.length; 

                document.getElementById('average-grade').textContent = average.toFixed(2); 

            } else { 

                document.getElementById('average-grade').textContent = "0"; 

            } 

             

            document.getElementById('reports-generated').textContent = reportsGenerated; 

        } 

         

        // Populate students table 

        function populateStudentsTable(classFilter = '') { 

            let filteredStudents = students; 

             

            if (classFilter) { 

                filteredStudents = students.filter(student => student.class === classFilter); 

            } 

             

            renderStudentsTable(filteredStudents); 

        } 

         

        // Render students table 

        function renderStudentsTable(filteredStudents) { 

            const studentsTable = document.getElementById('students-table'); 

             

            studentsTable.innerHTML = ''; 

             

            filteredStudents.forEach(student => { 

                const row = document.createElement('tr'); 

                 

                row.innerHTML = ` 

                    <td>${student.id}</td> 

                    <td>${student.lastName}</td> 

                    <td>${student.firstName}</td> 

                    <td>${student.class}</td> 

                    <td>${student.major}</td> 

                    <td> 

                        <button class="text-indigo-600 hover:text-indigo-900 mr-2 edit-student" data-id="${student.id}"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /> 

                            </svg> 

                        </button> 

                        <button class="text-red-600 hover:text-red-900 delete-student" data-id="${student.id}"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /> 

                            </svg> 

                        </button> 

                    </td> 

                `; 

                 

                studentsTable.appendChild(row); 

            }); 

             

            // Add event listeners for edit and delete buttons 

            document.querySelectorAll('.edit-student').forEach(btn => { 

                btn.addEventListener('click', function() { 

                    const studentId = parseInt(this.getAttribute('data-id')); 

                    // Handle edit student (not implemented in this demo) 

                    alert(`Éditer l'étudiant #${studentId}`); 

                }); 

            }); 

             

            document.querySelectorAll('.delete-student').forEach(btn => { 

                btn.addEventListener('click', function() { 

                    const studentId = parseInt(this.getAttribute('data-id')); 

                    if (confirm(`Êtes-vous sûr de vouloir supprimer l'étudiant #${studentId} ?`)) { 

                        deleteStudent(studentId); 

                    } 

                }); 

            }); 

        } 

         

        // Populate modules table 

        function populateModulesTable() { 

            const modulesTable = document.getElementById('modules-table'); 

             

            modulesTable.innerHTML = ''; 

             

            modules.forEach(module => { 

                const row = document.createElement('tr'); 

                 

                row.innerHTML = ` 

                    <td>${module.id}</td> 

                    <td>${module.name}</td> 

                    <td>${module.class}</td> 

                    <td>${module.coefficient}</td> 

                    <td>${module.subjects.map(subject => `${subject.name} (${subject.coefficient})`).join(', ')}</td> 

                    <td> 

                        <button class="text-indigo-600 hover:text-indigo-900 mr-2 edit-module" data-id="${module.id}"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /> 

                            </svg> 

                        </button> 

                        <button class="text-red-600 hover:text-red-900 delete-module" data-id="${module.id}"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /> 

                            </svg> 

                        </button> 

                    </td> 

                `; 

                 

                modulesTable.appendChild(row); 

            }); 

             

            // Add event listeners for edit and delete buttons 

            document.querySelectorAll('.edit-module').forEach(btn => { 

                btn.addEventListener('click', function() { 

                    const moduleId = parseInt(this.getAttribute('data-id')); 

                    // Handle edit module (not implemented in this demo) 

                    alert(`Éditer le module #${moduleId}`); 

                }); 

            }); 

             

            document.querySelectorAll('.delete-module').forEach(btn => { 

                btn.addEventListener('click', function() { 

                    const moduleId = parseInt(this.getAttribute('data-id')); 

                    if (confirm(`Êtes-vous sûr de vouloir supprimer le module #${moduleId} ?`)) { 

                        deleteModule(moduleId); 

                    } 

                }); 

            }); 

             

            // Populate module filter for grades tab 

            const filterModule = document.getElementById('filter-module'); 

            filterModule.innerHTML = '<option value="">Tous les modules</option>'; 

             

            modules.forEach(module => { 

                const option = document.createElement('option'); 

                option.value = module.id; 

                option.textContent = module.name; 

                filterModule.appendChild(option); 

            }); 

        } 

         

        // Populate grades table 

        function populateGradesTable(moduleFilter = '') { 

            const gradesTable = document.getElementById('grades-table'); 

             

            gradesTable.innerHTML = ''; 

             

            let filteredGrades = grades; 

             

            if (moduleFilter) { 

                filteredGrades = grades.filter(grade => grade.moduleId === parseInt(moduleFilter)); 

            } 

             

            filteredGrades.forEach(grade => { 

                const row = document.createElement('tr'); 

                 

                const student = students.find(s => s.id === grade.studentId); 

                const module = modules.find(m => m.id === grade.moduleId); 

                const subject = module ? module.subjects.find(s => s.id === grade.subjectId) : null; 

                 

                row.innerHTML = ` 

                    <td>${grade.id}</td> 

                    <td>${student ? `${student.firstName} ${student.lastName}` : 'Unknown'}</td> 

                    <td>${module ? module.name : 'Unknown'}</td> 

                    <td>${subject ? subject.name : 'Unknown'}</td> 

                    <td>${grade.value}</td> 

                    <td>${grade.comment}</td> 

                    <td> 

                        <button class="text-indigo-600 hover:text-indigo-900 mr-2 edit-grade" data-id="${grade.id}"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /> 

                            </svg> 

                        </button> 

                        <button class="text-red-600 hover:text-red-900 delete-grade" data-id="${grade.id}"> 

                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /> 

                            </svg> 

                        </button> 

                    </td> 

                `; 

                 

                gradesTable.appendChild(row); 

            }); 

             

            // Add event listeners for edit and delete buttons 

            document.querySelectorAll('.edit-grade').forEach(btn => { 

                btn.addEventListener('click', function() { 

                    const gradeId = parseInt(this.getAttribute('data-id')); 

                    // Handle edit grade (not implemented in this demo) 

                    alert(`Éditer la note #${gradeId}`); 

                }); 

            }); 

             

            document.querySelectorAll('.delete-grade').forEach(btn => { 

                btn.addEventListener('click', function() { 

                    const gradeId = parseInt(this.getAttribute('data-id')); 

                    if (confirm(`Êtes-vous sûr de vouloir supprimer la note #${gradeId} ?`)) { 

                        deleteGrade(gradeId); 

                    } 

                }); 

            }); 

             

            // Filter grades by module 

            document.getElementById('filter-module').addEventListener('change', function() { 

                populateGradesTable(this.value); 

            }); 

             

            // Search grades 

            document.getElementById('search-grades').addEventListener('input', function() { 

                const searchValue = this.value.toLowerCase(); 

                const moduleFilter = document.getElementById('filter-module').value; 

                 

                const filteredGrades = grades.filter(grade => { 

                    const student = students.find(s => s.id === grade.studentId); 

                    const studentName = student ? `${student.firstName} ${student.lastName}`.toLowerCase() : ''; 

                     

                    const matchesSearch = studentName.includes(searchValue); 

                    const matchesModule = !moduleFilter || grade.moduleId === parseInt(moduleFilter); 

                     

                    return matchesSearch && matchesModule; 

                }); 

                 

                const gradesTable = document.getElementById('grades-table'); 

                gradesTable.innerHTML = ''; 

                 

                filteredGrades.forEach(grade => { 

                    const row = document.createElement('tr'); 

                     

                    const student = students.find(s => s.id === grade.studentId); 

                    const module = modules.find(m => m.id === grade.moduleId); 

                    const subject = module ? module.subjects.find(s => s.id === grade.subjectId) : null; 

                     

                    row.innerHTML = ` 

                        <td>${grade.id}</td> 

                        <td>${student ? `${student.firstName} ${student.lastName}` : 'Unknown'}</td> 

                        <td>${module ? module.name : 'Unknown'}</td> 

                        <td>${subject ? subject.name : 'Unknown'}</td> 

                        <td>${grade.value}</td> 

                        <td>${grade.comment}</td> 

                        <td> 

                            <button class="text-indigo-600 hover:text-indigo-900 mr-2 edit-grade" data-id="${grade.id}"> 

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /> 

                                </svg> 

                            </button> 

                            <button class="text-red-600 hover:text-red-900 delete-grade" data-id="${grade.id}"> 

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"> 

                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /> 

                                </svg> 

                            </button> 

                        </td> 

                    `; 

                     

                    gradesTable.appendChild(row); 

                }); 

            }); 

        } 

         

        // Initialize grades chart 

        function initGradesChart() { 

            const ctx = document.getElementById('grades-chart').getContext('2d'); 

             

            // Group grades into ranges 

            const ranges = { 

                '0-5': 0, 

                '5-10': 0, 

                '10-12': 0, 

                '12-14': 0, 

                '14-16': 0, 

                '16-20': 0 

            }; 

             

            grades.forEach(grade => { 

                if (grade.value < 5) ranges['0-5']++; 

                else if (grade.value < 10) ranges['5-10']++; 

                else if (grade.value < 12) ranges['10-12']++; 

                else if (grade.value < 14) ranges['12-14']++; 

                else if (grade.value < 16) ranges['14-16']++; 

                else ranges['16-20']++; 

            }); 

             

            const chart = new Chart(ctx, { 

                type: 'bar', 

                data: { 

                    labels: Object.keys(ranges), 

                    datasets: [{ 

                        label: 'Nombre de notes', 

                        data: Object.values(ranges), 

                        backgroundColor: '#7494ec', 

                        borderColor: '#6366f1', 

                        borderWidth: 1 

                    }] 

                }, 

                options: { 

                    responsive: true, 

                    scales: { 

                        y: { 

                            beginAtZero: true, 

                            ticks: { 

                                precision: 0 

                            } 

                        } 

                    } 

                } 

            }); 

        } 

         

        // Populate top students 

        function populateTopStudents() { 

            const topStudentsContainer = document.getElementById('top-students'); 

             

            // Calculate average grades for all students 

            const studentAverages = []; 

             

            students.forEach(student => { 

                const studentGrades = grades.filter(grade => grade.studentId === student.id); 

                 

                if (studentGrades.length > 0) { 

                    const avg = studentGrades.reduce((sum, grade) => sum + grade.value, 0) / studentGrades.length; 

                    studentAverages.push({ 

                        student: student, 

                        average: avg 

                    }); 

                } 

            }); 

             

            // Sort by average grade (descending) 

            studentAverages.sort((a, b) => b.average - a.average); 

             

            // Take top 5 

            const topFive = studentAverages.slice(0, 5); 

             

            topStudentsContainer.innerHTML = ''; 

             

            if (topFive.length === 0) { 

                topStudentsContainer.innerHTML = '<p class="text-gray-500 dark:text-gray-400">Aucune donnée disponible</p>'; 

                return; 

            } 

             

            topFive.forEach((item, index) => { 

                const studentEl = document.createElement('div'); 

                studentEl.className = 'flex items-center'; 

                 

                studentEl.innerHTML = ` 

                    <div class="w-8 h-8 flex items-center justify-center rounded-full bg-indigo-100 text-primary-bg mr-3"> 

                        ${index + 1} 

                    </div> 

                    <div class="flex-grow"> 

                        <p class="text-sm font-medium text-gray-900 dark:text-white">${item.student.firstName} ${item.student.lastName}</p> 

                        <p class="text-xs text-gray-500 dark:text-gray-400">${item.student.class} - ${item.student.major}</p> 

                    </div> 

                    <div class="text-sm font-semibold primary-text">${item.average.toFixed(2)}</div> 

                `; 

                 

                topStudentsContainer.appendChild(studentEl); 

            }); 

        } 

         

        // Add a new student 

        function handleAddStudent(e) { 

            e.preventDefault(); 

             

            const lastName = document.getElementById('student-lastname').value; 

            const firstName = document.getElementById('student-firstname').value; 

            const classValue = document.getElementById('student-class').value; 

            const major = document.getElementById('student-major').value; 

            const username = document.getElementById('student-username').value; 

            const password = document.getElementById('student-password').value; 

             

            // Check if username is already taken 

            if (students.some(s => s.username === username)) { 

                alert("Ce nom d'utilisateur est déjà pris. Veuillez en choisir un autre."); 

                return; 

            } 

             

            // Create a new student 

            const newId = students.length > 0 ? Math.max(...students.map(s => s.id)) + 1 : 1; 

             

            const newStudent = { 

                id: newId, 

                lastName: lastName, 

                firstName: firstName, 

                class: classValue, 

                major: major, 

                username: username, 

                password: password 

            }; 

             

            students.push(newStudent); 

             

            // Reset form and close modal 

            document.getElementById('add-student-form').reset(); 

            addStudentModal.classList.add('hidden'); 

             

            // Update UI 

            updateAdminStats(); 

            populateStudentsTable(document.getElementById('filter-class').value); 

             

            alert("Étudiant ajouté avec succès !"); 

        } 

         

        // Add a new module 

        function handleAddModule(e) { 

            e.preventDefault(); 

             

            const name = document.getElementById('module-name').value; 

            const classValue = document.getElementById('module-class').value; 

            const coefficient = parseInt(document.getElementById('module-coefficient').value); 

             

            // Get subjects 

            const subjectNames = document.getElementsByName('subject-name[]'); 

            const subjectCoefficients = document.getElementsByName('subject-coefficient[]'); 

             

            const subjects = []; 

             

            // Get last subject ID 

            let lastSubjectId = 0; 

            modules.forEach(module => { 

                module.subjects.forEach(subject => { 

                    if (subject.id > lastSubjectId) { 

                        lastSubjectId = subject.id; 

                    } 

                }); 

            }); 

             

            for (let i = 0; i < subjectNames.length; i++) { 

                if (subjectNames[i].value.trim() !== '') { 

                    subjects.push({ 

                        id: lastSubjectId + i + 1, 

                        name: subjectNames[i].value, 

                        coefficient: parseInt(subjectCoefficients[i].value) || 1 

                    }); 

                } 

            } 

             

            // Create a new module 

            const newId = modules.length > 0 ? Math.max(...modules.map(m => m.id)) + 1 : 1; 

             

            const newModule = { 

                id: newId, 

                name: name, 

                class: classValue, 

                coefficient: coefficient, 

                subjects: subjects 

            }; 

             

            modules.push(newModule); 

             

            // Reset form and close modal 

            document.getElementById('add-module-form').reset(); 

            addModuleModal.classList.add('hidden'); 

             

            // Update UI 

            updateAdminStats(); 

            populateModulesTable(); 

             

            alert("Module ajouté avec succès !"); 

        } 

         

        // Add a new subject field 

        function addSubjectField() { 

            const subjectTemplate = document.querySelector('#subjects-container > div').cloneNode(true); 

             

            const inputs = subjectTemplate.querySelectorAll('input'); 

            inputs.forEach(input => input.value = ''); 

             

            const removeBtn = subjectTemplate.querySelector('.remove-subject'); 

            removeBtn.classList.remove('hidden'); 

            removeBtn.addEventListener('click', function() { 

                this.closest('div').remove(); 

            }); 

             

            subjectsContainer.appendChild(subjectTemplate); 

        } 

         

        // Populate student select for grade form 

        function populateGradeStudents() { 

            const gradeStudent = document.getElementById('grade-student'); 

             

            gradeStudent.innerHTML = '<option value="">Sélectionner un étudiant</option>'; 

             

            students.forEach(student => { 

                const option = document.createElement('option'); 

                option.value = student.id; 

                option.textContent = `${student.firstName} ${student.lastName} (${student.class})`; 

                gradeStudent.appendChild(option); 

            }); 

        } 

         

        // Populate module select for grade form 

        function populateGradeModules() { 

            const gradeModule = document.getElementById('grade-module'); 

             

            gradeModule.innerHTML = '<option value="">Sélectionner un module</option>'; 

             

            modules.forEach(module => { 

                const option = document.createElement('option'); 

                option.value = module.id; 

                option.textContent = `${module.name} (${module.class})`; 

                gradeModule.appendChild(option); 

            }); 

        } 

         

        // Populate subject select for grade form based on selected module 

        function populateGradeSubjects(moduleId) { 

            const gradeSubject = document.getElementById('grade-subject'); 

             

            gradeSubject.innerHTML = ''; 

            gradeSubject.disabled = true; 

             

            if (!moduleId) { 

                gradeSubject.innerHTML = '<option value="">Sélectionner d\'abord un module</option>'; 

                return; 

            } 

             

            const module = modules.find(m => m.id === moduleId); 

             

            if (!module) { 

                return; 

            } 

             

            gradeSubject.disabled = false; 

            gradeSubject.innerHTML = '<option value="">Sélectionner une matière</option>'; 

             

            module.subjects.forEach(subject => { 

                const option = document.createElement('option'); 

                option.value = subject.id; 

                option.textContent = `${subject.name} (Coef. ${subject.coefficient})`; 

                gradeSubject.appendChild(option); 

            }); 

        } 

         

        // Add a new grade 

        function handleAddGrade(e) { 

            e.preventDefault(); 

             

            const studentId = parseInt(document.getElementById('grade-student').value); 

            const moduleId = parseInt(document.getElementById('grade-module').value); 

            const subjectId = parseInt(document.getElementById('grade-subject').value); 

            const value = parseFloat(document.getElementById('grade-value').value); 

            const comment = document.getElementById('grade-comment').value; 

             

            // Check if grade already exists 

            const existingGrade = grades.find(g =>  

                g.studentId === studentId &&  

                g.moduleId === moduleId &&  

                g.subjectId === subjectId 

            ); 

             

            if (existingGrade) { 

                if (confirm("Une note existe déjà pour cet étudiant dans cette matière. Voulez-vous la remplacer ?")) { 

                    existingGrade.value = value; 

                    existingGrade.comment = comment; 

                } else { 

                    return; 

                } 

            } else { 

                // Create a new grade 

                const newId = grades.length > 0 ? Math.max(...grades.map(g => g.id)) + 1 : 1; 

                 

                const newGrade = { 

                    id: newId, 

                    studentId: studentId, 

                    moduleId: moduleId, 

                    subjectId: subjectId, 

                    value: value, 

                    comment: comment 

                }; 

                 

                grades.push(newGrade); 

            } 

             

            // Reset form and close modal 

            document.getElementById('add-grade-form').reset(); 

            addGradeModal.classList.add('hidden'); 

             

            // Update UI 

            populateGradesTable(document.getElementById('filter-module').value); 

            initGradesChart(); 

            populateTopStudents(); 

            updateAdminStats(); 

             

            alert("Note ajoutée avec succès !"); 

        } 

         

        // Delete a student 

        function deleteStudent(studentId) { 

            // Delete all grades for this student 

            grades = grades.filter(grade => grade.studentId !== studentId); 

             

            // Delete student 

            students = students.filter(student => student.id !== studentId); 

             

            // Update UI 

            updateAdminStats(); 

            populateStudentsTable(document.getElementById('filter-class').value); 

            populateGradesTable(document.getElementById('filter-module').value); 

            initGradesChart(); 

            populateTopStudents(); 

             

            alert("Étudiant supprimé avec succès !"); 

        } 

         

        // Delete a module 

        function deleteModule(moduleId) { 

            // Delete all grades for this module 

            grades = grades.filter(grade => grade.moduleId !== moduleId); 

             

            // Delete module 

            modules = modules.filter(module => module.id !== moduleId); 

             

            // Update UI 

            updateAdminStats(); 

            populateModulesTable(); 

            populateGradesTable(document.getElementById('filter-module').value); 

            initGradesChart(); 

             

            alert("Module supprimé avec succès !"); 

        } 

         

        // Delete a grade 

        function deleteGrade(gradeId) { 

            // Delete grade 

            grades = grades.filter(grade => grade.id !== gradeId); 

             

            // Update UI 

            populateGradesTable(document.getElementById('filter-module').value); 

            initGradesChart(); 

            populateTopStudents(); 

            updateAdminStats(); 

             

            alert("Note supprimée avec succès !"); 

        } 

         

        // Generate grade reports 

        function handleGenerateReports() { 

            if (students.length === 0) { 

                alert("Aucun étudiant disponible pour générer les relevés !"); 

                return; 

            } 

             

            // Simulate generating reports 

            reportsGenerated += students.length; 

             

            // Update UI 

            updateAdminStats(); 

             

            alert(`${students.length} relevés de notes ont été générés avec succès !`); 

        } 

         

        // Load student data 

        function loadStudentData(studentId) { 

            const student = students.find(s => s.id === studentId); 

             

            if (!student) { 

                return; 

            } 

             

            // Get student's grades 

            const studentGrades = grades.filter(g => g.studentId === studentId); 

             

            // Calculate average grade 

            let totalGrade = 0; 

            let totalCoefficient = 0; 

             

            const moduleGrades = {}; 

            const moduleCoefficients = {}; 

             

            studentGrades.forEach(grade => { 

                const module = modules.find(m => m.id === grade.moduleId); 

                const subject = module ? module.subjects.find(s => s.id === grade.subjectId) : null; 

                 

                if (module && subject) { 

                    if (!moduleGrades[module.id]) { 

                        moduleGrades[module.id] = 0; 

                        moduleCoefficients[module.id] = 0; 

                    } 

                     

                    moduleGrades[module.id] += grade.value * subject.coefficient; 

                    moduleCoefficients[module.id] += subject.coefficient; 

                } 

            }); 

             

            // Calculate module averages 

            const moduleAverages = {}; 

             

            for (const moduleId in moduleGrades) { 

                if (moduleCoefficients[moduleId] > 0) { 

                    moduleAverages[moduleId] = moduleGrades[moduleId] / moduleCoefficients[moduleId]; 

                     

                    const module = modules.find(m => m.id === parseInt(moduleId)); 

                     

                    if (module) { 

                        totalGrade += moduleAverages[moduleId] * module.coefficient; 

                        totalCoefficient += module.coefficient; 

                    } 

                } 

            } 

             

            const averageGrade = totalCoefficient > 0 ? totalGrade / totalCoefficient : 0; 

             

            // Update student average 

            document.getElementById('student-average').textContent = `${averageGrade.toFixed(2)}/20`; 

            document.getElementById('average-bar').style.width = `${(averageGrade / 20) * 100}%`; 

             

            // Set average comment 

            let comment = ''; 

            if (averageGrade >= 16) comment = 'Excellent !'; 

            else if (averageGrade >= 14) comment = 'Très bien !'; 

            else if (averageGrade >= 12) comment = 'Bien !'; 

            else if (averageGrade >= 10) comment = 'Assez bien !'; 

            else if (averageGrade >= 8) comment = 'Des efforts à fournir.'; 

            else comment = 'Résultats insuffisants.'; 

             

            document.getElementById('average-comment').textContent = comment; 

             

            // Populate student modules and grades 

            const modulesContainer = document.getElementById('student-modules'); 

            modulesContainer.innerHTML = ''; 

             

            // Get student class modules 

            const classModules = modules.filter(m => m.class === student.class); 

             

            classModules.forEach(module => { 

                const moduleElement = document.createElement('div'); 

                moduleElement.className = 'mb-6'; 

                 

                const moduleAverage = moduleAverages[module.id] || 0; 

                 

                moduleElement.innerHTML = ` 

                    <div class="flex justify-between items-center mb-2"> 

                        <h4 class="font-semibold text-gray-800 dark:text-white">${module.name}</h4> 

                        <span class="text-sm ${moduleAverage >= 10 ? 'text-green-600' : 'text-red-600'}">${moduleAverage.toFixed(2)}/20</span> 

                    </div> 

                    <div class="overflow-x-auto"> 

                        <table class="min-w-full"> 

                            <thead> 

                                <tr> 

                                    <th class="text-left">Matière</th> 

                                    <th class="text-left">Coefficient</th> 

                                    <th class="text-left">Note</th> 

                                    <th class="text-left">Appréciation</th> 

                                </tr> 

                            </thead> 

                            <tbody id="module-${module.id}-grades"> 

                                <!-- Grades will be loaded here --> 

                            </tbody> 

                        </table> 

                    </div> 

                `; 

                 

                modulesContainer.appendChild(moduleElement); 

                 

                // Populate module grades 

                const moduleGradesTable = document.getElementById(`module-${module.id}-grades`); 

                 

                module.subjects.forEach(subject => { 

                    const grade = studentGrades.find(g => g.subjectId === subject.id); 

                     

                    const row = document.createElement('tr'); 

                     

                    row.innerHTML = ` 

                        <td>${subject.name}</td> 

                        <td>${subject.coefficient}</td> 

                        <td class="${grade ? (grade.value >= 10 ? 'text-green-600' : 'text-red-600') : 'text-gray-400'}">${grade ? grade.value : 'N/A'}</td> 

                        <td>${grade ? grade.comment : '-'}</td> 

                    `; 

                     

                    moduleGradesTable.appendChild(row); 

                }); 

            }); 

             

            // Calculate ranking 

            const classStudents = students.filter(s => s.class === student.class); 

            const classStudentIds = classStudents.map(s => s.id); 

             

            // Get all grades for students in the same class 

            const classGrades = grades.filter(g => classStudentIds.includes(g.studentId)); 

             

            // Calculate average grade for each student 

            const studentAverages = []; 

             

            classStudents.forEach(s => { 

                const studentGrades = classGrades.filter(g => g.studentId === s.id); 

                 

                let totalGrade = 0; 

                let totalCoefficient = 0; 

                 

                const moduleGrades = {}; 

                const moduleCoefficients = {}; 

                 

                studentGrades.forEach(grade => { 

                    const module = modules.find(m => m.id === grade.moduleId); 

                    const subject = module ? module.subjects.find(s => s.id === grade.subjectId) : null; 

                     

                    if (module && subject) { 

                        if (!moduleGrades[module.id]) { 

                            moduleGrades[module.id] = 0; 

                            moduleCoefficients[module.id] = 0; 

                        } 

                         

                        moduleGrades[module.id] += grade.value * subject.coefficient; 

                        moduleCoefficients[module.id] += subject.coefficient; 

                    } 

                }); 

                 

                // Calculate module averages 

                const moduleAverages = {}; 

                 

                for (const moduleId in moduleGrades) { 

                    if (moduleCoefficients[moduleId] > 0) { 

                        moduleAverages[moduleId] = moduleGrades[moduleId] / moduleCoefficients[moduleId]; 

                         

                        const module = modules.find(m => m.id === parseInt(moduleId)); 

                         

                        if (module) { 

                            totalGrade += moduleAverages[moduleId] * module.coefficient; 

                            totalCoefficient += module.coefficient; 

                        } 

                    } 

                } 

                 

                const average = totalCoefficient > 0 ? totalGrade / totalCoefficient : 0; 

                 

                studentAverages.push({ 

                    studentId: s.id, 

                    average: average, 

                    moduleAverages: moduleAverages 

                }); 

            }); 

             

            // Sort by average grade (descending) 

            studentAverages.sort((a, b) => b.average - a.average); 

             

            // Find student rank 

            const studentRank = studentAverages.findIndex(s => s.studentId === studentId) + 1; 

             

            document.getElementById('student-rank').textContent = studentRank > 0 ? studentRank : '-'; 

            document.getElementById('total-class-students').textContent = classStudents.length; 

             

            // Calculate module rankings 

            const rankByModule = document.getElementById('rank-by-module'); 

            rankByModule.innerHTML = ''; 

             

            classModules.forEach(module => { 

                // Sort students by module average 

                const moduleRanking = studentAverages 

                    .filter(s => s.moduleAverages[module.id]) 

                    .sort((a, b) => b.moduleAverages[module.id] - a.moduleAverages[module.id]); 

                 

                // Find student rank in this module 

                const moduleRank = moduleRanking.findIndex(s => s.studentId === studentId) + 1; 

                const totalRanked = moduleRanking.length; 

                 

                const moduleRankEl = document.createElement('div'); 

                moduleRankEl.className = 'flex justify-between'; 

                 

                moduleRankEl.innerHTML = ` 

                    <span class="text-sm text-gray-700 dark:text-gray-300">${module.name}</span> 

                    <span class="text-sm font-medium primary-text">${moduleRank > 0 ? moduleRank : '-'}/${totalRanked}</span> 

                `; 

                 

                rankByModule.appendChild(moduleRankEl); 

            }); 

             

            // Load student aspirations 

            const studentAspirations = aspirations.filter(a => a.studentId === studentId); 

            const aspirationsHistory = document.getElementById('aspirations-history'); 

             

            aspirationsHistory.innerHTML = ''; 

             

            if (studentAspirations.length === 0) { 

                const emptyEl = document.createElement('p'); 

                emptyEl.className = 'text-gray-500 dark:text-gray-400 text-sm'; 

                emptyEl.textContent = "Vous n'avez pas encore défini vos aspirations."; 

                aspirationsHistory.appendChild(emptyEl); 

            } else { 

                // Sort by date (newest first) 

                studentAspirations.sort((a, b) => new Date(b.date) - new Date(a.date)); 

                 

                studentAspirations.forEach(aspiration => { 

                    const aspirationEl = document.createElement('div'); 

                    aspirationEl.className = 'p-3 bg-gray-50 dark:bg-gray-700 rounded'; 

                     

                    aspirationEl.innerHTML = ` 

                        <div class="flex justify-between mb-1"> 

                            <h5 class="text-sm font-medium text-gray-900 dark:text-white">Aspiration</h5> 

                            <span class="text-xs text-gray-500 dark:text-gray-400">${formatDate(aspiration.date)}</span> 

                        </div> 

                        <p class="text-sm text-gray-700 dark:text-gray-300">${aspiration.text}</p> 

                    `; 

                     

                    aspirationsHistory.appendChild(aspirationEl); 

                }); 

                 

                // Set the current aspiration 

                document.getElementById('aspiration-text').value = studentAspirations[0].text; 

            } 

        } 

         

        // Save student aspirations 

        function handleSaveAspirations() { 

            if (!currentUser || currentUser.role !== 'student') { 

                return; 

            } 

             

            const aspirationText = document.getElementById('aspiration-text').value.trim(); 

             

            if (!aspirationText) { 

                alert("Veuillez entrer vos aspirations avant de sauvegarder."); 

                return; 

            } 

             

            // Create a new aspiration 

            const newId = aspirations.length > 0 ? Math.max(...aspirations.map(a => a.id)) + 1 : 1; 

            const today = new Date().toISOString().split('T')[0]; 

             

            const newAspiration = { 

                id: newId, 

                studentId: currentUser.id, 

                text: aspirationText, 

                date: today 

            }; 

             

            aspirations.push(newAspiration); 

             

            // Reload student data 

            loadStudentData(currentUser.id); 

             

            alert("Vos aspirations ont été enregistrées avec succès !"); 

        } 

         

        // Format date to DD/MM/YYYY 

        function formatDate(dateString) { 

            const date = new Date(dateString); 

            return `${date.getDate().toString().padStart(2, '0')}/${(date.getMonth() + 1).toString().padStart(2, '0')}/${date.getFullYear()}`; 

        } 

         

        // Initialize the application 

        initApp(); 

    </script> 

</body> 

</html> 