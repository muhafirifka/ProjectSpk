from fastapi import FastAPI
from pydantic import BaseModel

import joblib
import numpy as np

# ================= FASTAPI =================

app = FastAPI()

# ================= LOAD MODEL =================

model = joblib.load("model_sarpras.pkl")

scaler = joblib.load("scaler_sarpras.pkl")

# ================= INPUT =================

class SarprasInput(BaseModel):

    nama:str
    kondisi:float
    ketersediaan:float
    penggunaan:float
    pengaruh:float

# ================= ROOT =================

@app.get("/")

def root():

    return {

        "message":"API Machine Learning Aktif"

    }

# ================= PREDIKSI =================

@app.post("/prediksi")

def prediksi(data:SarprasInput):

    X = np.array([[
        data.kondisi,
        data.ketersediaan,
        data.penggunaan,
        data.pengaruh
    ]])

    X_scaled = scaler.transform(X)

    label = int(
        model.predict(X_scaled)[0]
    )

    probabilitas = float(
        model.predict_proba(X_scaled)[0][label]
    )

    keterangan = (
        "Direkomendasikan"
        if label == 1
        else "Tidak Direkomendasikan"
    )

    return {

        "nama":data.nama,
        "label":label,
        "probabilitas":round(probabilitas,4),
        "keterangan":keterangan

    }