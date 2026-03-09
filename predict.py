import joblib
import json
import numpy as np
import sys
import os

# Define absolute path to model files
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, "career_prediction_model.pkl")
ENCODER_PATH = os.path.join(BASE_DIR, "label_encoder.pkl")

# Load model and label encoder
try:
    model = joblib.load(MODEL_PATH)
    label_encoder = joblib.load(ENCODER_PATH)
except Exception as e:
    print(json.dumps({"error": f"Failed to load model: {str(e)}"}))
    sys.exit()

# Skill mapping
skill_mapping = {"Not Interested": 0, "Poor": 1, "Beginner": 2, "Average": 3, "Intermediate": 4, "Professional": 5}

# Read user input
try:
    input_text = sys.stdin.read()
    print(f"DEBUG: Received input data: {input_text}", file=sys.stderr)
    print(f"LOG: Received input: {input_text}")
    
    input_data = json.loads(input_text)
    features = [skill_mapping.get(input_data[skill], 0) for skill in input_data]
    print(f"DEBUG: Transformed features: {features}", file=sys.stderr)
    print(f"LOG: Extracted features: {features}")
except Exception as e:
    err_msg = f"Invalid input: {str(e)}"
    print(f"ERROR: {err_msg}", file=sys.stderr)
    print(f"LOG ERROR: {err_msg}")
    print(json.dumps({"error": err_msg}))
    sys.exit()

# Predict career path
try:
    pred_probs = model.predict_proba([features])[0]
    top_indices = np.argsort(pred_probs)[-3:][::-1]
    top_careers = [label_encoder.inverse_transform([idx])[0] for idx in top_indices]
    
    print(f"DEBUG: Top predictions: {top_careers}", file=sys.stderr)
    print(f"LOG: Top predictions: {top_careers}")
    
    # Output the final JSON for the PHP backend
    print(json.dumps({"predictions": top_careers}))
except Exception as e:
    err_msg = f"Prediction failed: {str(e)}"
    print(f"ERROR: {err_msg}", file=sys.stderr)
    print(f"LOG ERROR: {err_msg}")
    print(json.dumps({"error": err_msg}))
    sys.exit()
