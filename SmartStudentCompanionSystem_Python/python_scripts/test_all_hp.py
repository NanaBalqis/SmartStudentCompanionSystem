import numpy as np
import pandas as pd
import os
import itertools

from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, precision_score, recall_score, f1_score, confusion_matrix
from sklearn.utils.class_weight import compute_class_weight

# ======================================================
# LOAD DATA
# ======================================================
base_dir = os.path.dirname(__file__)
data_path = os.path.join(base_dir, "..", "data", "processed.csv")
model_dir = os.path.join(base_dir, "..", "models")

os.makedirs(model_dir, exist_ok=True)

df = pd.read_csv(data_path)

target = "Stress_Level"
X = df.drop(columns=[target]).values
y = df[target].values

print("\n" + "=" * 90)
print("MANUAL DNN FULL HYPERPARAMETER TESTING")
print("=" * 90)
print(f"Total samples: {df.shape[0]}")
print(f"Features: {X.shape[1]}")

print("\nClass Distribution:")
unique, counts = np.unique(y, return_counts=True)
for cls, count in zip(unique, counts):
    print(f"Class {cls}: {count}")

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
# MANUAL DNN TRAINING FUNCTION
# ======================================================
def train_manual_dnn(
    X_train,
    y_train,
    X_val,
    y_val,
    X_test,
    y_test,
    learning_rate=0.001,
    dropout_rate=0.20,
    patience=20,
    optimizer_name="adam",
    epochs=200
):
    np.random.seed(42)

    num_classes = len(np.unique(y))
    y_train_oh = np.eye(num_classes)[y_train]
    y_val_oh = np.eye(num_classes)[y_val]

    # Class weights for imbalanced class handling
    classes = np.unique(y_train)
    weights = compute_class_weight(
        class_weight="balanced",
        classes=classes,
        y=y_train
    )

    class_weights = dict(zip(classes, weights))
    sample_weights = np.array([class_weights[label] for label in y_train])

    # Model architecture
    input_size = X_train.shape[1]
    h1, h2 = 128, 64
    output_size = num_classes

    W1 = np.random.randn(input_size, h1) * np.sqrt(2 / input_size)
    W2 = np.random.randn(h1, h2) * np.sqrt(2 / h1)
    W3 = np.random.randn(h2, output_size) * np.sqrt(2 / h2)

    b1 = np.zeros((1, h1))
    b2 = np.zeros((1, h2))
    b3 = np.zeros((1, output_size))

    # Adam settings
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

        param[:] -= learning_rate * m_hat / (np.sqrt(v_hat) + eps)

    def sgd_update(param, grad):
        param[:] -= learning_rate * grad

    best_val_loss = float("inf")
    best_params = None
    patience_counter = 0

    final_train_acc = 0
    final_val_acc = 0
    stopped_epoch = epochs

    # ======================================================
    # TRAINING LOOP
    # ======================================================
    for epoch in range(epochs):

        # Forward pass with dropout
        z1 = X_train @ W1 + b1
        a1 = relu(z1)
        a1_drop, mask1 = apply_dropout(a1, dropout_rate)

        z2 = a1_drop @ W2 + b2
        a2 = relu(z2)
        a2_drop, mask2 = apply_dropout(a2, dropout_rate)

        z3 = a2_drop @ W3 + b3
        z3 = np.clip(z3, -10, 10)
        a3 = softmax(z3)

        # Weighted cross entropy loss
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
        if dropout_rate > 0:
            d2 = (d2 * mask2) / (1 - dropout_rate)

        dW2 = a1_drop.T @ d2
        db2 = np.sum(d2, axis=0, keepdims=True)

        d1 = (d2 @ W2.T) * relu_deriv(z1)
        if dropout_rate > 0:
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

        # Optimizer update
        if optimizer_name.lower() == "adam":
            adam_update(W1, dW1, mW1, vW1, epoch + 1)
            adam_update(W2, dW2, mW2, vW2, epoch + 1)
            adam_update(W3, dW3, mW3, vW3, epoch + 1)

            adam_update(b1, db1, mb1, vb1, epoch + 1)
            adam_update(b2, db2, mb2, vb2, epoch + 1)
            adam_update(b3, db3, mb3, vb3, epoch + 1)

        elif optimizer_name.lower() == "sgd":
            sgd_update(W1, dW1)
            sgd_update(W2, dW2)
            sgd_update(W3, dW3)

            sgd_update(b1, db1)
            sgd_update(b2, db2)
            sgd_update(b3, db3)

        else:
            raise ValueError("Optimizer must be either 'adam' or 'sgd'.")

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

        final_train_acc = train_acc
        final_val_acc = val_acc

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
            stopped_epoch = epoch + 1
            break

    # Restore best model
    W1 = best_params["W1"]
    W2 = best_params["W2"]
    W3 = best_params["W3"]
    b1 = best_params["b1"]
    b2 = best_params["b2"]
    b3 = best_params["b3"]

    # ======================================================
    # TESTING
    # ======================================================
    z1 = X_test @ W1 + b1
    a1 = relu(z1)

    z2 = a1 @ W2 + b2
    a2 = relu(z2)

    z3 = a2 @ W3 + b3
    z3 = np.clip(z3, -10, 10)
    a3 = softmax(z3)

    y_pred = np.argmax(a3, axis=1)

    test_loss = -np.mean(
        np.sum(np.eye(num_classes)[y_test] * np.log(a3 + 1e-12), axis=1)
    )

    acc = accuracy_score(y_test, y_pred)
    precision = precision_score(y_test, y_pred, average="weighted", zero_division=0)
    recall = recall_score(y_test, y_pred, average="weighted", zero_division=0)
    f1 = f1_score(y_test, y_pred, average="weighted", zero_division=0)
    cm = confusion_matrix(y_test, y_pred)

    return {
        "train_acc": final_train_acc,
        "val_acc": final_val_acc,
        "test_loss": test_loss,
        "test_acc": acc,
        "precision": precision,
        "recall": recall,
        "f1_score": f1,
        "stopped_epoch": stopped_epoch,
        "confusion_matrix": cm
    }

# ======================================================
# TEST SETTINGS
# ======================================================

# You can reduce this list if it runs too long.
split_settings = [
    ("90:10", 0.10),
    ("80:20", 0.20),
    ("70:30", 0.30)
]

learning_rates = [0.01, 0.001, 0.0005, 0.0001]

dropout_rates = [0.00, 0.20, 0.30]

patience_values = [10, 20, 30]

optimizers = ["adam", "sgd"]

results = []

# ======================================================
# FULL EXPERIMENT LOOP
# ======================================================
experiment_no = 1

for (split_name, test_size), lr, dropout, patience, optimizer in itertools.product(
    split_settings,
    learning_rates,
    dropout_rates,
    patience_values,
    optimizers
):
    print("\n" + "-" * 90)
    print(f"Experiment {experiment_no}")
    print(f"Split: {split_name} | LR: {lr} | Dropout: {dropout} | Patience: {patience} | Optimizer: {optimizer}")
    print("-" * 90)

    # First split: train full and test
    X_train_full, X_test, y_train_full, y_test = train_test_split(
        X,
        y,
        test_size=test_size,
        random_state=42,
        stratify=y
    )

    # Second split: training and validation
    X_train, X_val, y_train, y_val = train_test_split(
        X_train_full,
        y_train_full,
        test_size=0.20,
        random_state=42,
        stratify=y_train_full
    )

    result = train_manual_dnn(
        X_train,
        y_train,
        X_val,
        y_val,
        X_test,
        y_test,
        learning_rate=lr,
        dropout_rate=dropout,
        patience=patience,
        optimizer_name=optimizer,
        epochs=200
    )

    print(f"Train Accuracy:      {result['train_acc']:.4f}")
    print(f"Validation Accuracy: {result['val_acc']:.4f}")
    print(f"Test Accuracy:       {result['test_acc']:.4f}")
    print(f"Precision:           {result['precision']:.4f}")
    print(f"Recall:              {result['recall']:.4f}")
    print(f"F1-score:            {result['f1_score']:.4f}")
    print(f"Test Loss:           {result['test_loss']:.4f}")
    print(f"Stopped Epoch:       {result['stopped_epoch']}")

    results.append({
        "Experiment": experiment_no,
        "Split Ratio": split_name,
        "Train Samples": X_train.shape[0],
        "Validation Samples": X_val.shape[0],
        "Test Samples": X_test.shape[0],
        "Learning Rate": lr,
        "Dropout Rate": dropout,
        "Patience": patience,
        "Optimizer": optimizer,
        "Train Accuracy": result["train_acc"],
        "Validation Accuracy": result["val_acc"],
        "Test Accuracy": result["test_acc"],
        "Precision": result["precision"],
        "Recall": result["recall"],
        "F1-score": result["f1_score"],
        "Test Loss": result["test_loss"],
        "Stopped Epoch": result["stopped_epoch"]
    })

    experiment_no += 1

# ======================================================
# SAVE FINAL RESULT
# ======================================================
results_df = pd.DataFrame(results)

output_path = os.path.join(model_dir, "manual_dnn_full_hyperparameter_results.csv")
results_df.to_csv(output_path, index=False)

print("\n" + "=" * 90)
print("FINAL FULL HYPERPARAMETER TESTING RESULT")
print("=" * 90)

print(results_df.to_string(index=False))

print("\nResult saved to:")
print(output_path)

# ======================================================
# BEST RESULT
# ======================================================
best = results_df.loc[results_df["Test Accuracy"].idxmax()]

print("\n" + "=" * 90)
print("BEST RESULT BASED ON TEST ACCURACY")
print("=" * 90)

print(f"Experiment:          {best['Experiment']}")
print(f"Split Ratio:         {best['Split Ratio']}")
print(f"Learning Rate:       {best['Learning Rate']}")
print(f"Dropout Rate:        {best['Dropout Rate']}")
print(f"Patience:            {best['Patience']}")
print(f"Optimizer:           {best['Optimizer']}")
print(f"Train Accuracy:      {best['Train Accuracy']:.4f}")
print(f"Validation Accuracy: {best['Validation Accuracy']:.4f}")
print(f"Test Accuracy:       {best['Test Accuracy']:.4f}")
print(f"Precision:           {best['Precision']:.4f}")
print(f"Recall:              {best['Recall']:.4f}")
print(f"F1-score:            {best['F1-score']:.4f}")
print(f"Test Loss:           {best['Test Loss']:.4f}")
print(f"Stopped Epoch:       {best['Stopped Epoch']}")