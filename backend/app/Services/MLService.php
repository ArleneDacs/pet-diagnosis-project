<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MLService
{
    protected $mlServiceUrl;

    public function __construct()
    {
        $this->mlServiceUrl = env('ML_SERVICE_URL', 'http://localhost:8001');
    }

    public function predictDisease($petData)
    {
        try {
            Log::info('Calling ML service at: ' . $this->mlServiceUrl . '/predict');
            
            $response = Http::timeout(10)->post($this->mlServiceUrl . '/predict', [
                'species' => $petData['species'],
                'breed' => $petData['breed'] ?? '',
                'age' => (float)$petData['age'],
                'weight' => (float)$petData['weight'],
                'symptoms' => $petData['symptoms']
            ]);

            Log::info('ML Service Response Status: ' . $response->status());
            
            if ($response->successful()) {
                return $response->json();
            } else {
                Log::error('ML Service error - Status: ' . $response->status() . ' - Body: ' . $response->body());
                return null;
            }
        } catch (\Exception $e) {
            Log::error('ML Service connection error: ' . $e->getMessage());
            return null;
        }
    }

    public function getAvailableSymptoms()
    {
        try {
            $response = Http::timeout(5)->get($this->mlServiceUrl . '/symptoms');
            
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error('Error fetching symptoms: ' . $e->getMessage());
        }

        // Fallback symptoms
        return ['symptoms' => [
            'vomiting', 'diarrhea', 'lethargy', 'fever', 'coughing', 
            'sneezing', 'loss of appetite', 'weight loss'
        ]];
    }
}