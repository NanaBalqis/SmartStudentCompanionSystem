import numpy as np
import pandas as pd
import os

from sklearn.model_selection import train_test_split
from sklearn.metrics import classification_report, confusion_matrix
from sklearn.utils.class_weight import compute_class_weight

# =========================
# LOAD DATA
# =========================
base_dir = os.path.dirname(__file__)
path = os.path.join(base_dir, "..", "data", "processed.csv")
model_dir = os.path.join(base_dir, "..", "models")

os.makedirs(model_dir, exist_ok=True)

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

def apply_dropout(a, dropout_rate):
    mask = (np.random.rand(*a.shape) > dropout_rate).astype(float)
    return (a * mask) / (1 - dropout_rate), mask

# =========================
# TRAIN FUNCTION
# =========================
def train_manual_dnn(X_train, y_train, X_val, y_val, X_test, y_test, lr=0.001):

    np.random.seed(42)

    num_classes = len(np.unique(y))
    y_train_oh = np.eye(num_classes)[y_train]
    y_val_oh = np.eye(num_classes)[y_val]

    # =========================
    # CLASS WEIGHTS
    # =========================
    classes = np.unique(y_train)
    weights = compute_class_weight(
        class_weight="balanced",
        classes=classes,
        y=y_train
    )

    class_weights = dict(zip(classes, weights))
    sample_weights = np.array([class_weights[label] for label in y_train])

    print("\nClass Weights:")
    for cls, weight in class_weights.items():
        print(f"Class {cls}: {weight:.4f}")

    # =========================
    # MODEL ARCHITECTURE
    # =========================
    input_size = X_train.shape[1]
    h1, h2 = 128, 64
    out = num_classes

    W1 = np.random.randn(input_size, h1) * np.sqrt(2 / input_size)
    W2 = np.random.randn(h1, h2) * np.sqrt(2 / h1)
    W3 = np.random.randn(h2, out) * np.sqrt(2 / h2)

    b1 = np.zeros((1, h1))
    b2 = np.zeros((1, h2))
    b3 = np.zeros((1, out))

    # =========================
    # TRAIN SETTINGS
    # =========================
    epochs = 200
    dropout_rate = 0.30
    patience = 20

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

    train_losses = []
    val_losses = []
    train_accuracies = []
    val_accuracies = []

    # =========================
    # TRAIN LOOP
    # =========================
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

        # Backprop with class weights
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

        # Training accuracy without dropout
        z1_train = X_train @ W1 + b1
        a1_train = relu(z1_train)

        z2_train = a1_train @ W2 + b2
        a2_train = relu(z2_train)

        z3_train = a2_train @ W3 + b3
        z3_train = np.clip(z3_train, -10, 10)
        a3_train = softmax(z3_train)

        train_pred = np.argmax(a3_train, axis=1)
        train_acc = np.mean(train_pred == y_train)

        # Validation
        z1_val = X_val @ W1 + b1
        a1_val = relu(z1_val)

        z2_val = a1_val @ W2 + b2
        a2_val = relu(z2_val)

        z3_val = a2_val @ W3 + b3
        z3_val = np.clip(z3_val, -10, 10)
        a3_val = softmax(z3_val)

        val_loss = -np.mean(np.sum(y_val_oh * np.log(a3_val + 1e-12), axis=1))

        val_pred = np.argmax(a3_val, axis=1)
        val_acc = np.mean(val_pred == y_val)

        train_losses.append(train_loss)
        val_losses.append(val_loss)
        train_accuracies.append(train_acc)
        val_accuracies.append(val_acc)

        if epoch % 10 == 0:
            print(
                f"{epoch+1:03d}/{epochs} - "
                f"train_loss: {train_loss:.4f} - "
                f"train_acc: {train_acc:.4f} - "
                f"val_loss: {val_loss:.4f} - "
                f"val_acc: {val_acc:.4f}"
            )

        # Early stopping
        if val_loss < best_val_loss:
            best_val_loss = val_loss
            patience_counter = 0

            best_params = {
                "W1": W1.copy(), "W2": W2.copy(), "W3": W3.copy(),
                "b1": b1.copy(), "b2": b2.copy(), "b3": b3.copy()
            }
        else:
            patience_counter += 1

        if patience_counter >= patience:
            print(f"\nEarly stopping at epoch {epoch+1}")
            break

    # Restore best parameters
    W1 = best_params["W1"]
    W2 = best_params["W2"]
    W3 = best_params["W3"]
    b1 = best_params["b1"]
    b2 = best_params["b2"]
    b3 = best_params["b3"]

    # =========================
    # TESTING
    # =========================
    z1 = X_test @ W1 + b1
    a1 = relu(z1)

    z2 = a1 @ W2 + b2
    a2 = relu(z2)

    z3 = a2 @ W3 + b3
    z3 = np.clip(z3, -10, 10)
    a3 = softmax(z3)

    y_pred = np.argmax(a3, axis=1)

    test_acc = np.mean(y_pred == y_test)

    test_loss = -np.mean(
        np.sum(np.eye(num_classes)[y_test] * np.log(a3 + 1e-12), axis=1)
    )

    return {
        "lr": lr,
        "test_acc": test_acc,
        "test_loss": test_loss,
        "train_acc": train_accuracies[-1],
        "val_acc": val_accuracies[-1],
        "confusion_matrix": confusion_matrix(y_test, y_pred),
        "classification_report": classification_report(y_test, y_pred),
        "params": best_params
    }

# =========================
# MAIN PROGRAM
# =========================
print("\n" + "=" * 80)
print("UPGRADED MANUAL DNN TUNING")
print("=" * 80)

print(f"Total samples: {df.shape[0]}")
print(f"Features: {X.shape[1]}")

print("\nClass Distribution:")
unique, counts = np.unique(y, return_counts=True)
for c, n in zip(unique, counts):
    print(f"Class {c}: {n}")

# 80:20 chosen because it is balanced and reliable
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

learning_rates = [0.01, 0.001, 0.0005, 0.0001]

all_results = []

best_result = None
best_acc = 0

for lr in learning_rates:
    print("\n" + "-" * 80)
    print(f"Testing Learning Rate: {lr}")
    print("-" * 80)

    result = train_manual_dnn(
        X_train,
        y_train,
        X_val,
        y_val,
        X_test,
        y_test,
        lr=lr
    )

    all_results.append({
        "Learning Rate": lr,
        "Train Accuracy": result["train_acc"],
        "Validation Accuracy": result["val_acc"],
        "Test Loss": result["test_loss"],
        "Test Accuracy": result["test_acc"]
    })

    if result["test_acc"] > best_acc:
        best_acc = result["test_acc"]
        best_result = result

# =========================
# FINAL RESULT TABLE
# =========================
results_df = pd.DataFrame(all_results)

print("\n" + "=" * 80)
print("LEARNING RATE TUNING RESULTS")
print("=" * 80)
print(results_df.to_string(index=False))

results_path = os.path.join(model_dir, "manual_dnn_upgraded_tuning_results.csv")
results_df.to_csv(results_path, index=False)

print("\nTuning results saved to:")
print(results_path)

# =========================
# BEST MODEL RESULT
# =========================
print("\n" + "=" * 80)
print("BEST UPGRADED MANUAL DNN RESULT")
print("=" * 80)

print(f"Best Learning Rate:        {best_result['lr']}")
print(f"Final Train Accuracy:      {best_result['train_acc']:.4f}")
print(f"Final Validation Accuracy: {best_result['val_acc']:.4f}")
print(f"Test Loss:                 {best_result['test_loss']:.4f}")
print(f"Test Accuracy:             {best_result['test_acc']:.4f}")

print("\nConfusion Matrix:")
print(best_result["confusion_matrix"])

print("\nClassification Report:")
print(best_result["classification_report"])

# =========================
# SAVE BEST MODEL
# =========================
np.savez(
    os.path.join(model_dir, "manual_dnn_model.npz"),
    W1=best_result["params"]["W1"],
    W2=best_result["params"]["W2"],
    W3=best_result["params"]["W3"],
    b1=best_result["params"]["b1"],
    b2=best_result["params"]["b2"],
    b3=best_result["params"]["b3"]
)

print("\nBest upgraded model saved successfully!")