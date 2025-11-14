// Fichier: js/main.js
// Point d'entrée principal : initialise l'application et gère la navigation.

// ======= GESTIONNAIRES D'ÉVÉNEMENTS PRINCIPAUX =======

document.addEventListener("DOMContentLoaded", async () => {
    
    // Initialiser tous les écouteurs d'événements
    initializeEventListeners();
    
    // Initialiser la carte Leaflet (défini dans map.js)
    initializeMap();
    
    // Charger les données forestières (séries temporelles) au démarrage
    await fetchForestData(); // Défini dans api.js

    // Forcer le mode clair (light) au chargement
    document.documentElement.classList.remove('dark');
});

/**
 * Attribue tous les écouteurs d'événements non-dynamiques.
 */
function initializeEventListeners() {
    
    // 1. Navigation entre sections
    document.querySelectorAll('.nav-link[data-section]').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const section = this.dataset.section;
            if (section) {
                showSection(section);
                // Mettre à jour l'état "active"
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });

    // 2. Boutons de la source de données
    document.getElementById("btnRefreshDB").addEventListener("click", fetchForestData);
    document.getElementById("btnLoadCommunes").addEventListener("click", loadCommunesFromAPI);

    // 3. Mode sombre
    document.getElementById('darkModeToggle').addEventListener('click', function () {
        document.documentElement.classList.toggle('dark');
        
        // (Optionnel) Recréer les graphiques si le thème change (pour les couleurs)
        // if (forestData.length > 0) initializeCharts();
        // if (predictionData) updatePredictionCharts();
    });

    // 4. Filtres d'analyse
    document.getElementById('applyFilters').addEventListener('click', applyFilters);

    // 5. Initialiser les écouteurs pour les autres modules
    initializeMapEventListeners();      // Défini dans map.js
    initializePredictionEventListeners(); // Défini dans predictions.js
    initializeExportEventListeners();   // Défini dans export.js
}

// ======= GESTION DES SECTIONS (NAVIGATION) =======

/**
 * Affiche une section de l'application et masque les autres.
 * @param {string} sectionName - Le nom de la section (ex: 'dashboard', 'maps').
 */
function showSection(sectionName) {
    // Masquer toutes les sections
    document.querySelectorAll('[id$="-section"]').forEach(section => {
        section.classList.add('hidden');
    });

    // Afficher la section sélectionnée
    const targetSection = document.getElementById(`${sectionName}-section`);
    if (targetSection) {
        targetSection.classList.remove('hidden');
        targetSection.classList.add('fade-in');
    }

    // Mettre à jour le titre de la page
    const titles = {
        'dashboard': 'Dashboard',
        'analysis': 'Analyses Avancées',
        'maps': 'Cartes Interactives',
        'predictions': 'Prédictions & Projections',
        'reports': 'Rapports & Export'
    };
    document.getElementById('pageTitle').textContent = titles[sectionName] || 'Dashboard';
    
    // Mettre à jour le fil d'Ariane (breadcrumb)
    const breadcrumb = document.querySelector('.breadcrumb-item.active');
    if (breadcrumb) {
        breadcrumb.textContent = titles[sectionName] || 'Dashboard';
    }

    // Redimensionner la carte si on passe à la section 'maps'
    if (sectionName === 'maps' && map) {
        setTimeout(() => {
            map.invalidateSize();
            // map.fitBounds(communesLayer.getBounds()); // Optionnel: recentrer
        }, 150); // Léger délai pour la transition CSS
    }
}