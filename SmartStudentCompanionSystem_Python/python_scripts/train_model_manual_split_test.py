import numpy as np
import pandas as pd
import os

from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, precision_score, recall_score, f1_score, confusion_matrix

# =========================
# LOAD DATA
# =========================
base_dir = os.path.dirname(__file__)
path = os.path.join(base_dir, "..", "data", "processed.csv")

df = pd.read_csv(path)

target = "Stress_Level"

X = df.drop(columns=[target]).values
y = df[target].values

# =========================
# ACTIVATION FUNCTIONS
# =========================
def relu(x):
    return np.maximum(0, x)

def relu_deriv(x):
    return (x > 0).astype(float)

def softmax(x):
    x = x - np.max(x, axis=1, keepdims=True)
    exp = np.exp(x)
    return exp / np.sum(exp, axis=1, keepdims=True)

# =========================
# TRAIN MANUAL DNN FUNCTION
# =========================
def train_manual_dnn(X_train, y_train, X_test, y_test, epochs=100, lr=0.001):
    np.random.seed(42)

    num_classes = len(np.unique(y))
    y_train_oh = np.eye(num_classes)[y_train]

    input_size = X_train.shape[1]
    h1, h2 = 128, 64
    out = num_classes

    W1 = np.random.randn(input_size, h1) * np.sqrt(2 / input_size)
    W2 = np.random.randn(h1, h2) * np.sqrt(2 / h1)
    W3 = np.random.randn(h2, out) * np.sqrt(2 / h2)

    b1 = np.zeros((1, h1))
    b2 = np.zeros((1, h2))
    b3 = np.zeros((1, out))

    # Adam parameters
    beta1 = 0.9
    beta2 = 0.999
    eps = 1e-8

    mW1, vW1 = np.zeros_like(W1), np.zeros_like(W1)
    mW2, vW2 = np.zeros_like(W2), np.zeros_like(W2)
    mW3, vW3 = np.zeros_like(W3), np.zeros_like(W3)

    mb1, vb1 = np.zeros_like(b1), np.zeros_like(b1)
    mb2, vb2 = np.zeros_like(b2), np.zeros_like(b2)
    mb3, vb3 = np.zeros_like(b3), np.zeros_like(b3)

    def adam_update(param, grad, m, v, t):
        m[:] = beta1 * m + (1 - beta1) * grad
        v[:] = beta2 * v + (1 - beta2) * (grad ** 2)

        m_hat = m / (1 - beta1 ** t)
        v_hat = v / (1 - beta2 ** t)

        param[:] -= lr * m_hat / (np.sqrt(v_hat) + eps)

    # Training loop
    for epoch in range(epochs):
        # Forward
        z1 = X_train @ W1 + b1
        a1 = relu(z1)

        z2 = a1 @ W2 + b2
        a2 = relu(z2)

        z3 = a2 @ W3 + b3
        z3 = np.clip(z3, -10, 10)
        a3 = softmax(z3)

        # Backprop
        n = X_train.shape[0]

        d3 = (a3 - y_train_oh) / n
        dW3 = a2.T @ d3
        db3 = np.sum(d3, axis=0, keepdims=True)

        d2 = (d3 @ W3.T) * relu_deriv(z2)
        dW2 = a1.T @ d2
        db2 = np.sum(d2, axis=0, keepdims=True)

        d1 = (d2 @ W2.T) * relu_deriv(z1)
        dW1 = X_train.T @ d1
        db1 = np.sum(d1, axis=0, keepdims=True)

        # Gradient clipping
        clip = 5.0
        dW1 = np.clip(dW1, -clip, clip)
        dW2 = np.clip(dW2, -clip, clip)
        dW3 = np.clip(dW3, -clip, clip)

        db1 = np.clip(db1, -clip, clip)
        db2 = np.clip(db2, -clip, clip)
        db3 = np.clip(db3, -clip, clip)

        # Update
        adam_update(W1, dW1, mW1, vW1, epoch + 1)
        adam_update(W2, dW2, mW2, vW2, epoch + 1)
        adam_update(W3, dW3, mW3, vW3, epoch + 1)

        adam_update(b1, db1, mb1, vb1, epoch + 1)
        adam_update(b2, db2, mb2, vb2, epoch + 1)
        adam_update(b3, db3, mb3, vb3, epoch + 1)

    # Testing
    z1 = X_test @ W1 + b1
    a1 = relu(z1)

    z2 = a1 @ W2 + b2
    a2 = relu(z2)

    z3 = a2 @ W3 + b3
    z3 = np.clip(z3, -10, 10)
    a3 = softmax(z3)

    y_pred = np.argmax(a3, axis=1)

    acc = accuracy_score(y_test, y_pred)
    precision = precision_score(y_test, y_pred, average="weighted", zero_division=0)
    recall = recall_score(y_test, y_pred, average="weighted", zero_division=0)
    f1 = f1_score(y_test, y_pred, average="weighted", zero_division=0)
    cm = confusion_matrix(y_test, y_pred)

    return acc, precision, recall, f1, cm

# =========================
# SPLIT TESTING
# =========================
split_settings = [
    ("90:10", 0.10),
    ("80:20", 0.20),
    ("70:30", 0.30),
    ("60:40", 0.40),
    ("40:60", 0.60)
]

results = []

print("\n" + "=" * 80)
print("MANUAL DNN SPLIT RATIO TESTING")
print("=" * 80)

print(f"Total samples: {df.shape[0]}")
print(f"Features: {X.shape[1]}")

for split_name, test_size in split_settings:
    print("\n" + "-" * 80)
    print(f"Testing Split Ratio: {split_name}")
    print("-" * 80)

    X_train, X_test, y_train, y_test = train_test_split(
        X,
        y,
        test_size=test_size,
        random_state=42,
        stratify=y
    )

    print(f"Train samples: {X_train.shape[0]}")
    print(f"Test samples:  {X_test.shape[0]}")

    acc, precision, recall, f1, cm = train_manual_dnn(
        X_train, y_train, X_test, y_test,
        epochs=100,
        lr=0.001
    )

    print(f"Accuracy:  {acc:.4f}")
    print(f"Precision: {precision:.4f}")
    print(f"Recall:    {recall:.4f}")
    print(f"F1-score:  {f1:.4f}")

    print("\nConfusion Matrix:")
    print(cm)

    results.append({
        "Split": split_name,
        "Train Samples": X_train.shape[0],
        "Test Samples": X_test.shape[0],
        "Accuracy": acc,
        "Precision": precision,
        "Recall": recall,
        "F1-score": f1
    })

# =========================
# FINAL COMPARISON TABLE
# =========================
results_df = pd.DataFrame(results)

print("\n" + "=" * 80)
print("FINAL SPLIT COMPARISON RESULT")
print("=" * 80)

print(results_df.to_string(index=False))

# Save result to CSV
output_path = os.path.join(base_dir, "..", "models", "manual_dnn_split_results.csv")
results_df.to_csv(output_path, index=False)

print("\nSplit testing result saved to:")
print(output_path)

# =========================
# BEST RESULT
# =========================
best = results_df.loc[results_df["Accuracy"].idxmax()]

print("\nBest Split Based on Accuracy:")
print(f"Split: {best['Split']}")
print(f"Accuracy: {best['Accuracy']:.4f}")
print(f"F1-score: {best['F1-score']:.4f}")