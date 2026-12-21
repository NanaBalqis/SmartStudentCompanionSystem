import numpy as np
import pandas as pd
import os

from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score
from sklearn.utils.class_weight import compute_class_weight

# ======================================================
# LOAD DATA
# ======================================================
base_dir = os.path.dirname(__file__)
data_path = os.path.join(base_dir, "..", "data", "processed.csv")
model_dir = os.path.join(base_dir, "..", "models")

df = pd.read_csv(data_path)

target = "Stress_Level"

X_df = df.drop(columns=[target])
y = df[target].values

X = X_df.values
feature_names = X_df.columns.tolist()

print("\n" + "=" * 80)
print("MANUAL DNN FEATURE IMPORTANCE USING PERMUTATION METHOD")
print("=" * 80)

print(f"Total samples: {df.shape[0]}")
print(f"Features: {X.shape[1]}")
print("Feature Names:", feature_names)

# ======================================================
# ACTIVATION FUNCTIONS
# ======================================================
def relu(x):
    return np.maximum(0, x)

def relu_deriv(x):
    return (x > 0).astype(float)

def softmax(x):
    x = x - np.max(x, axis=1, keepdims=True)
    exp = np.exp(x)
    return exp / np.sum(exp, axis=1, keepdims=True)

def apply_dropout(a, dropout_rate):
    if dropout_rate <= 0:
        return a, np.ones_like(a)

    mask = (np.random.rand(*a.shape) > dropout_rate).astype(float)
    return (a * mask) / (1 - dropout_rate), mask

# ======================================================
# TRAIN MANUAL DNN
# Same final setting:
# LR = 0.01, Dropout = 0.30, Patience = 20, Optimizer = Adam
# ======================================================
def train_manual_dnn(X_train, y_train, X_val, y_val, lr=0.01, dropout_rate=0.30, patience=20):
    np.random.seed(42)

    num_classes = len(np.unique(y))
    y_train_oh = np.eye(num_classes)[y_train]
    y_val_oh = np.eye(num_classes)[y_val]

    # Class weights
    classes = np.unique(y_train)
    weights = compute_class_weight(
        class_weight="balanced",
        classes=classes,
        y=y_train
    )

    class_weights = dict(zip(classes, weights))
    sample_weights = np.array([class_weights[label] for label in y_train])

    input_size = X_train.shape[1]
    h1, h2 = 128, 64
    out = num_classes

    W1 = np.random.randn(input_size, h1) * np.sqrt(2 / input_size)
    W2 = np.random.randn(h1, h2) * np.sqrt(2 / h1)
    W3 = np.random.randn(h2, out) * np.sqrt(2 / h2)

    b1 = np.zeros((1, h1))
    b2 = np.zeros((1, h2))
    b3 = np.zeros((1, out))

    epochs = 200
    best_val_loss = float("inf")
    patience_counter = 0
    best_params = None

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

    for epoch in range(epochs):

        # Forward pass
        z1 = X_train @ W1 + b1
        a1 = relu(z1)
        a1_drop, mask1 = apply_dropout(a1, dropout_rate)

        z2 = a1_drop @ W2 + b2
        a2 = relu(z2)
        a2_drop, mask2 = apply_dropout(a2, dropout_rate)

        z3 = a2_drop @ W3 + b3
        z3 = np.clip(z3, -10, 10)
        a3 = softmax(z3)

        # Weighted loss
        losses = -np.sum(y_train_oh * np.log(a3 + 1e-12), axis=1)
        train_loss = np.mean(losses * sample_weights)

        # Backpropagation
        n = X_train.shape[0]

        d3 = (a3 - y_train_oh)
        d3 = d3 * sample_weights.reshape(-1, 1)
        d3 = d3 / n

        dW3 = a2_drop.T @ d3
        db3 = np.sum(d3, axis=0, keepdims=True)

        d2 = (d3 @ W3.T) * relu_deriv(z2)
        d2 = (d2 * mask2) / (1 - dropout_rate)

        dW2 = a1_drop.T @ d2
        db2 = np.sum(d2, axis=0, keepdims=True)

        d1 = (d2 @ W2.T) * relu_deriv(z1)
        d1 = (d1 * mask1) / (1 - dropout_rate)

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

        # Adam update
        adam_update(W1, dW1, mW1, vW1, epoch + 1)
        adam_update(W2, dW2, mW2, vW2, epoch + 1)
        adam_update(W3, dW3, mW3, vW3, epoch + 1)

        adam_update(b1, db1, mb1, vb1, epoch + 1)
        adam_update(b2, db2, mb2, vb2, epoch + 1)
        adam_update(b3, db3, mb3, vb3, epoch + 1)

        # Validation forward pass
        z1_val = X_val @ W1 + b1
        a1_val = relu(z1_val)

        z2_val = a1_val @ W2 + b2
        a2_val = relu(z2_val)

        z3_val = a2_val @ W3 + b3
        z3_val = np.clip(z3_val, -10, 10)
        a3_val = softmax(z3_val)

        val_loss = -np.mean(np.sum(y_val_oh * np.log(a3_val + 1e-12), axis=1))

        # Early stopping
        if val_loss < best_val_loss:
            best_val_loss = val_loss
            patience_counter = 0

            best_params = {
                "W1": W1.copy(),
                "W2": W2.copy(),
                "W3": W3.copy(),
                "b1": b1.copy(),
                "b2": b2.copy(),
                "b3": b3.copy()
            }
        else:
            patience_counter += 1

        if patience_counter >= patience:
            print(f"\nEarly stopping at epoch {epoch + 1}")
            break

    return best_params

# ======================================================
# PREDICT FUNCTION
# ======================================================
def predict_manual_dnn(X_input, params):
    W1 = params["W1"]
    W2 = params["W2"]
    W3 = params["W3"]

    b1 = params["b1"]
    b2 = params["b2"]
    b3 = params["b3"]

    z1 = X_input @ W1 + b1
    a1 = relu(z1)

    z2 = a1 @ W2 + b2
    a2 = relu(z2)

    z3 = a2 @ W3 + b3
    z3 = np.clip(z3, -10, 10)
    a3 = softmax(z3)

    return np.argmax(a3, axis=1)

# ======================================================
# DATA SPLIT
# Final selected split: 80:20
# ======================================================
X_train_full, X_test, y_train_full, y_test = train_test_split(
    X,
    y,
    test_size=0.20,
    random_state=42,
    stratify=y
)

X_train, X_val, y_train, y_val = train_test_split(
    X_train_full,
    y_train_full,
    test_size=0.20,
    random_state=42,
    stratify=y_train_full
)

print("\nData Split:")
print(f"Train samples:      {X_train.shape[0]}")
print(f"Validation samples: {X_val.shape[0]}")
print(f"Test samples:       {X_test.shape[0]}")

# ======================================================
# TRAIN MODEL
# ======================================================
params = train_manual_dnn(
    X_train,
    y_train,
    X_val,
    y_val,
    lr=0.01,
    dropout_rate=0.30,
    patience=20
)

# ======================================================
# BASELINE ACCURACY
# ======================================================
baseline_pred = predict_manual_dnn(X_test, params)
baseline_acc = accuracy_score(y_test, baseline_pred)

print("\nBaseline Test Accuracy:")
print(f"{baseline_acc:.4f}")

# ======================================================
# PERMUTATION FEATURE IMPORTANCE
# ======================================================
importance_results = []

np.random.seed(42)

for i, feature in enumerate(feature_names):
    X_test_permuted = X_test.copy()

    # Shuffle one feature column
    np.random.shuffle(X_test_permuted[:, i])

    permuted_pred = predict_manual_dnn(X_test_permuted, params)
    permuted_acc = accuracy_score(y_test, permuted_pred)

    importance_score = baseline_acc - permuted_acc

    importance_results.append({
        "Feature": feature,
        "Baseline Accuracy": baseline_acc,
        "Accuracy After Shuffle": permuted_acc,
        "Importance Score": importance_score
    })

importance_df = pd.DataFrame(importance_results)
importance_df = importance_df.sort_values(by="Importance Score", ascending=False)

# Save result
output_path = os.path.join(model_dir, "manual_dnn_feature_importance.csv")
importance_df.to_csv(output_path, index=False)

print("\n" + "=" * 80)
print("FEATURE IMPORTANCE RESULT")
print("=" * 80)
print(importance_df.to_string(index=False))

print("\nFeature importance result saved to:")
print(output_path)

# ======================================================
# SLIDE-FRIENDLY OUTPUT
# ======================================================
print("\nSlide Version:")
for _, row in importance_df.iterrows():
    print(f"{row['Feature']}: {row['Importance Score']:.4f}")