// Fichier: js/export.js
// Gère toutes les fonctionnalités d'export (PDF, Excel, PNG).

function initializeExportEventListeners() {

    // Boutons de la section "Rapports"
    document.getElementById('exportPDF').addEventListener('click', exportToPDF);
    document.getElementById('exportCharts').addEventListener('click', exportCharts);
    document.getElementById('exportData').addEventListener('click', exportData);
    
    // Boutons spécifiques
    document.getElementById('exportCommunePDF').addEventListener('click', exportCommuneToPDF);
    document.getElementById('exportPredictionPDF').addEventListener('click', exportPredictionPDF);
}

/**
 * Exporte un rapport PDF complet (Dashboard + Analyses).
 */
async function exportToPDF() {
    if (typeof window.jspdf === 'undefined') {
        return showCustomAlert('Erreur: Bibliothèque jsPDF non chargée.', 'error');
    }
    if (forestData.length === 0) {
        return showCustomAlert('Veuillez charger les données avant d\'exporter.', 'warning');
    }
    
    const { jsPDF } = window.jspdf;
    showCustomAlert('Génération du rapport PDF en cours...', 'info');

    try {
        const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
        
        // --- Page de Titre ---
        pdf.setFontSize(24);
        pdf.setTextColor('#14532D'); // Vert foncé
        pdf.text('Rapport d\'Analyse Forestière', 105, 40, { align: 'center' });
        pdf.setFontSize(18);
        pdf.setTextColor('#16A34A'); // Vert
        pdf.text('Région Haute-Matsiatra', 105, 55, { align: 'center' });
        pdf.setFontSize(10);
        pdf.setTextColor(100);
        pdf.text(`Généré le: ${new Date().toLocaleDateString('fr-FR')}`, 105, 70, { align: 'center' });

        // --- Résumé Exécutif ---
        const firstYear = forestData[0].year;
        const lastYear = forestData[forestData.length - 1].year;
        const firstSurface = forestData[0].surface_ha;
        const lastSurface = forestData[forestData.length - 1].surface_ha;
        
        pdf.setFontSize(12);
        pdf.setTextColor(0);
        pdf.text('Résumé Exécutif', 20, 90);
        pdf.text(`Période: ${firstYear} - ${lastYear}`, 20, 100);
        pdf.text(`Surface initiale: ${firstSurface.toLocaleString()} ha`, 20, 107);
        pdf.text(`Surface finale: ${lastSurface.toLocaleString()} ha`, 20, 114);
        
        const totalLoss = firstSurface - lastSurface;
        const lossPerc = (totalLoss / firstSurface * 100);
        pdf.setTextColor(totalLoss > 0 ? '#dc2626' : '#16A34A');
        pdf.text(`Changement net: ${totalLoss.toLocaleString()} ha (${lossPerc.toFixed(1)}%)`, 20, 121);
        
        // --- Graphiques ---
        pdf.addPage();
        pdf.setTextColor(0);
        pdf.setFontSize(16);
        pdf.text('Analyses Graphiques', 20, 20);
        
        // Graphique 1: Évolution principale
        const mainChartImg = document.getElementById('timeSeriesChart').toDataURL('image/png', 1.0);
        pdf.setFontSize(12);
        pdf.text('Évolution de la Couverture Forestière', 20, 35);
        pdf.addImage(mainChartImg, 'PNG', 20, 40, 170, 85);

        // Graphique 2: Taux de déforestation
        const defChartImg = document.getElementById('deforestationChart').toDataURL('image/png', 1.0);
        pdf.text('Taux de Déforestation Annuel', 20, 140);
        pdf.addImage(defChartImg, 'PNG', 20, 145, 170, 85);
        
        // --- Données brutes (Tableau) ---
        pdf.addPage();
        pdf.setFontSize(16);
        pdf.text('Données Détaillées', 20, 20);
        
        // Entêtes
        pdf.setFontSize(10);
        pdf.setFont('helvetica', 'bold');
        pdf.text('Année', 20, 35);
        pdf.text('Surface (ha)', 50, 35);
        pdf.text('Variation (ha)', 90, 35);
        pdf.text('Variation (%)', 130, 35);
        pdf.line(20, 37, 180, 37);
        
        // Lignes
        pdf.setFont('helvetica', 'normal');
        let y = 43;
        forestData.forEach((data, index) => {
            if (y > 270) { // Saut de page
                pdf.addPage();
                y = 20;
            }
            let lossHa = '';
            let lossPct = '';
            if (index > 0) {
                const prev = forestData[index - 1].surface_ha;
                const change = data.surface_ha - prev;
                lossHa = change.toLocaleString();
                lossPct = (change / prev * 100).toFixed(1) + '%';
            }
            pdf.text(data.year.toString(), 20, y);
            pdf.text(data.surface_ha.toLocaleString(), 50, y);
            pdf.text(lossHa, 90, y);
            pdf.text(lossPct, 130, y);
            y += 7;
        });

        // --- Sauvegarde ---
        pdf.save(`Rapport-Forestier-Haute-Matsiatra-${new Date().toISOString().split('T')[0]}.pdf`);
        showCustomAlert('Rapport PDF généré avec succès ! 🎉', 'success');

    } catch (e) {
        console.error('Erreur export PDF:', e);
        showCustomAlert(`Erreur lors de la génération du PDF: ${e.message}`, 'error');
    }
}

/**
 * Exporte les graphiques visibles au format PNG.
 */
async function exportCharts() {
    showCustomAlert('Exportation des graphiques PNG...', 'info');
    try {
        const chartsToExport = [
            { id: 'timeSeriesChart', name: 'evolution-globale.png' },
            { id: 'deforestationChart', name: 'taux-deforestation.png' },
            { id: 'predictionChart', name: 'prediction-dashboard.png' }
        ];

        for (const chart of chartsToExport) {
            const canvas = document.getElementById(chart.id);
            if (canvas) {
                const link = document.createElement('a');
                link.download = chart.name;
                link.href = canvas.toDataURL('image/png');
                link.click();
                await new Promise(r => setTimeout(r, 200)); // Laisse le temps au navigateur
            }
        }
        showCustomAlert('Graphiques exportés avec succès !', 'success');
    } catch (e) {
        showCustomAlert(`Erreur lors de l'export PNG: ${e.message}`, 'error');
    }
}

/**
 * Exporte les données brutes au format Excel (XLSX).
 */
function exportData() {
    if (typeof window.XLSX === 'undefined') {
        return showCustomAlert('Erreur: Bibliothèque XLSX non chargée.', 'error');
    }
    if (forestData.length === 0) {
        return showCustomAlert('Veuillez charger les données avant d\'exporter.', 'warning');
    }

    showCustomAlert('Génération du fichier Excel...', 'info');
    
    try {
        // Préparer les données
        const dataToExport = [];
        dataToExport.push(['Année', 'Surface (ha)', 'Variation (ha)', 'Variation (%)']);
        
        forestData.forEach((data, index) => {
            let lossHa = null;
            let lossPct = null;
            if (index > 0) {
                const prev = forestData[index - 1].surface_ha;
                lossHa = data.surface_ha - prev;
                lossPct = (lossHa / prev);
            }
            dataToExport.push([data.year, data.surface_ha, lossHa, lossPct]);
        });
        
        const wb = XLSX.utils.book_new();
        const ws = XLSX.utils.aoa_to_sheet(dataToExport);
        
        // Formater les colonnes
        ws['!cols'] = [{ wch: 10 }, { wch: 18 }, { wch: 18 }, { wch: 15 }];
        // Appliquer le format pourcentage
        for (let i = 2; i <= dataToExport.length; i++) {
            const cellRef = XLSX.utils.encode_cell({ r: i - 1, c: 3 });
            if (ws[cellRef]) ws[cellRef].z = '0.00%';
        }
        
        XLSX.utils.book_append_sheet(wb, ws, 'Données Forestières');
        
        XLSX.writeFile(wb, `Donnees-Forestieres-${new Date().toISOString().split('T')[0]}.xlsx`);
        showCustomAlert('Fichier Excel généré avec succès ! 📊', 'success');

    } catch (e) {
        console.error('Erreur export Excel:', e);
        showCustomAlert(`Erreur lors de la génération Excel: ${e.message}`, 'error');
    }
}

/**
 * Exporte un PDF spécifique pour la commune sélectionnée.
 */
async function exportCommuneToPDF() {
    if (typeof window.jspdf === 'undefined') {
        return showCustomAlert('Erreur: Bibliothèque jsPDF non chargée.', 'error');
    }
    if (!charts.commune) {
         return showCustomAlert("Veuillez sélectionner une commune sur la carte d'abord.', 'warning");
    }

    const { jsPDF } = window.jspdf;
    const communeName = document.getElementById('selectedCommuneName').textContent.replace('Évolution - ', '');
    showCustomAlert(`Génération du PDF pour ${communeName}...`, 'info');
    
    try {
        const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
        
        pdf.setFontSize(22);
        pdf.setTextColor('#14532D');
        pdf.text(`Rapport de Commune: ${communeName}`, 105, 30, { align: 'center' });
        
        // Ajouter les statistiques
        pdf.setFontSize(12);
        pdf.setTextColor(0);
        pdf.text(`Surface Initiale: ${document.getElementById('communeInitialArea').textContent}`, 20, 50);
        pdf.text(`Surface Finale: ${document.getElementById('communeFinalArea').textContent}`, 20, 57);
        pdf.text(`Changement net: ${document.getElementById('communeChange').textContent}`, 20, 64);
        pdf.text(`Tendance: ${document.getElementById('communeTrend').textContent}`, 20, 71);

        // Ajouter le graphique
        const chartImg = document.getElementById('communeChart').toDataURL('image/png', 1.0);
        pdf.addImage(chartImg, 'PNG', 20, 90, 170, 100);

        pdf.save(`Rapport-Commune-${communeName.replace(/ /g, '_')}.pdf`);
        showCustomAlert('Rapport de commune généré !', 'success');
    } catch (e) {
        showCustomAlert(`Erreur PDF commune: ${e.message}`, 'error');
    }
}

/**
 * Exporte un PDF spécifique pour la section "Prédictions".
 */
async function exportPredictionPDF() {
    if (typeof window.jspdf === 'undefined') {
        return showCustomAlert('Erreur: Bibliothèque jsPDF non chargée.', 'error');
    }
    if (!predictionData) {
         return showCustomAlert('Veuillez d\'abord générer une prédiction.', 'warning');
    }
    
    const { jsPDF } = window.jspdf;
    showCustomAlert('Génération du rapport de prédictions...', 'info');
    
    try {
        const pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
        
        pdf.setFontSize(22);
        pdf.setTextColor('#14532D');
        pdf.text('Rapport de Prédictions Forestières', 105, 30, { align: 'center' });
        
        // Configuration utilisée
        pdf.setFontSize(12);
        pdf.setTextColor(0);
        pdf.text(`Modèle: ${currentPredictionConfig.model}`, 20, 50);
        pdf.text(`Horizon: ${currentPredictionConfig.horizon} ans`, 20, 57);
        
        // Métriques clés
        pdf.text(`Prédiction 2030 (Baseline): ${document.getElementById('prediction2030').textContent}`, 20, 70);
        pdf.text(`Année critique (seuil 10%): ${document.getElementById('criticalYear').textContent}`, 20, 77);
        pdf.text(`Perte annuelle prédite: ${document.getElementById('averageLossRate').textContent}`, 20, 84);

        // Graphique principal des prédictions
        const chartImg = document.getElementById('mainPredictionChart').toDataURL('image/png', 1.0);
        pdf.addImage(chartImg, 'PNG', 20, 100, 170, 100);

        // Graphique de confiance
        const confImg = document.getElementById('confidenceChart').toDataURL('image/png', 1.0);
        pdf.addImage(confImg, 'PNG', 20, 205, 170, 70);

        pdf.save(`Rapport-Predictions-Forestieres.pdf`);
        showCustomAlert('Rapport de prédictions généré !', 'success');
    } catch (e) {
        showCustomAlert(`Erreur PDF prédictions: ${e.message}`, 'error');
    }
}