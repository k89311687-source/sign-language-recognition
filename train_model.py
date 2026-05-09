import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import accuracy_score, classification_report
import pickle

# Load dataset
data = pd.read_csv("gesture_data.csv", header=None)

# Split features and labels
X = data.iloc[:, :-1]
y = data.iloc[:, -1]

# 🔥 SCALE FEATURES (IMPORTANT)
scaler = StandardScaler()
X = scaler.fit_transform(X)

# Train/test split
X_train, X_test, y_train, y_test = train_test_split(
    X, y,
    test_size=0.2,
    stratify=y,        # 🔥 keeps class balance
    random_state=42
)

# 🔥 IMPROVED MODEL
model = RandomForestClassifier(
    n_estimators=500,      # more trees
    max_depth=20,          # prevents overfitting
    min_samples_split=5,
    min_samples_leaf=2,
    random_state=42
)

# Train
model.fit(X_train, y_train)

# Predictions
y_pred = model.predict(X_test)

# Accuracy
accuracy = accuracy_score(y_test, y_pred)
print("Model Accuracy:", accuracy)

# 🔥 DETAILED REPORT (VERY IMPORTANT)
print("\nClassification Report:\n")
print(classification_report(y_test, y_pred))

# Save model + scaler
pickle.dump(model, open("gesture_model.pkl", "wb"))
pickle.dump(scaler, open("scaler.pkl", "wb"))

print("\nModel and scaler saved successfully.")