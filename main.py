from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware

# Importer tes deux apps
import test_api
import forest_predictions_api

# Nouvelle app principale
app = FastAPI(
    title="Forest Analytics Unified API",
    version="1.0.0",
    description="API fusionnée (PostGIS + Prédictions ML)"
)
 
# CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Monter les deux sous-apps
app.mount("/db", test_api.app)      # ex: accessible via /db/forest, /db/communes
app.mount("/pred", forest_predictions_api.app)  # ex: /pred/predict, etc.

# Endpoint racine
@app.get("/")
def root():
    return {
        "message": "🌍 API Fusionnée - Forest Analytics",
        "endpoints": {
            "base_data": "/db/*",
            "predictions": "/pred/*"
        }
    }

# Main
if __name__ == "__main__":
    import uvicorn
    uvicorn.run("main:app", host="127.0.0.1", port=8000, reload=True)
