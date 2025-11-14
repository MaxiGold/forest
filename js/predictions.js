// Fichier: js/predictions.js
// Gère la logique de l'onglet "Prédictions" (configuration, sliders, UI).

function initializePredictionEventListeners() {
    // Bouton principal de génération
    document.getElementById('generatePredictions').addEventListener('click', generatePredictions); // Défini dans api.js
    
    // Bouton de réinitialisation
    document.getElementById('resetFactors').addEventListener('click', resetFactors);
    
    // Bouton d'export
    document.getElementById('exportPredictionPDF').addEventListener('click', exportPredictionPDF); // Défini dans export.js

    // Événements pour les sliders
    const sliders = ['reforestation', 'protection', 'demographic', 'climate'];
    sliders.forEach(slider => {
        const sliderElement = document.getElementById(`${slider}Slider`);
        const valueElement = document.getElementById(`${slider}Value`);

        sliderElement.addEventListener('input', function () {
            const value = this.value;
            valueElement.textContent = `${value > 0 ? '+' : ''}${value}%`;
            // Option: Mettre à jour en temps réel (peut surcharger l'API)
            // if (predictionData) updatePredictionsWithFactors();
        });
    });

    // Mettre à jour si on change les scénarios (sans appeler l'API)
    ['scenarioBaseline', 'scenarioOptimistic', 'scenarioPessimistic'].forEach(id => {
        document.getElementById(id).addEventListener('change', () => {
             if (predictionData) updatePredictionCharts(); // Met à jour les graphiques
        });
    });
}

/**
 * Lit le formulaire de configuration et formate les données pour l'API.
 * @returns {object} { config, adaptedData }
 */
function getPredictionConfig() {
    const config = {
        horizon: parseInt(document.getElementById('predictionHorizon').value),
        model: document.getElementById('predictionModel').value,
        scenarios: {
            baseline: document.getElementById('scenarioBaseline').checked,
            optimistic: document.getElementById('scenarioOptimistic').checked,
            pessimistic: document.getElementById('scenarioPessimistic').checked
        },
        factors: {
            reforestation: parseFloat(document.getElementById('reforestationSlider').value) / 100,
            protection: parseFloat(document.getElementById('protectionSlider').value) / 100,
            demographic: parseFloat(document.getElementById('demographicSlider').value) / 100,
            climate: parseFloat(document.getElementById('climateSlider').value) / 100
        }
    };
    
    // Sauvegarder la config pour l'export PDF
    currentPredictionConfig = config;
    
    // Adapter les données historiques au format attendu par le backend
    const adaptedData = forestData.map(d => ({
        year: d.year,
        surface_ha: d.surface_ha,
        surface_m2: d.surface_ha * 10000 // Conversion ha -> m²
    }));
    
    return { config, adaptedData };
}

/**
 * Fonction "hub" appelée après une génération (via API ou fallback).
 */
function updatePredictionUI() {
    if (!predictionData) return;
    
    updatePredictionCharts(); // Met à jour les graphiques
    updatePredictionMetrics(); // Met à jour les boîtes de stats
    updateActionPlanning(); // Met à jour le plan d'action
}

/**
 * Met à jour les graphiques de prédiction (principal et confiance).
 */
function updatePredictionCharts() {
    createMainPredictionChart(); // Défini dans charts.js
    createConfidenceChart();   // Défini dans charts.js
}

/**
 * Met à jour les métriques clés (boîtes) de la section prédiction.
 */
function updatePredictionMetrics() {
    if (!predictionData.baseline || predictionData.baseline.length === 0) return;

    // Métriques basées sur le scénario baseline
    const baseline = predictionData.baseline;
    
    const pred2030 = baseline.find(d => d.year === 2030);
    const pred2035 = baseline.find(d => d.year === 2035);

    document.getElementById('prediction2030').textContent = pred2030 ? `${Math.round(pred2030.surface_ha).toLocaleString()} ha` : '-';
    document.getElementById('prediction2035').textContent = pred2035 ? `${Math.round(pred2035.surface_ha).toLocaleString()} ha` : '-';

    // Année critique (seuil arbitraire, ex: 10% de la surface 2018)
    const criticalThreshold = forestData[0].surface_ha * 0.1;
    const criticalPoint = baseline.find(d => d.surface_ha < criticalThreshold);
    document.getElementById('criticalYear').textContent = criticalPoint ? criticalPoint.year : 'Jamais';

    // Taux de perte annuel moyen prédit
    const firstPred = baseline[0];
    const lastPred = baseline[baseline.length - 1];
    const annualLoss = (firstPred.surface_ha - lastPred.surface_ha) / (lastPred.year - firstPred.year);
    document.getElementById('averageLossRate').textContent = `${Math.round(annualLoss).toLocaleString()} ha/an`;
}

/**
 * Met à jour le panneau "Planification d'Actions" (simulé).
 */
function updateActionPlanning() {
    const goals = document.getElementById('goals2030');
    const actions = document.getElementById('recommendedActions');
    
    if (!predictionData.baseline || predictionData.baseline.length === 0) return;

    const pred2030 = predictionData.baseline.find(d => d.year === 2030);
    const currentSurface = forestData[forestData.length - 1].surface_ha;
    
    if (pred2030) {
        const projectedLoss = currentSurface - pred2030.surface_ha;
        goals.innerHTML = `<div>• Maintenir ${Math.round(pred2030.surface_ha).toLocaleString()} ha</div><div>• Réduire la perte prévue de ${Math.round(projectedLoss).toLocaleString()} ha</div>`;
        
        if (projectedLoss > currentSurface * 0.3) { // Perte > 30%
            actions.innerHTML = `<div>• Intervention d'urgence</div><div>• Reforestation massive</div>`;
        } else {
            actions.innerHTML = `<div>• Surveillance satellite renforcée</div><div>• Programmes de reforestation ciblés</div>`;
        }
    }
}

/**
 * Réinitialise les sliders de facteurs d'influence.
 */
function resetFactors() {
    const sliders = ['reforestation', 'protection', 'demographic', 'climate'];
    sliders.forEach(slider => {
        document.getElementById(`${slider}Slider`).value = 0;
        document.getElementById(`${slider}Value`).textContent = '0%';
    });

    // Relancer une génération avec les facteurs à zéro
    if (predictionData) {
        generatePredictions();
    }
}

/**
 * Moteur de prédiction local (fallback si l'API échoue).
 */
function generateLocalPredictions(config) {
    console.warn("Utilisation du moteur de prédiction local (fallback).");
    const lastYear = Math.max(...forestData.map(d => d.year));
    const currentSurface = forestData[forestData.length - 1].surface_ha;
    const historicalSlope = calculateHistoricalTrend();

    const predictions = { baseline: [], optimistic: [], pessimistic: [], confidence_intervals: [] };

    for (let year = lastYear + 1; year <= lastYear + config.horizon; year++) {
        const yearsSinceBase = year - lastYear;
        let baselinePrediction = currentSurface + (historicalSlope * yearsSinceBase);

        // Appliquer facteurs (simplifié)
        const factorMultiplier = 1 + config.factors.reforestation + config.factors.protection - config.factors.demographic - config.factors.climate;
        baselinePrediction *= factorMultiplier;
        baselinePrediction = Math.max(0, baselinePrediction);

        const confidence = baselinePrediction * 0.15 * (1 + yearsSinceBase / config.horizon);

        if (config.scenarios.baseline) {
            predictions.baseline.push({ year: year, surface_ha: baselinePrediction });
        }
        if (config.scenarios.optimistic) {
            predictions.optimistic.push({ year: year, surface_ha: baselinePrediction * 1.2 });
        }
        if (config.scenarios.pessimistic) {
            predictions.pessimistic.push({ year: year, surface_ha: baselinePrediction * 0.8 });
        }
        predictions.confidence_intervals.push({
            year: year,
            lower: Math.max(0, baselinePrediction - confidence),
            upper: baselinePrediction + confidence,
            baseline: baselinePrediction
        });
    }
    return predictions;
}

/**
 * Utilitaire de régression linéaire simple pour le fallback.
 */
function calculateHistoricalTrend() {
    if (forestData.length < 2) return 0;
    // (Même logique que predictFutureValue, mais retourne juste la pente)
    const n = forestData.length;
    const years = forestData.map(d => d.year);
    const surfaces = forestData.map(d => d.surface_ha);
    const sumX = years.reduce((a, b) => a + b, 0);
    const sumY = surfaces.reduce((a, b) => a + b, 0);
    const sumXY = years.reduce((sum, x, i) => sum + x * surfaces[i], 0);
    const sumXX = years.reduce((sum, x) => sum + x * x, 0);
    return (n * sumXY - sumX * sumY) / (n * sumXX - sumX * sumX);
}