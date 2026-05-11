import pandas as pd

from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import accuracy_score
from sklearn.preprocessing import StandardScaler

import joblib

# ================= LOAD CSV =================

data = pd.read_csv(
    "data_sarpras.csv",
    header=None
)

# ================= SPLIT KOLOM CSV =================

data = data[0].str.split(",", expand=True)

# ================= NAMA KOLOM =================

data.columns = [
    'nama',
    'kondisi',
    'ketersediaan',
    'penggunaan',
    'pengaruh',
    'label'
]

# ================= HAPUS HEADER CSV =================

data = data.iloc[1:]

# ================= UBAH KE NUMERIK =================

data['kondisi'] = data['kondisi'].astype(int)
data['ketersediaan'] = data['ketersediaan'].astype(int)
data['penggunaan'] = data['penggunaan'].astype(int)
data['pengaruh'] = data['pengaruh'].astype(int)
data['label'] = data['label'].astype(int)

# ================= FITUR =================

X = data[['kondisi','ketersediaan','penggunaan','pengaruh']]

y = data['label']

# ================= SCALING =================

scaler = StandardScaler()

X_scaled = scaler.fit_transform(X)

# ================= SPLIT DATA =================

X_train, X_test, y_train, y_test = train_test_split(
    X_scaled,
    y,
    test_size=0.2,
    random_state=42
)

# ================= TRAIN MODEL =================

model = RandomForestClassifier(
    n_estimators=100,
    random_state=42
)

model.fit(X_train, y_train)

# ================= PREDIKSI =================

y_pred = model.predict(X_test)

# ================= AKURASI =================

akurasi = accuracy_score(y_test, y_pred)

print("\n===== HASIL EVALUASI =====")
print("Akurasi:", akurasi * 100, "%")

# ================= SIMPAN MODEL =================

joblib.dump(model, "model_sarpras.pkl")

joblib.dump(scaler, "scaler_sarpras.pkl")

print("\nModel berhasil disimpan!")
print("model_sarpras.pkl berhasil dibuat")
print("scaler_sarpras.pkl berhasil dibuat")