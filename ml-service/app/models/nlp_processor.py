import re
from sklearn.feature_extraction.text import TfidfVectorizer
import pandas as pd
import json

class NLPProcessor:
    def __init__(self):
        self.vectorizer = TfidfVectorizer(max_features=1000, stop_words='english')
        self.symptoms_vocab = []
        self.load_symptoms_vocab()
    
    def load_symptoms_vocab(self):
        with open('app/data/disease_symptoms.json', 'r') as f:
            data = json.load(f)
        
        all_symptoms = set()
        for disease in data['diseases']:
            all_symptoms.update(disease['symptoms'])
        
        self.symptoms_vocab = list(all_symptoms)
    
    def preprocess_text(self, text):
        # Convert to lowercase and remove special characters
        text = text.lower()
        text = re.sub(r'[^\w\s]', '', text)
        return text
    
    def extract_symptoms(self, text):
        text = self.preprocess_text(text)
        found_symptoms = []
        
        for symptom in self.symptoms_vocab:
            if symptom in text:
                found_symptoms.append(symptom)
        
        return found_symptoms
    
    def create_feature_vector(self, symptoms_list, pet_info):
        # Create binary feature vector for symptoms
        symptom_features = [1 if symptom in symptoms_list else 0 for symptom in self.symptoms_vocab]
        
        # Add pet info features
        pet_features = [
            1 if pet_info['species'] == 'dog' else 0,
            1 if pet_info['species'] == 'cat' else 0,
            pet_info['age'] / 20,  # Normalize age (assuming max age 20)
            pet_info['weight'] / 100  # Normalize weight (assuming max weight 100kg)
        ]
        
        return symptom_features + pet_features