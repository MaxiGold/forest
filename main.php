<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forest Analytics - Haute-Matsiatra Dashboard</title>

    <!-- Fonts & Icons -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- TailwindCSS -->
    <link rel="stylesheet" href="css/tailwind.css">


    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

    <!-- Excel processing -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <!-- PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    <!-- Leaflet -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- TailwindCSS CDN-->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#FBBF24', // Jaune or (bannière, diamant)
                        forest: {
                            50: '#f0fdf4',
                            500: '#16A34A', // Vert clair
                            600: '#15803D', // Vert foncé
                            700: '#14532D'  // Vert plus sombre
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="hold-transition sidebar-mini layout-fixed bg-gray-50 dark:bg-gray-900">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light dark:bg-gray-800 dark:border-gray-700">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars text-gray-600 dark:text-gray-300"></i>
                    </a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <button id="darkModeToggle"
                        class="btn btn-outline-secondary hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:inline"></i>
                    </button>
                </li>
                <li class="nav-item dropdown">
                    <button class="btn bg-primary text-white hover:bg-primary/80 ml-2 transition-colors dropdown-toggle"
                        type="button" id="profileDropdown" data-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <i class="fas fa-user mr-1"></i>
                        Profil
                    </button>

                    <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" aria-labelledby="profileDropdown">
                        <div class="dropdown-header bg-gray-50 dark:bg-gray-700 px-4 py-3 border-b">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center mr-3"
                                    style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 font-weight-bold text-gray-800 dark:text-white">Max Rambao</h6>
                                    <small class="text-gray-600 dark:text-gray-400">max.rambao@gmail.com</small>
                                </div>
                            </div>
                        </div>

                        <a class="dropdown-item py-2 px-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                            href="profil.php" style="color: inherit; text-decoration: none;">
                            <i class="fas fa-user-edit mr-2 text-gray-500"></i>
                            <span class="text-gray-700 dark:text-gray-300">Mon profil</span>
                        </a>
                        <a class="dropdown-item py-2 px-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                            href="profil.php#parametres" style="color: inherit; text-decoration: none;">
                            <i class="fas fa-cog mr-2 text-gray-500"></i>
                            <span class="text-gray-700 dark:text-gray-300">Paramètres</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item py-2 px-4 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors"
                            href="index.php" id="logoutBtn" style="color: inherit; text-decoration: none;">
                            <i class="fas fa-sign-out-alt mr-2 text-red-500"></i>
                            <span class="text-red-600 dark:text-red-400">Se déconnecter</span>
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="#" class="brand-link hover:bg-gray-700 transition-colors">
                <img src="https://upload.wikimedia.org/wikipedia/commons/4/49/Logo_Haute_Matsiatra.png"
                    alt="Forest Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">Forest RHM</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <li class="nav-item">
                            <a href="#" class="nav-link active hover:bg-gray-600 transition-colors"
                                data-section="dashboard">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link hover:bg-gray-600 transition-colors" data-section="analysis">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>Analyses</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link hover:bg-gray-600 transition-colors" data-section="maps">
                                <i class="nav-icon fas fa-map"></i>
                                <p>Cartes</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link hover:bg-gray-600 transition-colors" data-section="predictions">
                                <i class="nav-icon fas fa-magic"></i>
                                <p>Prédictions</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link hover:bg-gray-600 transition-colors" data-section="reports">
                                <i class="nav-icon fas fa-file-pdf"></i>
                                <p>Rapports</p>
                            </a>
                        </li>
                    </ul>
                </nav>

                <!-- Data Status -->
                <div class="mt-3 px-3">
                    <div class="info-box bg-success hover:shadow-lg transition-shadow">
                        <span class="info-box-icon"><i class="fas fa-database"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Données</span>
                            <span id="dataStatus" class="info-box-number text-sm">Non chargées</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper dark:bg-gray-900">
            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 id="pageTitle" class="m-0 text-2xl font-bold text-gray-800 dark:text-white">Dashboard
                            </h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right bg-transparent">
                                <li class="breadcrumb-item"><a href="#"
                                        class="text-primary hover:text-primary/80">Accueil</a></li>
                                <li class="breadcrumb-item active text-gray-600 dark:text-gray-400">Dashboard</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <!-- Dashboard Section -->
                    <div id="dashboard-section" class="fade-in">
                        <!-- Data Source (DB) -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="card border-0 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                    <div
                                        class="card-header bg-gradient-to-r from-primary to-green-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-database mr-2"></i>
                                            Source de données : Base PostgreSQL/PostGIS
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-center">
                                            <div class="text-sm">
                                                <div class="font-semibold">Séries temporelles</div>
                                                <div class="text-gray-500">/forest</div>
                                            </div>
                                            <div class="text-sm">
                                                <div class="font-semibold">Communes (GeoJSON)</div>
                                                <div class="text-gray-500">/communes</div>
                                            </div>
                                            <div class="flex gap-2">
                                                <button id="btnRefreshDB"
                                                    class="btn bg-primary text-white hover:bg-primary/80">
                                                    <i class="fas fa-sync-alt mr-1"></i> Recharger depuis la BD
                                                </button>
                                                <span id="dbStatus"
                                                    class="inline-flex items-center px-3 py-2 rounded-lg text-sm bg-gray-100 dark:bg-gray-800">
                                                    <i class="fas fa-info-circle mr-2"></i> En attente…
                                                </span>
                                            </div>
                                        </div>
                                        <div id="uploadStatus" class="mt-4 hidden"></div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Info boxes -->
                        <div id="metricsCards" class="row hidden">
                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <div
                                    class="info-box bg-primary-gradient hover:scale-105 transition-transform duration-200">
                                    <span class="info-box-icon bg-primary-gradient elevation-1">
                                        <i class="fas fa-tree"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text text-sm">Surface Actuelle</span>
                                        <span id="totalArea" class="info-box-number text-lg font-bold">0 ha</span>
                                        <div class="progress">
                                            <div class="progress-bar bg-white/30" style="width: 100%"></div>
                                        </div>
                                        <span class="progress-description text-xs">Couverture forestière</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <div
                                    class="info-box bg-danger-gradient hover:scale-105 transition-transform duration-200">
                                    <span class="info-box-icon bg-danger-gradient elevation-1">
                                        <i class="fas fa-percent"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text text-sm">Perte Totale</span>
                                        <span id="avgLoss" class="info-box-number text-lg font-bold">0%</span>
                                        <div class="progress">
                                            <div class="progress-bar bg-white/30" style="width: 70%"></div>
                                        </div>
                                        <span class="progress-description text-xs">Depuis le début</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <div
                                    class="info-box bg-primary-gradient hover:scale-105 transition-transform duration-200">
                                    <span class="info-box-icon bg-primary-gradient elevation-1">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text text-sm">Période Analysée</span>
                                        <span id="dataPeriod" class="info-box-number text-lg font-bold">-</span>
                                        <div class="progress">
                                            <div class="progress-bar bg-white/30" style="width: 50%"></div>
                                        </div>
                                        <span class="progress-description text-xs">Années de données</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <div
                                    class="info-box bg-success-gradient hover:scale-105 transition-transform duration-200">
                                    <span class="info-box-icon bg-success-gradient elevation-1">
                                        <i class="fas fa-seedling"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text text-sm">Prédiction 2025</span>
                                        <span id="prediction2025" class="info-box-number text-lg font-bold">0 ha</span>
                                        <div class="progress">
                                            <div class="progress-bar bg-white/30" style="width: 85%"></div>
                                        </div>
                                        <span class="progress-description text-xs">Tendance future</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Charts Row -->
                        <div id="mainChart" class="row hidden">
                            <div class="col-lg-8 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div class="card-header bg-white dark:bg-gray-800 border-b">
                                        <h3 class="card-title text-lg font-semibold text-gray-800 dark:text-white">
                                            <i class="fas fa-chart-area mr-2 text-forest-500"></i>
                                            Évolution de la Couverture Forestière
                                        </h3>
                                        <div class="card-tools">
                                            <button type="button"
                                                class="btn btn-tool hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full"
                                                data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="chart-container">
                                            <canvas id="timeSeriesChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-12 mb-3">
                                <div class="card world-map border-0 shadow-lg">
                                    <div class="card-header border-0">
                                        <h3 class="card-title text-lg font-semibold">
                                            <i class="fas fa-map-marked-alt mr-2"></i>
                                            Localisation
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="text-center mb-6">
                                            <div class="mb-4">
                                                <i class="fas fa-map-marker-alt text-5xl opacity-80"></i>
                                            </div>
                                            <h5 class="text-xl font-bold mb-2">Haute-Matsiatra</h5>
                                            <p class="opacity-80">Madagascar</p>
                                        </div>
                                        <div class="grid grid-cols-3 gap-2">
                                            <div class="bg-white/20 rounded-lg p-3 text-center backdrop-blur-sm">
                                                <h4 id="regionVisitors" class="text-xl font-bold">-</h4>
                                                <p class="text-xs opacity-80">Zones</p>
                                            </div>
                                            <div class="bg-white/20 rounded-lg p-3 text-center backdrop-blur-sm">
                                                <h4 id="regionOnline" class="text-xl font-bold">-</h4>
                                                <p class="text-xs opacity-80">Analysées</p>
                                            </div>
                                            <div class="bg-white/20 rounded-lg p-3 text-center backdrop-blur-sm">
                                                <h4 id="regionSales" class="text-xl font-bold">-</h4>
                                                <p class="text-xs opacity-80">Années</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Analysis Section -->
                    <div id="analysis-section" class="hidden fade-in">
                        <div class="row">
                            <!-- Filters Card -->
                            <div class="col-lg-6 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-yellow-500 to-yellow-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-filter mr-2"></i>
                                            Filtres d'Analyse
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="space-y-4">
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    Période d'analyse
                                                </label>
                                                <div class="grid grid-cols-2 gap-3">
                                                    <input type="number" id="startYear"
                                                        class="form-control text-base border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                                        placeholder="Année début">
                                                    <input type="number" id="endYear"
                                                        class="form-control text-base border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                                                        placeholder="Année fin">
                                                </div>
                                            </div>

                                            <button id="applyFilters"
                                                class="w-full btn bg-primary text-white hover:bg-primary/80 py-3 rounded-lg font-medium transition-colors">
                                                <i class="fas fa-search mr-2"></i>
                                                Appliquer les filtres
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Statistics Card -->
                            <div class="col-lg-6 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-green-500 to-green-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-calculator mr-2"></i>
                                            Statistiques Avancées
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="space-y-3">
                                            <div
                                                class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                                                <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Taux
                                                    de déforestation annuel:</span>
                                                <span id="deforestationRate"
                                                    class="font-semibold text-red-600 dark:text-red-400">-</span>
                                            </div>
                                            <div
                                                class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                                                <span
                                                    class="text-sm font-medium text-gray-600 dark:text-gray-400">Surface
                                                    perdue totale:</span>
                                                <span id="totalLoss"
                                                    class="font-semibold text-orange-600 dark:text-orange-400">-</span>
                                            </div>
                                            <div
                                                class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-600">
                                                <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Année
                                                    de perte maximale:</span>
                                                <span id="maxLossYear"
                                                    class="font-semibold text-purple-600 dark:text-purple-400">-</span>
                                            </div>
                                            <div class="flex justify-between items-center py-2">
                                                <span
                                                    class="text-sm font-medium text-gray-600 dark:text-gray-400">Tendance:</span>
                                                <span id="trend"
                                                    class="font-semibold text-green-600 dark:text-green-400">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Advanced Charts Row -->
                        <div class="row">
                            <div class="col-lg-6 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-orange-500 to-orange-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-chart-bar mr-2"></i>
                                            Taux de Déforestation Annuel
                                        </h3>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="chart-container">
                                            <canvas id="deforestationChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-yellow-500 to-orange-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-crystal-ball mr-2"></i>
                                            Prédictions Futures
                                        </h3>
                                    </div>
                                    <div class="card-body p-4">
                                        <div class="chart-container">
                                            <canvas id="predictionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Maps Section - VERSION AVANCÉE AVEC GRAPHIQUE DE COMMUNE -->
                    <div id="maps-section" class="hidden fade-in">
                        <div class="row">
                            <!-- Colonne gauche (panneaux de contrôle) -->
                            <div class="col-lg-4 col-12 mb-3">

                                <!-- Limites Administratives -->
                                <div class="card border-0 shadow-lg mb-3">
                                    <div
                                        class="card-header bg-gradient-to-r from-emerald-500 to-emerald-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-map-marked-alt mr-2"></i>
                                            Limites Administratives
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="space-y-4">
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    <i class="fas fa-globe-africa text-emerald-500 mr-1"></i>
                                                    Limites administratives (depuis la BD)
                                                </label>
                                                <button id="btnLoadCommunes"
                                                    class="w-full btn bg-emerald-500 text-white hover:bg-emerald-600 py-3 rounded-lg font-medium transition-colors">
                                                    <i class="fas fa-download mr-2"></i>
                                                    Charger depuis /communes
                                                </button>
                                                <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                                    Communes de Haute-Matsiatra via PostGIS
                                                </div>
                                            </div>

                                            <!-- Status après chargement -->
                                            <div id="geoJsonStatus" class="hidden p-3 rounded-lg">
                                                <div class="flex items-center text-sm">
                                                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                                    <span>Limites administratives chargées</span>
                                                </div>
                                                <div id="adminInfo"
                                                    class="mt-2 text-xs text-gray-600 dark:text-gray-400"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <!-- Contrôles de comparaison temporelle -->
                                <div class="card border-0 shadow-lg mb-3">
                                    <div
                                        class="card-header bg-gradient-to-r from-green-500 to-green-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-calendar-alt mr-2"></i>
                                            Comparaison Temporelle
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="space-y-4">
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    <i class="fas fa-play text-green-500 mr-1"></i>
                                                    Année de début
                                                </label>
                                                <select id="mapStartYear"
                                                    class="form-control text-base border-gray-300 rounded-lg focus:ring-primary focus:border-primary w-full">
                                                    <option value="">Sélectionnez une année</option>
                                                </select>
                                            </div>

                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    <i class="fas fa-stop text-red-500 mr-1"></i>
                                                    Année de fin
                                                </label>
                                                <select id="mapEndYear"
                                                    class="form-control text-base border-gray-300 rounded-lg focus:ring-primary focus:border-primary w-full">
                                                    <option value="">Sélectionnez une année</option>
                                                </select>
                                            </div>

                                            <button id="compareYears"
                                                class="w-full btn bg-warning-gradient text-white hover:bg-primary/80 py-3 rounded-lg font-medium transition-colors"
                                                disabled>
                                                <i class="fas fa-exchange-alt mr-2"></i>
                                                <p style="color: white;">Comparer les périodes</p>
                                            </button>

                                            <div id="comparisonAlert" class="hidden p-4 rounded-lg border">
                                                <div class="flex items-center">
                                                    <i class="fas fa-info-circle mr-2"></i>
                                                    <span class="text-sm">Sélectionnez deux années pour voir la
                                                        comparaison</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Légende et statistiques -->
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-green-500 to-yellow-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-chart-pie mr-2"></i>
                                            Résumé de Comparaison
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div id="mapLegend" class="space-y-3">
                                            <div class="flex items-center">
                                                <div class="w-4 h-4 bg-red-500 rounded-full mr-3"></div>
                                                <span class="text-sm text-gray-700 dark:text-gray-300">Zones de perte
                                                    forestière</span>
                                            </div>
                                            <div class="flex items-center">
                                                <div class="w-4 h-4 bg-blue-500 rounded-full mr-3"></div>
                                                <span class="text-sm text-gray-700 dark:text-gray-300">Zones de gain
                                                    forestier</span>
                                            </div>
                                            <div class="flex items-center">
                                                <div class="w-4 h-4 bg-gray-500 rounded-full mr-3"></div>
                                                <span class="text-sm text-gray-700 dark:text-gray-300">Zones
                                                    stables</span>
                                            </div>
                                        </div>

                                        <div id="comparisonStats" class="mt-6 space-y-3 hidden">
                                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                                <div
                                                    class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                                    Période analysée</div>
                                                <div id="periodText"
                                                    class="text-lg font-semibold text-gray-900 dark:text-white">-</div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                <div
                                                    class="p-3 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800">
                                                    <div
                                                        class="text-xs text-red-600 dark:text-red-400 uppercase tracking-wide">
                                                        Pertes</div>
                                                    <div id="lossCount"
                                                        class="text-lg font-bold text-red-700 dark:text-red-300">0</div>
                                                    <div id="lossPercent"
                                                        class="text-xs text-red-600 dark:text-red-400">0%
                                                    </div>
                                                </div>
                                                <div
                                                    class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                                                    <div
                                                        class="text-xs text-blue-600 dark:text-blue-400 uppercase tracking-wide">
                                                        Gains</div>
                                                    <div id="gainCount"
                                                        class="text-lg font-bold text-blue-700 dark:text-blue-300">0
                                                    </div>
                                                    <div id="gainPercent"
                                                        class="text-xs text-blue-600 dark:text-blue-400">
                                                        0%</div>
                                                </div>
                                            </div>
                                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                                <div
                                                    class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">
                                                    Changement net</div>
                                                <div id="netChange" class="text-lg font-semibold">-</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Carte principale avec graphique de commune -->
                            <div class="col-lg-8 col-12 mb-3">

                                <!-- Carte principale -->
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-green-500 to-green-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-map mr-2"></i>
                                            Carte de la Région Haute-Matsiatra
                                        </h3>
                                        <div class="card-tools">
                                            <button id="resetMapView"
                                                class="btn btn-sm bg-white/20 text-white hover:bg-white/30 rounded-lg transition-colors">
                                                <i class="fas fa-undo mr-1"></i>
                                                Réinitialiser
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-2">
                                        <div id="mapStatus"
                                            class="mb-2 px-4 py-2 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg text-sm text-blue-700 dark:text-blue-300">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Sélectionnez deux années pour comparer l'évolution forestière
                                        </div>
                                        <div id="map" class="map-container rounded-xl overflow-hidden shadow-lg"
                                            style="height: 400px;"></div>
                                    </div>
                                </div>


                                <!-- 📊 GRAPHIQUE DE LA COMMUNE SÉLECTIONNÉE -->
                                <div id="communeChartCard" class="card border-0 shadow-lg mt-3">
                                    <div
                                        class="card-header bg-gradient-to-r from-green-500 to-green-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-chart-line mr-2"></i>
                                            <span id="selectedCommuneName">Évolution Forestière - Commune</span>
                                        </h3>
                                        <div class="card-tools">
                                            <button id="exportCommunePDF"
                                                class="btn btn-sm bg-white/20 text-white hover:bg-white/30 rounded-lg transition-colors mr-2">
                                                <i class="fas fa-file-pdf mr-1"></i>
                                                Export PDF
                                            </button>
                                            <button id="closeCommuneChart"
                                                class="btn btn-sm bg-white/20 text-white hover:bg-white/30 rounded-lg transition-colors">
                                                <i class="fas fa-times mr-1"></i>
                                                Fermer
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <!-- Statistiques rapides de la commune -->
                                        <div class="row mb-4">
                                            <div class="col-md-3 col-6 mb-2">
                                                <div class="text-center p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                                    <div
                                                        class="text-xs text-blue-600 dark:text-blue-400 uppercase tracking-wide font-semibold">
                                                        Surface Initiale</div>
                                                    <div id="communeInitialArea"
                                                        class="text-lg font-bold text-blue-700 dark:text-blue-300 mt-1">
                                                        -</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6 mb-2">
                                                <div
                                                    class="text-center p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                                    <div
                                                        class="text-xs text-green-600 dark:text-green-400 uppercase tracking-wide font-semibold">
                                                        Surface Finale</div>
                                                    <div id="communeFinalArea"
                                                        class="text-lg font-bold text-green-700 dark:text-green-300 mt-1">
                                                        -</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6 mb-2">
                                                <div class="text-center p-3 bg-red-50 dark:bg-red-900/20 rounded-lg">
                                                    <div
                                                        class="text-xs text-red-600 dark:text-red-400 uppercase tracking-wide font-semibold">
                                                        Changement</div>
                                                    <div id="communeChange"
                                                        class="text-lg font-bold text-red-700 dark:text-red-300 mt-1">-
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6 mb-2">
                                                <div
                                                    class="text-center p-3 bg-orange-50 dark:bg-orange-900/20 rounded-lg">
                                                    <div
                                                        class="text-xs text-orange-600 dark:text-orange-400 uppercase tracking-wide font-semibold">
                                                        Tendance</div>
                                                    <div id="communeTrend"
                                                        class="text-lg font-bold text-purple-700 dark:text-purple-300 mt-1">
                                                        -</div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Graphique de la commune -->
                                        <div style="height: 320px;">
                                            <canvas id="communeChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Predictions Section -->
                    <div id="predictions-section" class="hidden fade-in">
                        <div class="row">
                            <!-- Configuration Panel -->
                            <div class="col-lg-4 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-orange-500 to-yellow-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-cogs mr-2"></i>
                                            Configuration des Prédictions
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="space-y-4">
                                            <!-- Horizon temporel -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    <i class="fas fa-calendar-alt text-purple-500 mr-1"></i>
                                                    Horizon de prédiction
                                                </label>
                                                <select id="predictionHorizon"
                                                    class="form-control text-base border-gray-300 rounded-lg focus:ring-primary focus:border-primary w-full">
                                                    <option value="5">5 ans</option>
                                                    <option value="10" selected>10 ans</option>
                                                    <option value="15">15 ans</option>
                                                    <option value="20">20 ans</option>
                                                </select>
                                            </div>

                                            <!-- Modèle de prédiction -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    <i class="fas fa-brain text-purple-500 mr-1"></i>
                                                    Modèle de prédiction
                                                </label>
                                                <select id="predictionModel"
                                                    class="form-control text-base border-gray-300 rounded-lg focus:ring-primary focus:border-primary w-full">
                                                    <option value="linear">Régression linéaire</option>
                                                    <option value="polynomial" selected>Régression polynomiale</option>
                                                    <option value="exponential">Modèle exponentiel</option>
                                                    <option value="arima">ARIMA (Avancé)</option>
                                                </select>
                                            </div>

                                            <!-- Scénarios -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    <i class="fas fa-route text-purple-500 mr-1"></i>
                                                    Scénarios d'évolution
                                                </label>
                                                <div class="space-y-2">
                                                    <label class="flex items-center">
                                                        <input type="checkbox" id="scenarioBaseline" checked
                                                            class="rounded text-purple-600 mr-2">
                                                        <span class="text-sm">Tendance actuelle</span>
                                                    </label>
                                                    <label class="flex items-center">
                                                        <input type="checkbox" id="scenarioOptimistic"
                                                            class="rounded text-green-600 mr-2">
                                                        <span class="text-sm">Scénario optimiste (+conservation)</span>
                                                    </label>
                                                    <label class="flex items-center">
                                                        <input type="checkbox" id="scenarioPessimistic"
                                                            class="rounded text-red-600 mr-2">
                                                        <span class="text-sm">Scénario pessimiste
                                                            (+déforestation)</span>
                                                    </label>
                                                </div>
                                            </div>

                                            <button id="generatePredictions"
                                                class="w-full btn bg-orange-600 text-white hover:bg-yellow-700 py-3 rounded-lg font-medium transition-colors">
                                                <i class="fas fa-magic mr-2"></i>
                                                Générer les prédictions
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Facteurs d'influence -->
                                <div class="card border-0 shadow-lg mt-3">
                                    <div
                                        class="card-header bg-gradient-to-r from-orange-500 to-orange-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-sliders-h mr-2"></i>
                                            Facteurs d'Influence
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="space-y-4">
                                            <!-- Impact de la reforestation -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    🌱 Impact reforestation: <span id="reforestationValue">0%</span>
                                                </label>
                                                <input type="range" id="reforestationSlider" min="-50" max="50"
                                                    value="0" class="w-full">
                                            </div>

                                            <!-- Protection des aires -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    🛡️ Aires protégées: <span id="protectionValue">0%</span>
                                                </label>
                                                <input type="range" id="protectionSlider" min="-30" max="30" value="0"
                                                    class="w-full">
                                            </div>

                                            <!-- Pression démographique -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    👥 Pression démographique: <span id="demographicValue">0%</span>
                                                </label>
                                                <input type="range" id="demographicSlider" min="-20" max="40" value="0"
                                                    class="w-full">
                                            </div>

                                            <!-- Changement climatique -->
                                            <div>
                                                <label
                                                    class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                    🌡️ Changement climatique: <span id="climateValue">0%</span>
                                                </label>
                                                <input type="range" id="climateSlider" min="-25" max="15" value="0"
                                                    class="w-full">
                                            </div>

                                            <button id="resetFactors"
                                                class="w-full btn bg-gray-500 text-white hover:bg-gray-600 py-2 rounded-lg font-medium transition-colors">
                                                <i class="fas fa-undo mr-2"></i>
                                                Réinitialiser
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Main Prediction Chart -->
                            <div class="col-lg-8 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-yellow-500 to-yellow-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-chart-line mr-2"></i>
                                            Prédictions Forestières - Scénarios Multiples
                                        </h3>
                                        <div class="card-tools">
                                            <button id="exportPredictionPDF"
                                                class="btn btn-sm bg-white/20 text-white hover:bg-white/30 rounded-lg transition-colors">
                                                <i class="fas fa-file-pdf mr-1"></i>
                                                Export PDF
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <div style="height: 400px;">
                                            <canvas id="mainPredictionChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Statistics and Analysis Row -->
                        <div class="row">
                            <!-- Key Metrics -->
                            <div class="col-lg-6 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-green-500 to-orange-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-tachometer-alt mr-2"></i>
                                            Métriques Clés
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div
                                                class="text-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-lg">
                                                <div class="text-2xl font-bold text-blue-600 dark:text-blue-400"
                                                    id="prediction2030">-</div>
                                                <div class="text-sm text-gray-600 dark:text-gray-400">Surface 2030</div>
                                            </div>
                                            <div
                                                class="text-center p-4 bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 rounded-lg">
                                                <div class="text-2xl font-bold text-green-600 dark:text-green-400"
                                                    id="prediction2035">-</div>
                                                <div class="text-sm text-gray-600 dark:text-gray-400">Surface 2035</div>
                                            </div>
                                            <div
                                                class="text-center p-4 bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900/20 dark:to-yellow-800/20 rounded-lg">
                                                <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400"
                                                    id="criticalYear">-</div>
                                                <div class="text-sm text-gray-600 dark:text-gray-400">Année critique
                                                </div>
                                            </div>
                                            <div
                                                class="text-center p-4 bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 rounded-lg">
                                                <div class="text-2xl font-bold text-red-600 dark:text-red-400"
                                                    id="averageLossRate">-</div>
                                                <div class="text-sm text-gray-600 dark:text-gray-400">Perte annuelle
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Confidence Intervals -->
                            <div class="col-lg-6 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-teal-500 to-teal-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-chart-area mr-2"></i>
                                            Intervalles de Confiance
                                        </h3>
                                    </div>
                                    <div class="card-body p-4">
                                        <div style="height: 200px;">
                                            <canvas id="confidenceChart"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Planning -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-emerald-500 to-emerald-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-tasks mr-2"></i>
                                            Planification d'Actions
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                            <!-- Objectifs -->
                                            <div
                                                class="bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-800/20 p-4 rounded-lg">
                                                <h4 class="font-semibold text-emerald-700 dark:text-emerald-400 mb-3">
                                                    <i class="fas fa-bullseye mr-2"></i>
                                                    Objectifs 2030
                                                </h4>
                                                <div id="goals2030"
                                                    class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
                                                    <div>• Maintenir 150,000 ha minimum</div>
                                                    <div>• Réduire la perte à &lt;2% par an</div>
                                                    <div>• Créer 3 nouvelles aires protégées</div>
                                                </div>
                                            </div>

                                            <!-- Actions recommandées -->
                                            <div
                                                class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-4 rounded-lg">
                                                <h4 class="font-semibold text-green-700 dark:text-green-400 mb-3">
                                                    <i class="fas fa-clipboard-list mr-2"></i>
                                                    Actions Prioritaires
                                                </h4>
                                                <div id="recommendedActions"
                                                    class="space-y-2 text-sm text-gray-700 dark:text-gray-300">
                                                    <div>• Surveillance satellite renforcée</div>
                                                    <div>• Programmes de reforestation</div>
                                                    <div>• Sensibilisation communautaire</div>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reports Section -->
                    <div id="reports-section" class="hidden fade-in">
                        <div class="row">
                            <!-- Export Options -->
                            <div class="col-lg-6 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-primary to-yellow-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-download mr-2"></i>
                                            Options d'Export
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div class="space-y-3">
                                            <button id="exportPDF"
                                                class="w-full btn bg-green-900 text-white hover:bg-green-700 py-3 rounded-lg font-medium transition-colors"
                                                disabled>
                                                <i class="fas fa-file-pdf mr-2"></i>
                                                Rapport PDF Complet ✨
                                            </button>
                                            <button id="exportCharts"
                                                class="w-full btn bg-green-700 text-white hover:bg-green-500 py-3 rounded-lg font-medium transition-colors"
                                                disabled>
                                                <i class="fas fa-image mr-2"></i>
                                                Graphiques PNG
                                            </button>
                                            <button id="exportData"
                                                class="w-full btn bg-green-500 text-white hover:bg-green-300 py-3 rounded-lg font-medium transition-colors"
                                                disabled>
                                                <i class="fas fa-table mr-2"></i>
                                                Données Excel/CSV
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Summary Report -->
                            <div class="col-lg-6 col-12 mb-3">
                                <div class="card border-0 shadow-lg">
                                    <div
                                        class="card-header bg-gradient-to-r from-yellow-500 to-yellow-600 text-white border-0">
                                        <h3 class="card-title font-semibold">
                                            <i class="fas fa-clipboard-list mr-2"></i>
                                            Résumé Exécutif
                                        </h3>
                                    </div>
                                    <div class="card-body p-6">
                                        <div id="executiveSummary"
                                            class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                                            Chargez des données pour générer le résumé automatique...
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detailed Results -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-0 shadow-lg">
                                    <div class="card-header bg-white dark:bg-gray-800 border-b">
                                        <h3 class="card-title text-lg font-semibold text-gray-800 dark:text-white">
                                            <i class="fas fa-chart-bar mr-2 text-blue-500"></i>
                                            Résultats Détaillés
                                        </h3>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="overflow-x-auto">
                                            <table id="resultsTable" class="table table-hover w-full">
                                                <thead class="bg-gray-50 dark:bg-gray-700">
                                                    <tr>
                                                        <th
                                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                            Année</th>
                                                        <th
                                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                            Surface (ha)</th>
                                                        <th
                                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                            Variation (%)</th>
                                                        <th
                                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                            Perte (ha)</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="resultsTableBody"
                                                    class="divide-y divide-gray-200 dark:divide-gray-600">
                                                    <tr>
                                                        <td colspan="4"
                                                            class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                                            <i class="fas fa-inbox text-4xl mb-2 opacity-50"></i>
                                                            <p>Aucune donnée disponible</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Main Footer -->
        <footer class="main-footer bg-white dark:bg-gray-800 border-t dark:border-gray-700">
            <div class="flex flex-col sm:flex-row justify-between items-center px-4 py-3">
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    <strong>Copyright &copy; 2025 Forest Analytics.</strong>
                    Tous droits réservés.
                </div>
                <div class="text-sm text-gray-500 dark:text-gray-500 mt-2 sm:mt-0">
                    <b>Version</b> 1.0.0
                </div>
            </div>
        </footer>
    </div>

    <!-- AdminLTE App -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    <script src="js/config.js"></script>

    <script src="js/charts.js"></script>
    <script src="js/ui.js"></script>

    <script src="js/map.js"></script>
    <script src="js/predictions.js"></script>
    <script src="js/export.js"></script>

    <script src="js/api.js"></script>

    <script src="js/main.js"></script>

    <script>
            // === PDF Text Sanitizer: remove emojis/surrogates & normalize punctuation ===
            (function () {
                try {
                    if (window.jspdf && window.jspdf.jsPDF && !window.__pdfTextSanitized) {
                        var JS = window.jspdf.jsPDF;
                        var proto = JS.prototype;
                        var origText = proto.text;
                        function stripUnsupported(s) {
                            if (typeof s !== 'string') return s;
                            // Remove emoji / surrogate pairs
                            s = s.replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, '');
                            // Replace some fancy punctuation with ASCII equivalents
                            s = s.replace(/\u2013|\u2014/g, '-')
                                .replace(/\u2018|\u2019/g, "'")
                                .replace(/\u201C|\u201D/g, '"')
                                .replace(/\u2022/g, '*')
                                .replace(/\u00A0/g, ' ');
                            return s;
                        }
                        proto.text = function (txt, x, y, o, t) {
                            try {
                                if (Array.isArray(txt)) txt = txt.map(stripUnsupported);
                                else txt = stripUnsupported(txt);
                            } catch (e) { }
                            return origText.call(this, txt, x, y, o, t);
                        };
                        window.__pdfTextSanitized = true;
                        console.log('[PDF] Text sanitizer enabled');
                    }
                } catch (e) { console.warn('pdf sanitizer error', e); }
            })();
    </script>

    <script>
        // === Global jsPDF hardening: sanitizer + page background for ALL pages ===
        (function ensurePDFPatches() {
            function stripUnsupported(s) {
                if (typeof s !== 'string') return s;
                // Remove emoji / surrogate pairs and normalize punctuation
                return s
                    .replace(/[\uD800-\uDBFF][\uDC00-\uDFFF]/g, '') // Correction: \uDFFF au lieu de \uFFF
                    .replace(/\u2013|\u2014/g, '-')
                    .replace(/\u2018|\u2019/g, "'")
                    .replace(/\u201C|\u201D/g, '"')
                    .replace(/\u2022/g, '*')
                    .replace(/\u00A0/g, ' ');
            }
            function fillBackground(doc) {
                try {
                    var w = doc.internal.pageSize.getWidth();
                    var h = doc.internal.pageSize.getHeight();
                    doc.setFillColor(178, 178, 102);   // #b2b266
                    doc.rect(0, 0, w, h, 'F');           // paint full-page background
                    doc.setTextColor(0, 0, 0);         // readable text
                } catch (e) { console.warn('bg fill failed', e); }
            }
            function patch() {
                if (!window.jspdf || !window.jspdf.jsPDF) return false;
                if (window.__pdfPatched) return true;
                var JS = window.jspdf.jsPDF;
                // 1) Sanitize all text() calls
                try {
                    var proto = JS.prototype;
                    if (!proto.__textPatched) {
                        var _text = proto.text;
                        proto.text = function (txt, x, y, o, t) {
                            try {
                                if (Array.isArray(txt)) txt = txt.map(stripUnsupported);
                                else txt = stripUnsupported(txt);
                            } catch (e) { }
                            return _text.call(this, txt, x, y, o, t);
                        };
                        proto.__textPatched = true;
                    }
                } catch (e) { console.warn('text sanitizer patch failed', e); }
                // 2) Proxy the constructor to always paint background + for every addPage()
                try {
                    var Original = JS;
                    var Wrapped = new Proxy(Original, {
                        construct(target, args) {
                            var doc = new target(...args);
                            // wrap addPage to paint background on every page
                            try {
                                var _add = doc.addPage.bind(doc);
                                doc.addPage = function () {
                                    var r = _add.apply(doc, arguments);
                                    fillBackground(doc);
                                    return r;
                                };
                            } catch (e) { }
                            // paint first page immediately
                            fillBackground(doc);
                            return doc;
                        }
                    });
                    window.jspdf.jsPDF = Wrapped;
                    window.jsPDF = Wrapped; // in case code uses global jsPDF
                } catch (e) { console.warn('constructor proxy patch failed', e); }
                window.__pdfPatched = true;
                console.log('[PDF] Global patch ON: sanitized text + background #b2b266 (all pages).');
                return true;
            }
            // Run now or when jsPDF becomes available
            if (!patch()) {
                var tries = 0, id = setInterval(function () {
                    tries++;
                    if (patch() || tries > 60) clearInterval(id);
                }, 100);
            }
        })();
    </script>
</body>

</html>