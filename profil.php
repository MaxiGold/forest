<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon Profil - Forest Analytics</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <link rel="stylesheet" href="css/style.css">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#FBBF24',
                        forest: { 50: '#f0fdf4', 500: '#16A34A', 600: '#15803D', 700: '#14532D' }
                    }
                }
            }
        }
    </script>
</head>

<body class="hold-transition sidebar-mini layout-fixed bg-gray-50 dark:bg-gray-900">
    <div class="wrapper">
        
        <nav class="main-header navbar navbar-expand navbar-white navbar-light dark:bg-gray-800 dark:border-gray-700">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars text-gray-600 dark:text-gray-300"></i>
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <button id="darkModeToggle" class="btn btn-outline-secondary hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-moon dark:hidden"></i>
                        <i class="fas fa-sun hidden dark:inline"></i>
                    </button>
                </li>
                <li class="nav-item dropdown">
                    <button class="btn bg-primary text-white hover:bg-primary/80 ml-2 transition-colors dropdown-toggle" type="button" id="profileDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-user mr-1"></i>
                        Profil
                    </button>
                    <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" aria-labelledby="profileDropdown">
                        <div class="dropdown-header bg-gray-50 dark:bg-gray-700 px-4 py-3 border-b">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center mr-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 font-weight-bold text-gray-800 dark:text-white">Max Rambao</h6>
                                    <small class="text-gray-600 dark:text-gray-400">max.rambao@gmail.com</small>
                                </div>
                            </div>
                        </div>
                        <a class="dropdown-item py-2 px-4" href="profil.php" style="color: inherit; text-decoration: none;">
                            <i class="fas fa-user-edit mr-2 text-gray-500"></i>
                            <span class="text-gray-700 dark:text-gray-300">Mon profil</span>
                        </a>
                        <a class="dropdown-item py-2 px-4" href="profil.php#parametres" style="color: inherit; text-decoration: none;">
                            <i class="fas fa-cog mr-2 text-gray-500"></i>
                            <span class="text-gray-700 dark:text-gray-300">Paramètres</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item py-2 px-4" href="login.php" id="logoutBtn" style="color: inherit; text-decoration: none;">
                            <i class="fas fa-sign-out-alt mr-2 text-red-500"></i>
                            <span class="text-red-600 dark:text-red-400">Se déconnecter</span>
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="main.php" class="brand-link hover:bg-gray-700 transition-colors">
                <img src="https://upload.wikimedia.org/wikipedia/commons/4/49/Logo_Haute_Matsiatra.png" alt="Forest Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">Forest RHM</span>
            </a>
            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <li class="nav-item">
                            <a href="main.php" class="nav-link hover:bg-gray-600 transition-colors">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="main.php#analysis" class="nav-link hover:bg-gray-600 transition-colors">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>Analyses</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="main.php#maps" class="nav-link hover:bg-gray-600 transition-colors">
                                <i class="nav-icon fas fa-map"></i>
                                <p>Cartes</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="main.php#predictions" class="nav-link hover:bg-gray-600 transition-colors">
                                <i class="nav-icon fas fa-magic"></i>
                                <p>Prédictions</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="main.php#reports" class="nav-link hover:bg-gray-600 transition-colors">
                                <i class="nav-icon fas fa-file-pdf"></i>
                                <p>Rapports</p>
                            </a>
                        </li>
                    </ul>
                </nav>
                <div class="mt-3 px-3">
                    <div class="info-box bg-info hover:shadow-lg transition-shadow">
                        <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Statut</span>
                            <span id="dataStatus" class="info-box-number text-sm">Connecté</span>
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="content-wrapper dark:bg-gray-900">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 id="pageTitle" class="m-0 text-2xl font-bold text-gray-800 dark:text-white">Profil & Paramètres</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right bg-transparent">
                                <li class="breadcrumb-item"><a href="main.php" class="text-primary">Accueil</a></li>
                                <li class="breadcrumb-item active text-gray-600 dark:text-gray-400">Profil</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card card-primary card-outline shadow-lg border-0">
                                <div class="card-body box-profile">
                                    <div class="text-center">
                                        <img class="profile-user-img img-fluid img-circle"
                                            src="https://via.placeholder.com/128/FBBF24/FFFFFF?text=MR"
                                            alt="Photo de profil utilisateur">
                                    </div>
                                    <h3 class="profile-username text-center text-gray-800 dark:text-white mt-3">Max Rambao</h3>
                                    <p class="text-muted text-center">max.rambao@gmail.com</p>
                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item">
                                            <b>Rôle</b> <a class="float-right">Administrateur</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Membre depuis</b> <a class="float-right">2024</a>
                                        </li>
                                    </ul>
                                    <a href="#" class="btn bg-primary text-white btn-block"><b>Changer la photo</b></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="card shadow-lg border-0">
                                <div class="card-header p-2">
                                    <ul class="nav nav-pills">
                                        <li class="nav-item"><a class="nav-link active" href="#profil" data-toggle="tab">Mon Profil</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#parametres" data-toggle="tab">Paramètres</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#securite" data-toggle="tab">Sécurité</a></li>
                                    </ul>
                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        <div class="tab-pane active" id="profil">
                                            <form class="form-horizontal">
                                                <div class="form-group row">
                                                    <label for="inputName" class="col-sm-2 col-form-label">Nom complet</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" id="inputName" value="Max Rambao">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                                                    <div class="col-sm-10">
                                                        <input type="email" class="form-control" id="inputEmail" value="max.rambao@gmail.com">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputJob" class="col-sm-2 col-form-label">Poste</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" class="form-control" id="inputJob" value="Analyste GIS">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="offset-sm-2 col-sm-10">
                                                        <button type="submit" class="btn bg-success text-white">Enregistrer les modifications</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        
                                        <div class="tab-pane" id="parametres">
                                            <form class="form-horizontal">
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Langue</label>
                                                    <div class="col-sm-9">
                                                        <select class="form-control">
                                                            <option selected>Français</option>
                                                            <option>English</option>
                                                            <option>Malagasy</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label class="col-sm-3 col-form-label">Notifications</label>
                                                    <div class="col-sm-9 d-flex align-items-center">
                                                         <div class="custom-control custom-switch">
                                                              <input type="checkbox" class="custom-control-input" id="notifSwitch" checked>
                                                              <label class="custom-control-label" for="notifSwitch">Activer les notifications par email</label>
                                                         </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                                        <div class="tab-pane" id="securite">
                                            <form class="form-horizontal">
                                                <div class="form-group row">
                                                    <label for="inputPassOld" class="col-sm-4 col-form-label">Ancien mot de passe</label>
                                                    <div class="col-sm-8">
                                                        <input type="password" class="form-control" id="inputPassOld">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputPassNew" class="col-sm-4 col-form-label">Nouveau mot de passe</label>
                                                    <div class="col-sm-8">
                                                        <input type="password" class="form-control" id="inputPassNew">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="inputPassConfirm" class="col-sm-4 col-form-label">Confirmer le mot de passe</label>
                                                    <div class="col-sm-8">
                                                        <input type="password" class="form-control" id="inputPassConfirm">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <div class="offset-sm-4 col-sm-8">
                                                        <button type="submit" class="btn bg-danger text-white">Changer le mot de passe</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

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

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

    <script>
        // Logique simplifiée pour cette page
        document.addEventListener('DOMContentLoaded', (event) => {
            
            // 1. Gestion du Dark Mode
            const darkModeToggle = document.getElementById('darkModeToggle');
            const htmlElement = document.documentElement;

            // Appliquer le thème sauvegardé au chargement
            if (localStorage.getItem('darkMode') === 'true') {
                htmlElement.classList.add('dark');
            }

            // Gérer le clic sur le bouton
            darkModeToggle.addEventListener('click', function () {
                htmlElement.classList.toggle('dark');
                localStorage.setItem('darkMode', htmlElement.classList.contains('dark'));
            });

            // 2. Gérer les onglets via l'URL (pour le lien "Paramètres")
            const hash = window.location.hash;
            if (hash) {
                // Chercher le lien de l'onglet qui correspond au hash
                const tabLink = document.querySelector(`.nav-pills a[href="${hash}"]`);
                if (tabLink) {
                    // Simuler un clic sur cet onglet
                    $(tabLink).tab('show');
                }
            }
        });
    </script>
    
    </body>
</html>