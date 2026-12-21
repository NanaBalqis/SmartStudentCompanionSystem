import os
import sys
import json
import numpy as np
import joblib

# =========================
# PATH SETUP
# =========================
base_dir = os.path.dirname(__file__)
model_path = os.path.join(base_dir, "..", "models", "manual_dnn_model.npz")
scaler_path = os.path.join(base_dir, "..", "scaler.pkl")

# =========================
# LOAD MODEL
# =========================
data = np.load(model_path)

W1, W2, W3 = data["W1"], data["W2"], data["W3"]
b1, b2, b3 = data["b1"], data["b2"], data["b3"]

# =========================
# LOAD SCALER
# =========================
scaler = joblib.load(scaler_path)

# =========================
# LABEL MAPPING
# =========================
label_map = {
    0: "Low",
    1: "Moderate",
    2: "High"
}

# =========================
# ACTIVATION FUNCTIONS
# =========================
def relu(x):
    return np.maximum(0, x)

def softmax(x):
    x = x - np.max(x, axis=1, keepdims=True)
    exp = np.exp(x)
    return exp / np.sum(exp, axis=1, keepdims=True)

# =========================
# PREDICT FUNCTION
# =========================
def predict(input_data):
    x = np.array(input_data, dtype=float).reshape(1, -1)

    # Apply SAME normalization used during preprocessing
    x = scaler.transform(x)

    z1 = x @ W1 + b1
    a1 = relu(z1)

    z2 = a1 @ W2 + b2
    a2 = relu(z2)

    z3 = a2 @ W3 + b3
    probs = softmax(z3)

    pred_class = int(np.argmax(probs, axis=1)[0])
    pred_label = label_map[pred_class]
    confidence = float(probs[0][pred_class])

    return pred_class, pred_label, confidence, probs[0]

# =========================
# CLI MODE
# =========================
if __name__ == "__main__":
    if len(sys.argv) == 7:
        try:
            input_data = [float(x) for x in sys.argv[1:7]]
            pred_class, pred_label, confidence, all_probs = predict(input_data)

            result = {
                "predicted_class": pred_class,
                "predicted_label": pred_label,
                "confidence": round(confidence, 6),
                "probabilities": [round(float(p), 6) for p in all_probs]
            }

            print(json.dumps(result))
        except Exception as e:
            print(json.dumps({
                "error": str(e)
            }))
    else:
        sample = [5.1, 3.9, 9.2, 1.2, 4.6, 2.67]

        pred_class, pred_label, confidence, all_probs = predict(sample)

        print("Predicted Class:", pred_class)
        print("Predicted Label:", pred_label)
        print("Confidence:", round(confidence * 100, 2), "%")
        print("All Class Probabilities:", np.round(all_probs, 4))