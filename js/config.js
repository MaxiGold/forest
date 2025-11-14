// ========= CONFIG API =========
const API_BASE = "http://127.0.0.1:8000";
const PREDICTION_API_BASE = "http://127.0.0.1:8000"; // ou API_BASE

// ======= VARIABLES GLOBALES =======
let forestData = [];
let communesLayer = null;
let charts = {};
let map = null;
let mapMarkers = [];
let predictionData = null;
let currentPredictionConfig = {};