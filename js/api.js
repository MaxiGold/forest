// Fichier: js/api.js
// Gère toutes les communications (fetch) avec le backend FastAPI.

// ======= CHARGEMENT DES DONNÉES (API) =======

/**
 * Récupère les données forestières (séries temporelles) depuis l'API /db/forest
 */
async function fetchForestData() {
    showCustomAlert("Chargement des données forestières...", "info");
    try {
        const r = await fetch(`${API_BASE}/db/forest`);
        if (!r.ok) throw new Error(`Erreur HTTP ${r.status} lors de la requête /db/forest`);
        const rows = await r.json();

        // Normalisation des données
        forestData = rows.map(d => ({
            year: Number(d.annee),
            surface_ha: Number(d.surface_ha)
            // Note: Le HTML original n'utilise pas region, commune, surface_m2
            // dans les graphiques globaux, donc on ne les stocke pas ici.
        })).sort((a, b) => a.year - b.year);

        console.log("✅ Données forestData (globales) chargées:", forestData);

        // Mettre à jour toute l'interface
        updateDataStatus();
        showDataDependentElements();
        initializeCharts(true); // Défini dans charts.js
        updateAdvancedStats(); // Défini dans ui.js
        updateExecutiveSummary(); // Défini dans ui.js
        populateResultsTable(); // Défini dans ui.js
        populateMapYearSelectors(); // Défini dans ui.js
        enableExportButtons(); // Défini dans ui.js

    } catch (e) {
        console.error("Erreur fetchForestData:", e);
        showCustomAlert(`Erreur lors du chargement des données: ${e.message}`, "error");
        updateDataStatus(); // Met à jour le statut même en cas d'échec
    }
}

/**
 * Récupère les données GeoJSON des communes (avec stats) depuis l'API /db/communes/full
 */
async function loadCommunesFromAPI() {
    showCustomAlert("Chargement des limites des communes...", "info");
    try {
        const r = await fetch(`${API_BASE}/db/communes/full`);
        if (!r.ok) throw new Error(`Erreur HTTP ${r.status} lors de la requête /db/communes/full`);
        const gj = await r.json();

        if (!gj.features || gj.features.length === 0) {
            throw new Error("Les données GeoJSON sont vides ou mal formatées.");
        }

        // Transmettre les données à la fonction de rendu de carte
        renderCommunesOnMap(gj); // Défini dans map.js

        document.getElementById("geoJsonStatus").classList.remove("hidden");
        document.getElementById("adminInfo").innerHTML =
            `Communes chargées : <b>${gj.features.length}</b>`;

        console.log("✅ Communes (GeoJSON) chargées :", gj.features.length);
        showCustomAlert("Limites des communes chargées avec succès.", "success");

    } catch (e) {
        console.error("Erreur loadCommunesFromAPI:", e);
        showCustomAlert(`Erreur lors du chargement des communes: ${e.message}`, "error");
    }
}

/**
 * Envoie la configuration de prédiction à l'API /pred/predict et récupère les résultats.
 */
async function generatePredictions() {
    if (forestData.length === 0) {
        showCustomAlert('Veuillez d\'abord charger des données forestières (Dashboard)', 'error');
        return;
    }
    showCustomAlert('Génération des prédictions en cours...', 'info');

    // Récupérer la configuration (défini dans predictions.js)
    const { config, adaptedData } = getPredictionConfig();

    try {
        const response = await fetch(`${PREDICTION_API_BASE}/pred/predict`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                historical_data: adaptedData,
                config: config
            })
        });

        if (!response.ok) {
            const err = await response.json();
            throw new Error(`Erreur du serveur: ${response.status} - ${err.detail || 'Erreur inconnue'}`);
        }

        predictionData = await response.json();

        // Mettre à jour l'UI des prédictions
        updatePredictionUI(); // Défini dans predictions.js
        showCustomAlert('Prédictions générées avec succès ! 🔮', 'success');

    } catch (error) {
        console.error('Erreur lors de la génération des prédictions:', error);
        
        // Fallback : générer des prédictions locales
        console.log('📊 Utilisation du moteur de prédiction local (fallback)');
        predictionData = generateLocalPredictions(config); // Défini dans predictions.js
        
        updatePredictionUI(); // Défini dans predictions.js
        showCustomAlert(`Prédictions générées localement (backend non dispo: ${error.message})`, 'info');
    }
}