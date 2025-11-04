import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestClassifier
from sklearn.linear_model import LogisticRegression
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score
import joblib
import json

class DiseasePredictor:
    def __init__(self):
        self.model = None
        self.disease_labels = []
        self.feature_names = []
        self.nlp_processor = None
    
    def initialize_model(self):
        # Use Random Forest for better interpretability
        self.model = RandomForestClassifier(
            n_estimators=100,
            max_depth=10,
            random_state=42
        )
    
    def create_training_data(self):
        # In real scenario, you'd use historical consultation data
        # Here we create synthetic training data based on our disease definitions
        
        with open('app/data/disease_symptoms.json', 'r') as f:
            disease_data = json.load(f)
        
        features = []
        labels = []
        
        for disease_idx, disease in enumerate(disease_data['diseases']):
            # Create multiple variations for each disease
            for _ in range(100):
                # Simulate symptom presence (some symptoms may be missing)
                symptoms_present = disease['symptoms'].copy()
                # Randomly remove some symptoms to simulate real cases
                if len(symptoms_present) > 2:
                    symptoms_present = symptoms_present[:-1]
                
                # Simulate pet info
                pet_info = {
                    'species': np.random.choice(disease['species']),
                    'age': np.random.uniform(0.1, 15),
                    'weight': np.random.uniform(1, 50)
                }
                
                # Create feature vector
                feature_vector = self.nlp_processor.create_feature_vector(
                    symptoms_present, pet_info
                )
                
                features.append(feature_vector)
                labels.append(disease_idx)
        
        return np.array(features), np.array(labels)
    
    def train(self, nlp_processor):
        self.nlp_processor = nlp_processor
        self.initialize_model()
        
        # Get disease labels
        with open('app/data/disease_symptoms.json', 'r') as f:
            disease_data = json.load(f)
        self.disease_labels = [disease['disease'] for disease in disease_data['diseases']]
        
        # Create training data
        X, y = self.create_training_data()
        
        # Set feature names
        self.feature_names = nlp_processor.symptoms_vocab + ['is_dog', 'is_cat', 'age_norm', 'weight_norm']
        
        # Train model
        self.model.fit(X, y)
        
        # Save model
        joblib.dump(self.model, 'disease_model.joblib')
        
        # Calculate training accuracy
        y_pred = self.model.predict(X)
        accuracy = accuracy_score(y, y_pred)
        print(f"Training accuracy: {accuracy:.2f}")
    
    def predict(self, symptoms_text, pet_info):
        if self.model is None:
            raise Exception("Model not trained. Call train() first.")
        
        # Extract symptoms from text
        symptoms_list = self.nlp_processor.extract_symptoms(symptoms_text)
        
        # Create feature vector
        features = self.nlp_processor.create_feature_vector(symptoms_list, pet_info)
        
        # Make prediction
        probabilities = self.model.predict_proba([features])[0]
        
        # Get top 3 predictions
        top_3_indices = np.argsort(probabilities)[-3:][::-1]
        
        results = []
        for idx in top_3_indices:
            if probabilities[idx] > 0.1:  # Only include if probability > 10%
                results.append({
                    'disease': self.disease_labels[idx],
                    'probability': float(probabilities[idx]),
                    'symptoms_matched': self.get_matched_symptoms(symptoms_list, idx)
                })
        
        return results
    
    def get_matched_symptoms(self, symptoms_list, disease_idx):
        with open('app/data/disease_symptoms.json', 'r') as f:
            disease_data = json.load(f)
        
        disease_symptoms = set(disease_data['diseases'][disease_idx]['symptoms'])
        return list(set(symptoms_list) & disease_symptoms)