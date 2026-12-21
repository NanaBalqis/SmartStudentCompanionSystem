import pandas as pd
import os
import numpy as np

from sklearn.model_selection import train_test_split
from sklearn.metrics import classification_report, confusion_matrix

import tensorflow as tf
from tensorflow.keras.models import Sequential
from tensorflow.keras.layers import Input, Dense, Dropout

# =========================
# PATH SETUP
# =========================
base_dir = os.path.dirname(__file__)
input_path = os.path.join(base_dir, "..", "data", "processed.csv")
model_dir = os.path.join(base_dir, "..", "models")

os.makedirs(model_dir, exist_ok=True)

# =========================
# LOAD DATA
# =========================
df = pd.read_csv(input_path)

target_column = "Stress_Level"

X = df.drop(columns=[target_column]).values
y = df[target_column].values

print("\n========================")
print("DATA INFO")
print("========================")
print("Dataset shape:", df.shape)
print("Feature shape:", X.shape)

# =========================
# CLASS DISTRIBUTION
# =========================
print("\nClass Distribution:")
unique, counts = np.unique(y, return_counts=True)
for c, n in zip(unique, counts):
    print(f"Class {c}: {n}")

# =========================
# TRAIN / VALIDATION / TEST SPLIT
# =========================
X_temp, X_test, y_temp, y_test = train_test_split(
    X,
    y,
    test_size=0.15,
    random_state=42,
    stratify=y
)

X_train, X_val, y_train, y_val = train_test_split(
    X_temp,
    y_temp,
    test_size=0.1765,   # gives ~15% overall validation
    random_state=42,
    stratify=y_temp
)

print("\nTrain shape:", X_train.shape)
print("Validation shape:", X_val.shape)
print("Test shape:", X_test.shape)

# =========================
# BUILD DNN MODEL
# =========================
model = Sequential([
    Input(shape=(X_train.shape[1],)),
    Dense(64, activation="relu"),
    Dropout(0.3),

    Dense(32, activation="relu"),
    Dropout(0.2),

    Dense(16, activation="relu"),

    Dense(len(np.unique(y)), activation="softmax")
])

model.compile(
    optimizer="adam",
    loss="sparse_categorical_crossentropy",
    metrics=["accuracy"]
)

print("\n========================")
print("MODEL SUMMARY")
print("========================")
model.summary()

# =========================
# TRAIN MODEL
# =========================
print("\nTraining started...\n")

history = model.fit(
    X_train,
    y_train,
    epochs=100,
    batch_size=32,
    validation_data=(X_val, y_val),
    verbose=1
)

# =========================
# FINAL EVALUATION ON TEST SET
# =========================
loss, accuracy = model.evaluate(X_test, y_test, verbose=0)

print("\n========================")
print("RESULTS")
print("========================")
print("Test Accuracy:", round(accuracy, 4))
print("Test Loss:", round(loss, 4))

# =========================
# PREDICTION REPORT
# =========================
y_pred = np.argmax(model.predict(X_test), axis=1)

print("\nClassification Report:")
print(classification_report(y_test, y_pred))

print("\nConfusion Matrix:")
print(confusion_matrix(y_test, y_pred))

# =========================
# SAVE MODEL
# =========================
model_path = os.path.join(model_dir, "dnn_model.keras")
model.save(model_path)

print("\n========================")
print("MODEL SAVED")
print("========================")
print("Saved to:", model_path)