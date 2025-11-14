// Fichier: js/charts.js
// Gère la création et la mise à jour de tous les graphiques Chart.js.

// ======= CRÉATION DES GRAPHIQUES PRINCIPAUX =======

function initializeCharts() {
    createMainChart();
    createDeforestationChart();
    createPredictionChart(); // Crée le graphique de prédiction (simple) du dashboard
}

function createMainChart() {
    const ctx = document.getElementById('timeSeriesChart').getContext('2d');
    if (charts.main) charts.main.destroy(); // Détruire l'ancien graphique

    charts.main = new Chart(ctx, {
        type: 'line',
        data: {
            labels: forestData.map(d => d.year),
            datasets: [{
                label: 'Surface Forestière (hectares)',
                data: forestData.map(d => d.surface_ha),
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#22c55e',
                pointBorderColor: '#ffffff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: false,
                    title: { display: true, text: 'Surface (hectares)' },
                    ticks: {
                        callback: value => (value / 1000).toFixed(0) + 'k ha'
                    }
                },
                x: {
                    title: { display: true, text: 'Année' }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: context => `Surface: ${context.parsed.y.toLocaleString('fr-FR')} hectares`
                    }
                }
            }
        }
    });
}

function createDeforestationChart() {
    const ctx = document.getElementById('deforestationChart').getContext('2d');
    if (charts.deforestation) charts.deforestation.destroy();

    const rates = [];
    for (let i = 1; i < forestData.length; i++) {
        const current = forestData[i].surface_ha;
        const previous = forestData[i - 1].surface_ha;
        const rate = ((previous - current) / previous) * 100;
        rates.push({ year: forestData[i].year, rate: rate });
    }

    charts.deforestation = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: rates.map(r => r.year),
            datasets: [{
                label: 'Taux de déforestation (%)',
                data: rates.map(r => r.rate),
                backgroundColor: rates.map(r => r.rate > 0 ? '#ef4444' : '#10b981'),
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    title: { display: true, text: 'Taux (%)' },
                    ticks: { callback: value => value.toFixed(1) + '%' }
                }
            }
        }
    });
}

function createPredictionChart() {
    const ctx = document.getElementById('predictionChart').getContext('2d');
    if (charts.prediction) charts.prediction.destroy();

    const lastYear = Math.max(...forestData.map(d => d.year));
    const predictions = [];
    for (let year = lastYear + 1; year <= lastYear + 5; year++) {
        predictions.push({
            year: year,
            surface_ha: predictFutureValue(year)
        });
    }

    const historicalData = forestData.map(d => ({ x: d.year, y: d.surface_ha }));
    const predictionData = predictions.map(p => ({ x: p.year, y: p.surface_ha }));

    charts.prediction = new Chart(ctx, {
        type: 'line',
        data: {
            datasets: [
                {
                    label: 'Données historiques',
                    data: historicalData,
                    borderColor: '#10b981',
                    tension: 0.3,
                }, 
                {
                    label: 'Prédictions (simple)',
                    data: predictionData,
                    borderColor: '#f59e0b',
                    borderDash: [5, 5],
                    tension: 0.3,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { type: 'linear', title: { display: true, text: 'Année' } },
                y: { title: { display: true, text: 'Surface (ha)' } }
            }
        }
    });
}

/**
 * Utilitaire de régression linéaire simple pour le graphique du dashboard.
 */
function predictFutureValue(targetYear) {
    if (forestData.length < 2) return 0;

    const n = forestData.length;
    const years = forestData.map(d => d.year);
    const surfaces = forestData.map(d => d.surface_ha);

    const sumX = years.reduce((a, b) => a + b, 0);
    const sumY = surfaces.reduce((a, b) => a + b, 0);
    const sumXY = years.reduce((sum, x, i) => sum + x * surfaces[i], 0);
    const sumXX = years.reduce((sum, x) => sum + x * x, 0);

    const slope = (n * sumXY - sumX * sumY) / (n * sumXX - sumX * sumX);
    const intercept = (sumY - slope * sumX) / n;

    return Math.max(0, slope * targetYear + intercept);
}

// ======= MISE À JOUR FILTRES =======

function updateChartsWithFilteredData(filteredData) {
    // Sauvegarder et remplacer temporairement les données globales
    const originalData = [...forestData];
    forestData = filteredData;

    createMainChart();
    createDeforestationChart();
    createPredictionChart();

    // Restaurer les données globales
    forestData = originalData;
}

// ======= GRAPHIQUE DE COMMUNE (appelé depuis map.js) =======

function createCommuneChart(communeData, communeName) {
    const ctx = document.getElementById('communeChart').getContext('2d');
    if (charts.commune) charts.commune.destroy();

    const years = communeData.map(d => d.year);
    
    // Données pour l'axe de gauche (Commune)
    const communeSurfaces = communeData.map(d => d.surface_ha);
    
    // Données pour l'axe de droite (Région)
    // Nous utilisons 'regional_surface' qui est déjà préparé dans map.js
    const regionalSurfaces = communeData.map(d => d.regional_surface);

    charts.commune = new Chart(ctx, {
        type: 'line',
        data: {
            labels: years,
            datasets: [
                {
                    label: 'Surface Commune (ha)', // NOUVEAU NOM
                    data: communeSurfaces,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4,
                    yAxisID: 'y' // Axe de gauche
                },
                {
                    label: 'Surface Région (ha)', // NOUVEAU NOM
                    data: regionalSurfaces,      // NOUVELLES DONNÉES
                    borderColor: '#f59e0b',
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0.4,
                    yAxisID: 'y1' // Axe de droite
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { // Axe de gauche (Commune)
                    type: 'linear',
                    position: 'left',
                    title: { 
                        display: true, 
                        text: 'Surface (ha)' // Garde le même titre
                    },
                    ticks: {
                        // Formatter en milliers (k) si nécessaire
                        callback: function(value) {
                            if (value >= 1000) return (value / 1000) + 'k';
                            return value;
                        }
                    }
                },
                y1: { // Axe de droite (Région)
                    type: 'linear',
                    position: 'right',
                    title: { 
                        display: true, 
                        text: 'Surface Régionale (ha)' // NOUVEAU TITRE
                    },
                    ticks: {
                        // Formatter en centaines de milliers (k)
                        callback: function(value) {
                            return (value / 1000) + 'k';
                        }
                    },
                    grid: { 
                        drawOnChartArea: false // Ne pas superposer la grille
                    }
                },
                x: {
                    title: { display: true, text: 'Année' }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            if (context.datasetIndex === 0) {
                                return `Commune: ${context.parsed.y.toLocaleString()} ha`;
                            } else {
                                return `Région: ${context.parsed.y.toLocaleString()} ha`;
                            }
                        }
                    }
                }
            }
        }
    });
}

// ======= GRAPHIQUES DE PRÉDICTION (appelés depuis predictions.js) =======

function createMainPredictionChart() {
    const ctx = document.getElementById('mainPredictionChart').getContext('2d');
    if (charts.mainPrediction) charts.mainPrediction.destroy();

    const historicalData = forestData.map(d => ({ x: d.year, y: d.surface_ha }));
    const datasets = [{
        label: 'Données historiques',
        data: historicalData,
        borderColor: '#10b981',
        borderWidth: 3,
    }];

    // Ajouter les scénarios
    if (predictionData.baseline && predictionData.baseline.length > 0) {
        datasets.push({
            label: 'Tendance actuelle (baseline)',
            data: predictionData.baseline.map(d => ({ x: d.year, y: d.surface_ha })),
            borderColor: '#6366f1',
            borderDash: [5, 5],
        });
    }
    if (predictionData.optimistic && predictionData.optimistic.length > 0) {
        datasets.push({
            label: 'Scénario optimiste',
            data: predictionData.optimistic.map(d => ({ x: d.year, y: d.surface_ha })),
            borderColor: '#22c55e',
            borderDash: [10, 5],
        });
    }
    if (predictionData.pessimistic && predictionData.pessimistic.length > 0) {
        datasets.push({
            label: 'Scénario pessimiste',
            data: predictionData.pessimistic.map(d => ({ x: d.year, y: d.surface_ha })),
            borderColor: '#ef4444',
            borderDash: [10, 5],
        });
    }

    charts.mainPrediction = new Chart(ctx, {
        type: 'line',
        data: { datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { type: 'linear', title: { display: true, text: 'Année' } },
                y: { title: { display: true, text: 'Surface (ha)' } }
            }
        }
    });
}

function createConfidenceChart() {
    const ctx = document.getElementById('confidenceChart').getContext('2d');
    if (charts.confidence) charts.confidence.destroy();

    if (!predictionData.confidence_intervals || predictionData.confidence_intervals.length === 0) return;

    const labels = predictionData.confidence_intervals.map(d => d.year);
    const upper = predictionData.confidence_intervals.map(d => d.upper);
    const lower = predictionData.confidence_intervals.map(d => d.lower);

    charts.confidence = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Intervalle de confiance',
                    data: upper,
                    borderColor: 'rgba(99, 102, 241, 0.3)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: '+1' // Remplit jusqu'au dataset suivant (lower)
                },
                {
                    label: 'Limite inférieure',
                    data: lower,
                    borderColor: 'rgba(99, 102, 241, 0.3)',
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { ticks: { callback: value => (value / 1000) + 'k' } },
            }
        }
    });
}