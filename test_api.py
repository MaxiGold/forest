from fastapi import FastAPI, HTTPException
from fastapi.responses import JSONResponse
import psycopg2
import psycopg2.extras
from fastapi.middleware.cors import CORSMiddleware

# =========================
# CONFIG
# =========================
def get_connection():
    return psycopg2.connect(
        dbname="forest_db",      # vérifie bien le nom exact de ta base
        user="postgres",         # adapte ton utilisateur
        password="admin",        # adapte ton mot de passe
        host="localhost",
        port="5432"
    )

app = FastAPI(title="Forest DB API", version="1.0")

# Activer CORS pour autoriser ton front (HTML/JS) à interroger l'API
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # à restreindre si nécessaire
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# =========================
# ENDPOINTS GLOBAL
# =========================

@app.get("/forest")
def get_forest_data():
    try:
        conn = get_connection()
        cur = conn.cursor()

        cur.execute("""
            SELECT annee, SUM(surface_ha) AS surface_ha
            FROM forest_data
            WHERE annee IS NOT NULL
            GROUP BY annee
            ORDER BY annee;
        """)

        rows = cur.fetchall()
        cur.close()
        conn.close()

        # 🔹 ici j’utilise "annee" comme dans ton Excel
        results = [
            {"annee": row[0], "surface_ha": float(row[1])}
            for row in rows
        ]
        return results

    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))

# =========================
# ENDPOINTS COMMUNES
# =========================

@app.get("/communes")
def get_communes_geojson():
    """
    Retourne uniquement les limites administratives des communes (GeoJSON)
    """
    try:
        conn = get_connection()
        cur = conn.cursor()

        cur.execute("""
            SELECT jsonb_build_object(
                'type',     'FeatureCollection',
                'features', jsonb_agg(feature)
            )
            FROM (
                SELECT jsonb_build_object(
                    'type',       'Feature',
                    'geometry',   ST_AsGeoJSON(geom)::jsonb,
                    'properties', jsonb_build_object(
                        'id', id,
                        'commune', commune,
                        'district', district,
                        'region', region,
                        'province', province,
                        'pays', pays
                    )
                ) AS feature
                FROM communes_forest
            ) features;
        """)

        geojson = cur.fetchone()[0]
        cur.close()
        conn.close()
        return geojson

    except Exception as e:
        import traceback
        print("Erreur /communes:", traceback.format_exc())
        raise HTTPException(status_code=500, detail=str(e))



# =========================
# ENDPOINTS LIMITES ADMINISTRATIVES DES COMMUNES PAR ANNEE
# =========================

@app.get("/communes/full")
def get_communes_full():
    try:
        conn = get_connection()
        cur = conn.cursor()

        # Requête GeoJSON avec jointure + agrégat JSON
        cur.execute("""
            SELECT jsonb_build_object(
                'type',     'FeatureCollection',
                'features', jsonb_agg(feature)
            )
            FROM (
                SELECT jsonb_build_object(
                    'type',       'Feature',
                    'geometry',   ST_AsGeoJSON(c.geom)::jsonb,
                    'properties', jsonb_build_object(
                        'id', c.id,
                        'commune', c.commune,
                        'district', c.district,
                        'region', c.region,
                        'surfaces', COALESCE(jsonb_agg(
                            jsonb_build_object(
                                'annee', f.annee,
                                'surface_ha', f.surface_ha,
                                'surface_m2', f.surface_m2
                            )
                            ORDER BY f.annee
                        ) FILTER (WHERE f.annee IS NOT NULL), '[]'::jsonb)
                    )
                ) AS feature
                FROM communes_forest c
                LEFT JOIN forest_data f
                ON c.commune = f.commune
                GROUP BY c.id, c.geom, c.commune, c.district, c.region
            ) features;
        """)

        geojson = cur.fetchone()[0]
        cur.close()
        conn.close()
        return geojson 

    except Exception as e:
        import traceback
        print("Erreur /communes/full:", traceback.format_exc())
        raise HTTPException(status_code=500, detail=str(e))



