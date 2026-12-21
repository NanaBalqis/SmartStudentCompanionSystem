import pandas as pd
import os
from sklearn.preprocessing import LabelEncoder, MinMaxScaler
import joblib

# =========================
# PATH SETUP
# =========================
base_dir = os.path.dirname(__file__)

input_path = os.path.join(base_dir, "..", "data", "student_lifestyle_dataset.csv")
output_path = os.path.join(base_dir, "..", "data", "processed.csv")
encoder_path = os.path.join(base_dir, "..", "label_encoders.pkl")
scaler_path = os.path.join(base_dir, "..", "scaler.pkl")

# =========================
# LOAD DATA
# =========================
df = pd.read_csv(input_path)

print("Original shape:", df.shape)
print("\nOriginal columns:", list(df.columns))

# =========================
# 1. DATA CLEANING
# =========================
print("\nMissing values before cleaning:\n", df.isnull().sum())

df = df.drop_duplicates()
df = df.dropna()

print("\nAfter cleaning shape:", df.shape)

# =========================
# 2. REMOVE USELESS COLUMNS
# =========================
useless_cols = ["Student_ID"]

for col in useless_cols:
    if col in df.columns:
        df = df.drop(columns=[col])
        print(f"Removed column: {col}")

print("\nColumns after removing useless columns:", list(df.columns))

# =========================
# 3. ENCODING
# =========================
target_column = "Stress_Level"

le_dict = {}

# Encode non-target categorical columns normally
categorical_cols = df.select_dtypes(include=["object"]).columns.tolist()
if target_column in categorical_cols:
    categorical_cols.remove(target_column)

for col in categorical_cols:
    le = LabelEncoder()
    df[col] = le.fit_transform(df[col])
    le_dict[col] = le

print("\nEncoding completed for non-target categorical columns:", categorical_cols)

# =========================
# 4. MANUAL TARGET MAPPING
# =========================
stress_map = {
    "Low": 0,
    "Moderate": 1,
    "High": 2
}

df[target_column] = df[target_column].map(stress_map)

print("\nStress_Level mapping used:")
for k, v in stress_map.items():
    print(f"{k} -> {v}")

# Save the target mapping too
le_dict["Stress_Level"] = stress_map

# =========================
# 5. NORMALIZATION
# =========================
feature_cols = df.drop(columns=[target_column]).columns

scaler = MinMaxScaler()
df[feature_cols] = scaler.fit_transform(df[feature_cols])

print("\nNormalization applied using MinMaxScaler (0 to 1).")

# =========================
# 6. SAVE OUTPUT
# =========================
df.to_csv(output_path, index=False)
joblib.dump(le_dict, encoder_path)
joblib.dump(scaler, scaler_path)

print("\n========================")
print("PREPROCESSING COMPLETE")
print("========================")
print("Saved dataset:", output_path)
print("Saved label encoders:", encoder_path)
print("Saved scaler:", scaler_path)
print("Final shape:", df.shape)
print("\nFinal columns:", list(df.columns))
print("\nSample rows:")
print(df.head())