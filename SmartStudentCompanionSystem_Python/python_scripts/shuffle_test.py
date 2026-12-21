import numpy as np
import pandas as pd
import os

from sklearn.model_selection import train_test_split
from sklearn.linear_model import LogisticRegression
from sklearn.dummy import DummyClassifier
from sklearn.metrics import classification_report, confusion_matrix

# =========================
# LOAD DATA
# =========================
base_dir = os.path.dirname(__file__)
path = os.path.join(base_dir, "..", "data", "processed.csv")

df = pd.read_csv(path)

target = "Stress_Level"

print("\n" + "=" * 70)
print("SHUFFLE TEST / SANITY CHECK")
print("=" * 70)

print("\nDataset shape:", df.shape)

# =========================
# CHECK COLUMNS
# =========================
print("\nColumns in dataset:")
for col in df.columns:
    print("-", col)

# =========================
# CHECK DUPLICATES
# =========================
dup_count = df.duplicated().sum()
print(f"\nDuplicate rows: {dup_count}")

if dup_count > 0:
    print("Dropping duplicate rows...")
    df = df.drop_duplicates().reset_index(drop=True)
    print("New dataset shape:", df.shape)

# =========================
# SPLIT FEATURES / TARGET
# =========================
X = df.drop(columns=[target]).values
y = df[target].values

# =========================
# CLASS DISTRIBUTION
# =========================
print("\nOriginal Class Distribution:")
unique, counts = np.unique(y, return_counts=True)
for c, n in zip(unique, counts):
    print(f"Class {c}: {n}")

majority_ratio = counts.max() / counts.sum()
print(f"\nMajority class baseline (rough): {majority_ratio:.4f}")

# =========================
# SHUFFLE LABELS
# =========================
np.random.seed(42)
y_shuffled = np.random.permutation(y)

print("\nShuffled Class Distribution:")
unique_s, counts_s = np.unique(y_shuffled, return_counts=True)
for c, n in zip(unique_s, counts_s):
    print(f"Class {c}: {n}")

# =========================
# TRAIN / TEST SPLIT
# =========================
X_train, X_test, y_train, y_test = train_test_split(
    X,
    y_shuffled,
    test_size=0.2,
    random_state=42,
    stratify=y_shuffled
)

print(f"\nTrain samples: {X_train.shape[0]}")
print(f"Test samples:  {X_test.shape[0]}")

# =========================
# DUMMY BASELINE
# =========================
print("\n" + "=" * 70)
print("DUMMY BASELINE")
print("=" * 70)

dummy = DummyClassifier(strategy="most_frequent")
dummy.fit(X_train, y_train)
dummy_pred = dummy.predict(X_test)
dummy_acc = np.mean(dummy_pred == y_test)

print(f"Dummy Accuracy: {dummy_acc:.4f}")
print("\nDummy Confusion Matrix:")
print(confusion_matrix(y_test, dummy_pred))
print("\nDummy Classification Report:")
print(classification_report(y_test, dummy_pred, zero_division=0))

# =========================
# LOGISTIC REGRESSION ON SHUFFLED LABELS
# =========================
print("\n" + "=" * 70)
print("LOGISTIC REGRESSION ON SHUFFLED LABELS")
print("=" * 70)

model = LogisticRegression(max_iter=2000, random_state=42)
model.fit(X_train, y_train)

y_pred = model.predict(X_test)
shuffle_acc = np.mean(y_pred == y_test)

print(f"Shuffle Test Accuracy: {shuffle_acc:.4f}")

print("\nConfusion Matrix:")
print(confusion_matrix(y_test, y_pred))

print("\nClassification Report:")
print(classification_report(y_test, y_pred, zero_division=0))

# =========================
# SIMPLE INTERPRETATION
# =========================
print("\n" + "=" * 70)
print("INTERPRETATION")
print("=" * 70)

print(f"Dummy baseline accuracy:  {dummy_acc:.4f}")
print(f"Shuffle test accuracy:    {shuffle_acc:.4f}")

if abs(shuffle_acc - dummy_acc) < 0.02:
    print("\nResult is acceptable.")
    print("The shuffled-label model performs at the same level as the majority-class baseline.")
    print("This suggests no meaningful learning from randomized labels.")
elif shuffle_acc <= 0.40:
    print("\nResult looks normal.")
    print("The shuffled-label model is near chance level.")
elif shuffle_acc <= 0.55:
    print("\nResult suggests class imbalance or dataset bias.")
    print("Compare this with the dummy baseline before concluding leakage.")
else:
    print("\nResult is highly suspicious.")
    print("Possible leakage, heavy imbalance, or overly predictable structure in the dataset.")