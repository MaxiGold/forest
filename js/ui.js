// Fichier: js/ui.js
// Gère toutes les mises à jour de l'interface utilisateur (DOM).

// ======= MISE À JOUR DE L'INTERFACE GLOBALE =======

function updateDataStatus() {
    if (forestData.length > 0) {
        const minYear = Math.min(...forestData.map(d => d.year));
        const maxYear = Math.max(...forestData.map(d => d.year));
        document.getElementById('dataStatus').textContent = `${forestData.length} années (${minYear}-${maxYear})`;
        document.getElementById('dbStatus').innerHTML = `<i class="fas fa-check-circle text-green-500 mr-2"></i> Données chargées (${forestData.length} lignes)`;
    } else {
        document.getElementById('dataStatus').textContent = 'Non chargées';
        document.getElementById('dbStatus').innerHTML = `<i class="fas fa-info-circle mr-2"></i> En attente...`;
    }
}

function showDataDependentElements() {
    document.getElementById('metricsCards').classList.remove('hidden');
    document.getElementById('mainChart').classList.remove('hidden');

    updateMetrics();
    populateYearSelectors();
    updateRegionStats();
}

function updateMetrics() {
    if (forestData.length === 0) return;

    const totalArea = forestData[forestData.length - 1].surface_ha;
    const firstArea = forestData[0].surface_ha;
    const avgLoss = ((firstArea - totalArea) / firstArea * 100);
    const minYear = Math.min(...forestData.map(d => d.year));
    const maxYear = Math.max(...forestData.map(d => d.year));

    document.getElementById('totalArea').textContent = `${totalArea.toLocaleString()} ha`;
    document.getElementById('avgLoss').textContent = `${avgLoss.toFixed(1)}%`;
    document.getElementById('dataPeriod').textContent = `${minYear}-${maxYear}`;

    // Utilise la fonction de prédiction simple (définie dans charts.js)
    const prediction = predictFutureValue(2025); 
    document.getElementById('prediction2025').textContent = `${prediction.toLocaleString()} ha`;
}

function updateRegionStats() {
    if (forestData.length > 0) {
        document.getElementById('regionVisitors').textContent = forestData.length;
        document.getElementById('regionOnline').textContent = '1'; // Stat de test
        document.getElementById('regionSales').textContent = forestData.length; // Stat de test
    }
}

function populateYearSelectors() {
    const years = forestData.map(d => d.year).sort();
    const selectors = ['startYear', 'endYear'];

    selectors.forEach(selectorId => {
        const selector = document.getElementById(selectorId);
        selector.innerHTML = '';

        years.forEach(year => {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            selector.appendChild(option);
        });

        if (selectorId === 'startYear') selector.value = years[0];
        if (selectorId === 'endYear') selector.value = years[years.length - 1];
    });
}

function populateMapYearSelectors() {
    const years = forestData.map(d => d.year).sort();
    const selectors = ['mapStartYear', 'mapEndYear'];

    selectors.forEach(selectorId => {
        const selector = document.getElementById(selectorId);
        selector.innerHTML = '<option value="">Sélectionnez une année</option>';

        years.forEach(year => {
            const option = document.createElement('option');
            option.value = year;
            option.textContent = year;
            selector.appendChild(option);
        });
    });
}

function enableExportButtons() {
    document.getElementById('exportPDF').disabled = false;
    document.getElementById('exportCharts').disabled = false;
    document.getElementById('exportData').disabled = false;
}

// ======= SECTION ANALYSES =======

function applyFilters() {
    const startYear = parseInt(document.getElementById('startYear').value);
    const endYear = parseInt(document.getElementById('endYear').value);

    if (startYear && endYear && startYear > endYear) {
        showCustomAlert('L\'année de début doit être antérieure à l\'année de fin.', 'error');
        return;
    }

    const filteredData = forestData.filter(d =>
        (!startYear || d.year >= startYear) &&
        (!endYear || d.year <= endYear)
    );

    if (filteredData.length === 0) {
        showCustomAlert('Aucune donnée trouvée pour la période sélectionnée.', 'error');
        return;
    }

    console.log('🔍 Données filtrées:', filteredData);

    updateChartsWithFilteredData(filteredData); // Défini dans charts.js
    updateStatsWithFilteredData(filteredData);

    showCustomAlert(`Filtres appliqués avec succès ! ${filteredData.length} années analysées.`, 'success');
}

function updateAdvancedStats() {
    if (forestData.length < 2) return;
    updateStatsWithFilteredData(forestData);
}

function updateStatsWithFilteredData(data) {
    if (data.length < 2) return;

    const firstSurface = data[0].surface_ha;
    const lastSurface = data[data.length - 1].surface_ha;
    const totalYears = data[data.length - 1].year - data[0].year;
    
    // Taux de déforestation annuel
    const annualRate = (totalYears > 0) ? ((firstSurface - lastSurface) / firstSurface / totalYears * 100) : 0;

    // Perte totale
    const totalLoss = firstSurface - lastSurface;

    // Année de perte maximale
    let maxLoss = 0;
    let maxLossYear = '';
    for (let i = 1; i < data.length; i++) {
        const loss = data[i - 1].surface_ha - data[i].surface_ha;
        if (loss > maxLoss) {
            maxLoss = loss;
            maxLossYear = data[i].year;
        }
    }

    const trend = annualRate > 0 ? 'Décroissante' : (annualRate < 0 ? 'Croissante' : 'Stable');

    document.getElementById('deforestationRate').textContent = `${annualRate.toFixed(2)}% par an`;
    document.getElementById('totalLoss').textContent = `${totalLoss.toLocaleString()} ha`;
    document.getElementById('maxLossYear').textContent = maxLossYear || 'N/A';
    document.getElementById('trend').textContent = trend;
}

// ======= SECTION RAPPORTS =======

function updateExecutiveSummary() {
    if (forestData.length === 0) {
        document.getElementById('executiveSummary').innerHTML = 'Chargez des données pour générer le résumé...';
        return;
    }
    
    const firstYear = forestData[0].year;
    const lastYear = forestData[forestData.length - 1].year;
    const firstSurface = forestData[0].surface_ha;
    const lastSurface = forestData[forestData.length - 1].surface_ha;
    const totalLoss = firstSurface - lastSurface;
    const lossPercentage = (totalLoss / firstSurface * 100);

    const summary = `
        <div class="space-y-3">
            <div class="flex justify-between items-center py-2 border-b">
                <span class="font-medium">Période d'analyse :</span>
                <span class="text-blue-600 dark:text-blue-400">${firstYear} - ${lastYear}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b">
                <span class="font-medium">Surface initiale :</span>
                <span class="text-green-600 dark:text-green-400">${firstSurface.toLocaleString()} ha</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b">
                <span class="font-medium">Surface actuelle :</span>
                <span class="text-orange-600 dark:text-orange-400">${lastSurface.toLocaleString()} ha</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b">
                <span class="font-medium">Perte totale :</span>
                <span class="text-red-600 dark:text-red-400">${totalLoss.toLocaleString()} ha (${lossPercentage.toFixed(1)}%)</span>
            </div>
            </div>
    `;
    document.getElementById('executiveSummary').innerHTML = summary;
}

function populateResultsTable() {
    const tbody = document.getElementById('resultsTableBody');
    tbody.innerHTML = '';

    if (forestData.length === 0) {
        tbody.innerHTML = `<tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Aucune donnée disponible</td></tr>`;
        return;
    }

    forestData.forEach((data, index) => {
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 dark:hover:bg-gray-700';

        let variation = '';
        let loss = '';
        let variationClass = '';

        if (index > 0) {
            const prevSurface = forestData[index - 1].surface_ha;
            const currentSurface = data.surface_ha;
            const variationPct = ((currentSurface - prevSurface) / prevSurface * 100);
            const lossHa = prevSurface - currentSurface;

            variation = `${variationPct >= 0 ? '+' : ''}${variationPct.toFixed(2)}%`;
            loss = `${lossHa.toFixed(0)} ha`;
            variationClass = variationPct < 0 ? 'text-red-600' : 'text-green-600';
        } else {
            variation = '-';
            loss = '-';
        }

        row.innerHTML = `
            <td class="px-6 py-4">${data.year}</td>
            <td class="px-6 py-4">${data.surface_ha.toLocaleString()}</td>
            <td class="px-6 py-4 ${variationClass}">${variation}</td>
            <td class="px-6 py-4">${loss}</td>
        `;
        tbody.appendChild(row);
    });
}

// ======= SECTION CARTE (UI-connexe) =======

function updateMapControls() {
    const startYear = document.getElementById('mapStartYear').value;
    const endYear = document.getElementById('mapEndYear').value;
    const compareBtn = document.getElementById('compareYears');

    if (startYear && endYear) {
        if (parseInt(startYear) >= parseInt(endYear)) {
            showMapAlert('L\'année de début doit être antérieure à l\'année de fin', 'warning');
            compareBtn.disabled = true;
        } else {
            compareBtn.disabled = false;
            hideMapAlert();
        }
    } else {
        compareBtn.disabled = true;
    }
}

function showMapAlert(message, type = 'info') {
    const alert = document.getElementById('comparisonAlert');
    // ... (logique pour styliser l'alerte)
    alert.innerHTML = `<i class="fas fa-info-circle mr-2"></i> ${message}`;
    alert.classList.remove('hidden');
}

function hideMapAlert() {
    document.getElementById('comparisonAlert').classList.add('hidden');
}

function updateMapStatus(startYear, endYear, change, changePercent) {
    const status = document.getElementById('mapStatus');
    // ... (logique pour styliser le statut)
    status.innerHTML = `Comparaison ${startYear} → ${endYear}: ${change.toLocaleString()} ha (${changePercent.toFixed(1)}%)`;
}

function updateComparisonStats(startYear, endYear, netChange, stats) {
    document.getElementById("comparisonStats").classList.remove("hidden");
    document.getElementById("periodText").textContent = `${startYear} → ${endYear}`;
    document.getElementById("lossCount").textContent = stats.losses;
    document.getElementById("gainCount").textContent = stats.gains;
    
    const netChangeEl = document.getElementById("netChange");
    netChangeEl.textContent = `${netChange > 0 ? '+' : ''}${netChange.toLocaleString()} ha`;
    netChangeEl.className = `text-lg font-semibold ${netChange < 0 ? 'text-red-600' : 'text-green-600'}`;
}

// ======= UTILITAIRES =======

function getCommuneName(props) {
    // Essayer les noms les plus probables
    const candidates = [
        props.commune, props.nom_commune, props.Commune,
        props.NOM_COM, props.NOM_COMM, props.NAME_4, props.NOM_4
    ];
    let name = candidates.find(v => typeof v === 'string' && v.trim().length > 0);
    return (name || `ID ${props.id}` || 'Commune inconnue').trim();
}

function showCustomAlert(message, type = 'info') {
    // Créer la modale d'alerte
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    
    const iconClass = type === 'success' ? 'fa-check-circle text-green-500' :
        type === 'error' ? 'fa-exclamation-triangle text-red-500' :
            'fa-info-circle text-blue-500';
    const title = type === 'success' ? 'Succès' : type === 'error' ? 'Erreur' : 'Information';

    modal.innerHTML = `
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl max-w-sm w-full mx-4">
            <div class="flex items-center mb-4">
                <i class="fas ${iconClass} mr-3 text-xl"></i>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">${title}</h3>
            </div>
            <p class="text-gray-700 dark:text-gray-300 mb-6">${message}</p>
            <div class="flex justify-end">
                <button class="px-6 py-2 bg-primary text-white hover:bg-primary/80 rounded-lg" onclick="this.closest('.fixed').remove()">OK</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);

    // Auto-fermeture pour succès/info
    if (type !== 'error') {
        setTimeout(() => {
            if (modal.parentNode) modal.remove();
        }, 4000);
    }
}