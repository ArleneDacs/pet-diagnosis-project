from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from fastapi.middleware.cors import CORSMiddleware
import json
import re

app = FastAPI(title="Pet Disease Diagnosis API", version="1.0.0")

# Add CORS middleware to allow Laravel to connect
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],  # Allows all origins
    allow_credentials=True,
    allow_methods=["*"],  # Allows all methods
    allow_headers=["*"],  # Allows all headers
)

disease_data = {
    "diseases": [
        {
            "disease": "Canine Parvovirus",
            "symptoms": ["vomiting", "diarrhea", "lethargy", "loss of appetite", "fever", "weight loss"],
            "species": ["dog"],
            "urgency": "high",
            "treatments": ["IV fluids", "antibiotics", "anti-nausea medication", "hospitalization"],
            "home_care": ["Isolate from other pets", "keep warm and comfortable", "offer small amounts of water frequently"],
            "contagious": True,
            "prevention": ["Vaccination", "avoid contact with infected dogs"]
        },
        {
            "disease": "Feline Upper Respiratory Infection",
            "symptoms": ["sneezing", "runny nose", "eye discharge", "coughing", "fever", "loss of appetite"],
            "species": ["cat"],
            "urgency": "medium",
            "treatments": ["Antibiotics", "eye ointment", "fluid therapy", "appetite stimulants"],
            "home_care": ["Steam therapy in bathroom", "gentle nose cleaning", "tempt with strong-smelling food"],
            "contagious": True,
            "prevention": ["Vaccination", "reduce stress", "good ventilation"]
        },
        {
            "disease": "Kennel Cough",
            "symptoms": ["coughing", "gagging", "runny nose", "sneezing", "lethargy", "fever"],
            "species": ["dog"],
            "urgency": "low",
            "treatments": ["Cough suppressants", "antibiotics if bacterial", "rest"],
            "home_care": ["Use harness instead of collar", "humidifier", "avoid excitement"],
            "contagious": True,
            "prevention": ["Vaccination", "avoid crowded kennels"]
        },
        {
            "disease": "Ear Infection",
            "symptoms": ["head shaking", "ear scratching", "ear odor", "ear discharge", "redness"],
            "species": ["dog", "cat"],
            "urgency": "medium",
            "treatments": ["Ear cleaner", "antibiotic drops", "anti-inflammatory medication"],
            "home_care": ["Keep ears dry", "regular cleaning", "avoid cotton swabs"],
            "contagious": False,
            "prevention": ["Regular ear checks", "dry ears after swimming"]
        }
    ]
}

@app.post("/predict", response_model=PredictionResponse)
async def predict_disease(pet_info: PetInfo):
    try:
        # Extract symptoms
        symptoms_text = pet_info.symptoms.lower()
        symptoms_text = re.sub(r'[^\w\s]', '', symptoms_text)
        
        symptoms_list = []
        all_symptoms = set()
        for disease in disease_data["diseases"]:
            all_symptoms.update(disease["symptoms"])
        
        for symptom in all_symptoms:
            if symptom in symptoms_text:
                symptoms_list.append(symptom)
        
        # Enhanced prediction with treatments
        predictions = []
        for disease in disease_data["diseases"]:
            if pet_info.species in disease["species"]:
                matched_symptoms = set(symptoms_list) & set(disease["symptoms"])
                if matched_symptoms:
                    probability = len(matched_symptoms) / len(disease["symptoms"])
                    if probability > 0.3:
                        predictions.append({
                            'disease': disease['disease'],
                            'probability': round(probability, 2),
                            'symptoms_matched': list(matched_symptoms),
                            'treatments': disease.get('treatments', []),
                            'home_care': disease.get('home_care', []),
                            'urgency': disease.get('urgency', 'low'),
                            'contagious': disease.get('contagious', False),
                            'prevention': disease.get('prevention', [])
                        })
        
        # Sort by probability
        predictions.sort(key=lambda x: x['probability'], reverse=True)
        
        return PredictionResponse(
            predictions=predictions[:3],
            matched_symptoms=symptoms_list
        )
    
    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))
if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8001)