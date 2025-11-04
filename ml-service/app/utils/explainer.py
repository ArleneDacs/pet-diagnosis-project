import numpy as np

class ModelExplainer:
    def __init__(self, model, feature_names):
        self.model = model
        self.feature_names = feature_names
    
    def explain_prediction(self, features, top_n=5):
        # Get feature importance from Random Forest
        importances = self.model.feature_importances_
        
        # Get top contributing features
        top_indices = np.argsort(importances)[-top_n:][::-1]
        
        explanation = {
            'top_features': [],
            'feature_importance': {}
        }
        
        for idx in top_indices:
            if importances[idx] > 0:
                explanation['top_features'].append({
                    'feature': self.feature_names[idx],
                    'importance': float(importances[idx]),
                    'value': float(features[idx])
                })
                explanation['feature_importance'][self.feature_names[idx]] = float(importances[idx])
        
        return explanation