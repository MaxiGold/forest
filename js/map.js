// Fichier: js/map.js
// Gère l'initialisation et les interactions avec la carte Leaflet.

function initializeMap() {
    map = L.map('map').setView([-21.5, 47.1], 10); // Centré sur Haute-Matsiatra

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
}

function initializeMapEventListeners() {
    // Sélecteurs d'année
    document.getElementById('mapStartYear').addEventListener('change', updateMapControls);
    document.getElementById('mapEndYear').addEventListener('change', updateMapControls);

    // Bouton de comparaison
    document.getElementById("compareYears").addEventListener("click", performMapComparison);

    // Bouton de réinitialisation
    document.getElementById('resetMapView').addEventListener('click', resetMapView);

    // Boutons du graphique de commune
    document.getElementById('closeCommuneChart').addEventListener('click', hideCommuneChart);
    document.getElementById('exportCommunePDF').addEventListener('click', exportCommuneToPDF);
}

/**
 * Affiche les communes (GeoJSON) sur la carte.
 * Appelée par api.js après le fetch.
 */
function renderCommunesOnMap(gj) {
    if (communesLayer) {
        communesLayer.remove();
        communesLayer = null;
    }

    communesLayer = L.geoJSON(gj, {
        style: {
            color: "#333",
            weight: 1,
            fillColor: "#cccccc",
            fillOpacity: 0.5
        },
        onEachFeature: (feature, layer) => {
            const props = feature.properties || {};
            const name = getCommuneName(props); // Utilitaire de ui.js
            const surfaces = props.surfaces || [];

            // --- Création du Popup ---
            let popupContent = `
                <div style="font-family: Arial, sans-serif; min-width:250px;">
                    <h4 style="margin:0; font-size:16px; font-weight:bold; color:#222;">${name}</h4>
                    <p style="margin:4px 0; font-size:13px; color:#555;">
                        District: ${props.district || "N/A"}<br>
                        Région: ${props.region || "Haute Matsiatra"}
                    </p>
                `;

            if (surfaces.length > 0) {
                surfaces.sort((a, b) => a.annee - b.annee);
                const latest = surfaces[surfaces.length - 1];
                popupContent += `
                    <div style="background:#eafaf1; padding:8px; border-radius:6px; margin-top:6px;">
                        <b style="color:#1b7f4c;">Données récentes</b><br>
                        Année ${latest.annee}: 
                        <span style="font-weight:bold;">${latest.surface_ha.toLocaleString()} ha</span>
                    </div>`;
            } else {
                popupContent += `<em style="color:#888;">Aucune donnée forestière</em>`;
            }
            popupContent += `</div>`;
            layer.bindPopup(popupContent);
            // --- Fin du Popup ---

            // Événement au clic sur la commune
            layer.on('click', function (e) {
                showDetails(name, surfaces);
                L.DomEvent.stopPropagation(e);
            });


        }
    }).addTo(map);

    map.fitBounds(communesLayer.getBounds(), { padding: [20, 20] });
}

/**
 * Fonction globale appelée au clic sur une commune pour afficher les détails.
 */
function showDetails(communeName, surfaces) {
    console.log("📊 Détails pour :", communeName, surfaces);

    if (!surfaces || surfaces.length === 0) {
        // Fallback si la commune n'a pas de données
        showCommuneChart(communeName, 'stable', 0, 0); 
        return;
    }

    // Récupérer les années des dropdowns
    const startYear = parseInt(document.getElementById("mapStartYear").value);
    const endYear = parseInt(document.getElementById("mapEndYear").value);

    let dataForChart;

    if (startYear && endYear && startYear < endYear) {
        // CAS 1: Une comparaison est active sur la carte.
        // Nous filtrons les données pour le graphique pour correspondre à la carte.
        dataForChart = surfaces
            .filter(s => s.annee >= startYear && s.annee <= endYear)
            .map(s => {
                const regionalData = forestData.find(f => f.year === s.annee);
                const regional_surface = regionalData ? regionalData.surface_ha : s.surface_ha * 20; // Fallback
                return { 
                    year: s.annee, 
                    surface_ha: s.surface_ha, 
                    regional_surface: regional_surface 
                };
            })
            .sort((a, b) => a.year - b.year);
            
        // Si le filtrage ne donne pas assez de données (ex: 1 seule année)
        // on se rabat sur l'historique complet pour éviter un graphique vide.
        if (dataForChart.length < 2) {
             dataForChart = surfaces.map(s => {
                const regionalData = forestData.find(f => f.year === s.annee);
                const regional_surface = regionalData ? regionalData.surface_ha : s.surface_ha * 20;
                return { year: s.annee, surface_ha: s.surface_ha, regional_surface: regional_surface };
             }).sort((a, b) => a.year - b.year);
        }

    } else {
        // CAS 2: Aucune comparaison active (pas d'années sélectionnées).
        // Nous montrons l'historique complet par défaut.
        dataForChart = surfaces.map(s => {
            const regionalData = forestData.find(f => f.year === s.annee);
            const regional_surface = regionalData ? regionalData.surface_ha : s.surface_ha * 20; // Fallback
            return {
                year: s.annee,
                surface_ha: s.surface_ha,
                regional_surface: regional_surface
            };
        }).sort((a, b) => a.year - b.year);
    }
    
    // Envoyer les données (filtrées ou complètes) au graphique
    showCommuneChartWithData(communeName, dataForChart);
}

/**
 * Logique de comparaison visuelle sur la carte.
 */
function performMapComparison() {
    const startYear = parseInt(document.getElementById("mapStartYear").value);
    const endYear = parseInt(document.getElementById("mapEndYear").value);

    if (!startYear || !endYear || startYear >= endYear) {
        showCustomAlert("Veuillez sélectionner deux années valides (début < fin).", "warning");
        return;
    }

    let stats = { losses: 0, gains: 0, stable: 0 };
    let netChange = 0;

    if (!communesLayer) {
        showCustomAlert("Veuillez d'abord charger les communes.", "error");
        return;
    }

    communesLayer.eachLayer(layer => {
        const props = layer.feature.properties;
        const surfaces = props.surfaces || [];
        let fillColor = "#cccccc"; // Couleur par défaut (pas de données)

        if (surfaces.length > 0) {
            const startData = surfaces.find(s => s.annee === startYear);
            const endData = surfaces.find(s => s.annee === endYear);

            if (startData && endData) {
                const diff = endData.surface_ha - startData.surface_ha;
                const percent = (diff / startData.surface_ha) * 100;
                netChange += diff;

                // Seuils de couleur
                if (percent < -5) {
                    fillColor = "#ef4444"; // Perte (n'importe quelle perte) → Rouge
                    stats.losses++;
                } else if (percent > 5) {
                    fillColor = "#3b82f6"; // Gain (n'importe quel gain) → Bleu
                    stats.gains++;
                } else {
                    fillColor = "#cccccc"; // Stable → Gris
                    stats.stable++;
                }
            }
        }
        layer.setStyle({ fillColor: fillColor, fillOpacity: 0.7 });
    });

    // Mettre à jour l'UI (défini dans ui.js)
    updateComparisonStats(startYear, endYear, netChange, stats);
    showMapAlert(`Comparaison ${startYear} → ${endYear} appliquée.`, 'success');
}

function resetMapView() {
    // Réinitialiser les styles
    if (communesLayer) {
        communesLayer.resetStyle();
        map.fitBounds(communesLayer.getBounds(), { padding: [20, 20] });
    } else {
        map.setView([-21.5, 47.1], 10);
    }

    // Réinitialiser l'UI
    document.getElementById('mapStartYear').value = '';
    document.getElementById('mapEndYear').value = '';
    document.getElementById('compareYears').disabled = true;
    document.getElementById('comparisonStats').classList.add('hidden');
    hideMapAlert();
    hideCommuneChart();
}

// ======= GRAPHIQUE DE COMMUNE (Logique d'affichage) =======

/**
 * Affiche la carte du graphique de commune avec les VRAIES données.
 */
function showCommuneChartWithData(communeName, communeData) {
    document.getElementById('communeChartCard').classList.remove('hidden');
    document.getElementById('selectedCommuneName').textContent = `Évolution - ${communeName}`;

    // Mettre à jour les stats de la commune
    updateCommuneStats(communeData);

    // Créer le graphique (défini dans charts.js)
    createCommuneChart(communeData, communeName);

    // Scroll vers le graphique
    document.getElementById('communeChartCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/**
 * Affiche la carte du graphique de commune (FALLBACK avec données simulées).
 */
function showCommuneChart(communeName, changeType, changeValue, intensity) {
    // Générer des données simulées
    const communeData = generateCommuneTimeSeries(communeName, changeType, changeValue);
    showCommuneChartWithData(communeName, communeData);
}

function hideCommuneChart() {
    document.getElementById('communeChartCard').classList.add('hidden');
    if (charts.commune) {
        charts.commune.destroy();
        charts.commune = null;
    }
}

/**
 * Met à jour les 4 boîtes de stats pour la commune sélectionnée.
 */
function updateCommuneStats(communeData) {
    if (communeData.length === 0) return;

    const initialArea = communeData[0].surface_ha;
    const finalArea = communeData[communeData.length - 1].surface_ha;
    const totalChange = finalArea - initialArea;
    const changePercent = (totalChange / initialArea) * 100;

    document.getElementById('communeInitialArea').textContent = `${initialArea.toLocaleString()} ha`;
    document.getElementById('communeFinalArea').textContent = `${finalArea.toLocaleString()} ha`;

    const changeEl = document.getElementById('communeChange');
    changeEl.textContent = `${totalChange > 0 ? '+' : ''}${totalChange.toLocaleString()} ha`;
    changeEl.className = `text-lg font-bold mt-1 ${totalChange < 0 ? 'text-red-700' : 'text-green-700'}`;

    const trendEl = document.getElementById('communeTrend');
    if (changePercent < -5) {
        trendEl.textContent = 'Décroissante';
        trendEl.className = 'text-lg font-bold mt-1 text-red-700';
    } else if (changePercent > 5) {
        trendEl.textContent = 'Croissante';
        trendEl.className = 'text-lg font-bold mt-1 text-green-700';
    } else {
        trendEl.textContent = 'Stable';
        trendEl.className = 'text-lg font-bold mt-1 text-blue-700';
    }
}

/**
 * Génère des données simulées (fallback).
 */
function generateCommuneTimeSeries(communeName, changeType, changeValue) {
    if (forestData.length === 0) return [];

    const years = forestData.map(d => d.year);
    const communeTimeSeries = [];
    const communeBasePercent = Math.random() * 0.05 + 0.01; // 1-6%

    years.forEach((year, index) => {
        const regionalSurface = forestData[index].surface_ha;
        let communeSurface;

        if (index === 0) {
            communeSurface = regionalSurface * communeBasePercent;
        } else {
            const prevCommuneSurface = communeTimeSeries[index - 1].surface_ha;
            const regionalChange = (forestData[index].surface_ha - forestData[index - 1].surface_ha) / forestData[index - 1].surface_ha;
            let communeChangeRate = regionalChange * (0.5 + Math.random()); // Tendance similaire

            if (changeType === 'loss') communeChangeRate = regionalChange * 1.5;
            if (changeType === 'gain') communeChangeRate = regionalChange * -0.5;

            communeSurface = prevCommuneSurface * (1 + communeChangeRate);
        }

        communeTimeSeries.push({
            year: year,
            surface_ha: Math.round(communeSurface),
            regional_surface: regionalSurface
        });
    });

    return communeTimeSeries;
}