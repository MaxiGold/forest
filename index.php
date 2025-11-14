<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Forest Analytics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5D5CDE',
                        forest: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d'
                        }
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .forest-bg {
            background: linear-gradient(
                rgba(0, 0, 0, 0.3), 
                rgba(0, 0, 0, 0.5)
            ), url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 600'%3E%3Cdefs%3E%3ClinearGradient id='sky' x1='0%25' y1='0%25' x2='0%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%2387CEEB;stop-opacity:1' /%3E%3Cstop offset='50%25' style='stop-color:%2370B7C7;stop-opacity:1' /%3E%3Cstop offset='100%25' style='stop-color:%2332CD32;stop-opacity:1' /%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='1200' height='600' fill='url(%23sky)'/%3E%3C!-- Mountains --%3E%3Cpolygon points='0,400 200,250 400,350 600,200 800,300 1000,180 1200,250 1200,600 0,600' fill='%23228B22' opacity='0.8'/%3E%3Cpolygon points='0,450 150,320 350,380 550,280 750,350 950,250 1200,300 1200,600 0,600' fill='%2332CD32' opacity='0.7'/%3E%3C!-- Trees (far) --%3E%3Cpolygon points='100,380 110,320 120,380' fill='%23006400'/%3E%3Cpolygon points='140,390 150,330 160,390' fill='%23006400'/%3E%3Cpolygon points='180,370 190,310 200,370' fill='%23006400'/%3E%3Cpolygon points='220,385 230,325 240,385' fill='%23006400'/%3E%3Cpolygon points='280,375 290,315 300,375' fill='%23006400'/%3E%3Cpolygon points='320,395 330,335 340,395' fill='%23006400'/%3E%3Cpolygon points='380,380 390,320 400,380' fill='%23006400'/%3E%3Cpolygon points='420,390 430,330 440,390' fill='%23006400'/%3E%3Cpolygon points='480,370 490,310 500,370' fill='%23006400'/%3E%3Cpolygon points='540,385 550,325 560,385' fill='%23006400'/%3E%3Cpolygon points='600,375 610,315 620,375' fill='%23006400'/%3E%3Cpolygon points='660,395 670,335 680,395' fill='%23006400'/%3E%3Cpolygon points='720,380 730,320 740,380' fill='%23006400'/%3E%3Cpolygon points='780,390 790,330 800,390' fill='%23006400'/%3E%3Cpolygon points='840,370 850,310 860,370' fill='%23006400'/%3E%3Cpolygon points='900,385 910,325 920,385' fill='%23006400'/%3E%3Cpolygon points='960,375 970,315 980,375' fill='%23006400'/%3E%3Cpolygon points='1020,395 1030,335 1040,395' fill='%23006400'/%3E%3Cpolygon points='1080,380 1090,320 1100,380' fill='%23006400'/%3E%3C!-- Trees (close) --%3E%3Cpolygon points='50,450 70,350 90,450' fill='%23228B22'/%3E%3Cpolygon points='120,480 140,380 160,480' fill='%23228B22'/%3E%3Cpolygon points='200,460 220,360 240,460' fill='%23228B22'/%3E%3Cpolygon points='300,490 320,390 340,490' fill='%23228B22'/%3E%3Cpolygon points='400,470 420,370 440,470' fill='%23228B22'/%3E%3Cpolygon points='500,500 520,400 540,500' fill='%23228B22'/%3E%3Cpolygon points='600,480 620,380 640,480' fill='%23228B22'/%3E%3Cpolygon points='700,490 720,390 740,490' fill='%23228B22'/%3E%3Cpolygon points='800,470 820,370 840,470' fill='%23228B22'/%3E%3Cpolygon points='900,500 920,400 940,500' fill='%23228B22'/%3E%3Cpolygon points='1000,480 1020,380 1040,480' fill='%23228B22'/%3E%3Cpolygon points='1100,490 1120,390 1140,490' fill='%23228B22'/%3E%3C/svg%3E");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="h-full forest-bg transition-all duration-300">
    <div class="flex min-h-full">
        <!-- Left Column - Welcome Section -->
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-center px-12 py-24">
            <div class="max-w-lg">
                <h1 class="text-5xl font-bold text-white mb-6 leading-tight">
                    Welcome<br>
                    Back
                </h1>
                <p class="text-lg text-gray-200 mb-8 leading-relaxed">
                    Votre tableau de bord d'analyse forestière pour la région Haute-Matsiatra sera géré par 
                    l'équipe responsable de cette page lors de l'examen de la présentation. Les 
                    données sont actualisées en temps réel.
                </p>
                
                <!-- Social Links -->
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-white hover:bg-opacity-30 transition-all duration-200">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-white hover:bg-opacity-30 transition-all duration-200">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-white hover:bg-opacity-30 transition-all duration-200">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-white hover:bg-opacity-30 transition-all duration-200">
                        <i class="fab fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Column - Login Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12 lg:px-12">
            <div class="w-full max-w-md">
                <!-- Mobile Header (visible only on small screens) -->
                <div class="text-center mb-8 lg:hidden">
                    <div class="mx-auto w-16 h-16 bg-forest-600 rounded-full flex items-center justify-center shadow-lg mb-4">
                        <i class="fas fa-tree text-2xl text-white"></i>
                    </div>
                    <h1 class="text-2xl font-bold text-white mb-2">Forest Analytics</h1>
                </div>

                <!-- Login Form -->
                <div class="bg-white bg-opacity-95 backdrop-blur-sm shadow-2xl rounded-2xl p-8 space-y-6 border border-gray-200">
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Sign in</h2>
                    </div>
                    
                    <form class="space-y-6" id="loginForm">
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                                Email Address
                            </label>
                            <input 
                                id="username" 
                                name="username" 
                                type="email" 
                                required 
                                class="w-full px-4 py-3 text-base border border-gray-300 rounded-lg 
                                       bg-white text-gray-900
                                       focus:ring-2 focus:ring-primary focus:border-primary
                                       transition-colors duration-200"
                                placeholder=""
                            >
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password
                            </label>
                            <div class="relative">
                                <input 
                                    id="password" 
                                    name="password" 
                                    type="password" 
                                    required 
                                    class="w-full px-4 py-3 text-base border border-gray-300 rounded-lg 
                                           bg-white text-gray-900
                                           focus:ring-2 focus:ring-primary focus:border-primary
                                           transition-colors duration-200 pr-12"
                                    placeholder=""
                                >
                                <button 
                                    type="button" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700"
                                    onclick="togglePassword()"
                                >
                                    <i id="passwordIcon" class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input 
                                    id="remember" 
                                    name="remember" 
                                    type="checkbox" 
                                    class="h-4 w-4 text-primary border-gray-300 rounded focus:ring-primary"
                                >
                                <label for="remember" class="ml-2 text-sm text-gray-700">
                                    Remember Me
                                </label>
                            </div>
                            <a href="#" class="text-sm text-primary hover:text-primary/80 transition-colors">
                                Lost your password?
                            </a>
                        </div>

                        <button 
                            type="submit" 
                            class="w-full bg-primary hover:bg-primary/90 text-white font-medium py-3 px-4 rounded-lg
                                   transition-all duration-200 transform hover:scale-[1.02] focus:ring-4 focus:ring-primary/25
                                   shadow-lg hover:shadow-xl"
                        >
                            Sign in now
                        </button>
                </form>

                    <!-- Terms and Privacy -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <p class="text-xs text-gray-500 text-center">
                            By clicking on "Sign in now" you agree to our 
                            <a href="#" class="text-primary hover:underline">Terms of Service</a> | 
                            <a href="#" class="text-primary hover:underline">Privacy Policy</a>
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-8 text-center text-xs text-gray-300">
                    <p>© 2025 Forest Analytics. Tous droits réservés.</p>
                    <p class="mt-1">Version 1.0.0</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 text-center shadow-2xl">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary mx-auto mb-4"></div>
            <p class="text-gray-700 dark:text-gray-300">Connexion en cours...</p>
        </div>
    </div>

    <script>
        // Dark mode detection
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

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const passwordIcon = document.getElementById('passwordIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.className = 'fas fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                passwordIcon.className = 'fas fa-eye';
            }
        }

        // Form submission
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            if (!username || !password) {
                showCustomAlert('Veuillez remplir tous les champs requis.');
                return;
            }
            
            // Show loading
            document.getElementById('loadingOverlay').classList.remove('hidden');
            
            // Simulate authentication with specific credentials
            setTimeout(() => {
                document.getElementById('loadingOverlay').classList.add('hidden');
                
                // Check for specific email and password
                if (username === 'max.rambao@gmail.com' && password === '12345678') {
                    showCustomAlert('Connexion réussie ! Redirection vers le dashboard...', 'success');
                    setTimeout(() => {
                        // Here you would redirect to the actual dashboard
                        window.location.href = 'main.php'; // or wherever your dashboard is
                    }, 1500);
                } else {
                    showCustomAlert('Identifiants invalides. Email ou mot de passe incorrect.');
                }
            }, 2000);
        });

        // Custom alert function (replacing browser alert)
        function showCustomAlert(message, type = 'error') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg max-w-sm transition-all duration-300 transform translate-x-full`;
            
            if (type === 'success') {
                alertDiv.className += ' bg-green-500 text-white';
            } else {
                alertDiv.className += ' bg-red-500 text-white';
            }
            
            alertDiv.innerHTML = `
                <div class="flex items-center">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'} mr-3"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 hover:opacity-75">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(alertDiv);
            
            // Animate in
            setTimeout(() => {
                alertDiv.classList.remove('translate-x-full');
            }, 100);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (alertDiv.parentElement) {
                    alertDiv.classList.add('translate-x-full');
                    setTimeout(() => alertDiv.remove(), 300);
                }
            }, 5000);
        }

        // Add enter key support for better UX
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && (e.target.id === 'username' || e.target.id === 'password')) {
                document.getElementById('loginForm').dispatchEvent(new Event('submit'));
            }
        });
    </script>
</body>
</html>