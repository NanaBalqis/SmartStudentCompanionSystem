import numpy as np
import pandas as pd
import os

from sklearn.model_selection import train_test_split
from sklearn.metrics import classification_report, confusion_matrix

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
# HEADER
# =========================
print("\n" + "=" * 70)
print("Model: Manual Deep Neural Network with Validation")
print("=" * 70)

print("\nDataset Information:")
print(f"{'Total samples:':20} {df.shape[0]}")
print(f"{'Features:':20} {X.shape[1]}")

# =========================
# SPLIT DATA (TRAIN / VAL / TEST)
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
    test_size=0.1765,   # ~15% overall validation
    random_state=42,
    stratify=y_temp
)

print(f"{'Train samples:':20} {X_train.shape[0]}")
print(f"{'Validation samples:':20} {X_val.shape[0]}")
print(f"{'Test samples:':20} {X_test.shape[0]}")

# =========================
# CLASS DISTRIBUTION
# =========================
print("\nClass Distribution:")
unique, counts = np.unique(y, return_counts=True)
for c, n in zip(unique, counts):
    print(f"Class {c}: {n}")

# =========================
# ONE HOT ENCODING
# =========================
num_classes = len(np.unique(y_train))
y_train_oh = np.eye(num_classes)[y_train]
y_val_oh = np.eye(num_classes)[y_val]

# =========================
# ACTIVATIONS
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
# INITIALIZATION
# =========================
np.random.seed(42)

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
lr = 0.001
epochs = 100

print("\nTraining started...\n")

# =========================
# ADAM PARAMETERS
# =========================
mW1 = np.zeros_like(W1)
vW1 = np.zeros_like(W1)

mW2 = np.zeros_like(W2)
vW2 = np.zeros_like(W2)

mW3 = np.zeros_like(W3)
vW3 = np.zeros_like(W3)

mb1 = np.zeros_like(b1)
vb1 = np.zeros_like(b1)

mb2 = np.zeros_like(b2)
vb2 = np.zeros_like(b2)

mb3 = np.zeros_like(b3)
vb3 = np.zeros_like(b3)

beta1 = 0.9
beta2 = 0.999
eps = 1e-8

def adam_update(param, grad, m, v, t):
    m[:] = beta1 * m + (1 - beta1) * grad
    v[:] = beta2 * v + (1 - beta2) * (grad ** 2)

    m_hat = m / (1 - beta1 ** t)
    v_hat = v / (1 - beta2 ** t)

    param[:] -= lr * m_hat / (np.sqrt(v_hat) + eps)

# =========================
# HISTORY
# =========================
train_losses = []
train_accuracies = []
val_losses = []
val_accuracies = []

# =========================
# TRAIN LOOP
# =========================
for epoch in range(epochs):

    # FORWARD PASS (TRAIN)
    z1 = X_train @ W1 + b1
    a1 = relu(z1)

    z2 = a1 @ W2 + b2
    a2 = relu(z2)

    z3 = a2 @ W3 + b3
    z3 = np.clip(z3, -10, 10)
    a3 = softmax(z3)

    # TRAIN LOSS
    train_loss = -np.mean(np.sum(y_train_oh * np.log(a3 + 1e-12), axis=1))

    # BACKPROP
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

    # GRADIENT CLIPPING
    clip = 5.0
    dW1 = np.clip(dW1, -clip, clip)
    dW2 = np.clip(dW2, -clip, clip)
    dW3 = np.clip(dW3, -clip, clip)

    db1 = np.clip(db1, -clip, clip)
    db2 = np.clip(db2, -clip, clip)
    db3 = np.clip(db3, -clip, clip)

    # UPDATE
    adam_update(W1, dW1, mW1, vW1, epoch + 1)
    adam_update(W2, dW2, mW2, vW2, epoch + 1)
    adam_update(W3, dW3, mW3, vW3, epoch + 1)

    adam_update(b1, db1, mb1, vb1, epoch + 1)
    adam_update(b2, db2, mb2, vb2, epoch + 1)
    adam_update(b3, db3, mb3, vb3, epoch + 1)

    # TRAIN ACCURACY
    train_pred = np.argmax(a3, axis=1)
    train_acc = np.mean(train_pred == y_train)

    # VALIDATION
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
    train_accuracies.append(train_acc)
    val_losses.append(val_loss)
    val_accuracies.append(val_acc)

    if epoch % 5 == 0:
        print(
            f"{epoch+1:03d}/{epochs} - "
            f"train_loss: {train_loss:.4f} - "
            f"train_acc: {train_acc:.4f} - "
            f"val_loss: {val_loss:.4f} - "
            f"val_acc: {val_acc:.4f}"
        )

# =========================
# FINAL TESTING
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

# =========================
# RESULTS
# =========================
print("\n" + "=" * 70)
print("FINAL RESULTS")
print("=" * 70)

print(f"Final Train Accuracy:      {train_accuracies[-1]:.4f}")
print(f"Final Validation Accuracy: {val_accuracies[-1]:.4f}")
print(f"Test Loss:                 {test_loss:.4f}")
print(f"Test Accuracy:             {test_acc:.4f}")

# =========================
# CONFUSION MATRIX
# =========================
cm = confusion_matrix(y_test, y_pred)

print("\nConfusion Matrix:")
print("              Pred 0   Pred 1   Pred 2")
print(f"Actual 0      {cm[0][0]}        {cm[0][1]}        {cm[0][2]}")
print(f"Actual 1      {cm[1][0]}        {cm[1][1]}        {cm[1][2]}")
print(f"Actual 2      {cm[2][0]}        {cm[2][1]}        {cm[2][2]}")

# =========================
# CLASSIFICATION REPORT
# =========================
print("\nClassification Report:")
print(classification_report(y_test, y_pred))

# =========================
# SAVE MODEL
# =========================
np.savez(
    os.path.join(model_dir, "manual_dnn_model.npz"),
    W1=W1, W2=W2, W3=W3,
    b1=b1, b2=b2, b3=b3
)

np.savez(
    os.path.join(model_dir, "manual_dnn_history.npz"),
    train_losses=np.array(train_losses),
    train_accuracies=np.array(train_accuracies),
    val_losses=np.array(val_losses),
    val_accuracies=np.array(val_accuracies)
)

print("\nModel and history saved successfully!")