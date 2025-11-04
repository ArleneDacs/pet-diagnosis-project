<?php

namespace App\Services;

class EmergencyDetector
{
    const EMERGENCY_KEYWORDS = [
        'difficulty breathing', 'cannot breathe', 'choking',
        'unconscious', 'collapsed', 'unresponsive',
        'seizure', 'convulsing', 'fitting',
        'bleeding heavily', 'bleeding profusely', 'arterial bleeding',
        'broken bone', 'fracture', 'limb deformity',
        'poison', 'toxic', 'ate poison', 'chemical',
        'burn', 'electrocution',
        'heat stroke', 'overheating', 'panting excessively',
        'bloated', 'distended abdomen', 'gdv'
    ];

    const URGENT_KEYWORDS = [
        'vomiting blood', 'bloody diarrhea', 'blood in stool',
        'crying in pain', 'whining in pain', 'extreme pain',
        'swollen face', 'facial swelling', 'allergic reaction',
        'not eating', 'not drinking', 'anorexic',
        'high fever', 'temperature over 104'
    ];

    public function checkEmergencyLevel(string $symptoms): array
    {
        $symptoms = strtolower($symptoms);
        $emergencies = [];
        $urgent = [];

        foreach (self::EMERGENCY_KEYWORDS as $keyword) {
            if (str_contains($symptoms, $keyword)) {
                $emergencies[] = $keyword;
            }
        }

        foreach (self::URGENT_KEYWORDS as $keyword) {
            if (str_contains($symptoms, $keyword)) {
                $urgent[] = $keyword;
            }
        }

        return [
            'is_emergency' => !empty($emergencies),
            'is_urgent' => !empty($urgent),
            'emergency_keywords' => $emergencies,
            'urgent_keywords' => $urgent,
            'instructions' => $this->getInstructions($emergencies, $urgent)
        ];
    }

    private function getInstructions(array $emergencies, array $urgent): array
    {
        $instructions = [];

        if (!empty($emergencies)) {
            $instructions[] = [
                'type' => 'emergency',
                'message' => '🚨 EMERGENCY: This may be life-threatening!',
                'action' => 'Go to an emergency veterinary clinic immediately!',
                'actions' => [
                    'Keep your pet calm and still',
                    'Do not give food or water',
                    'Transport carefully to prevent further injury',
                    'Call the clinic ahead if possible'
                ]
            ];
        } elseif (!empty($urgent)) {
            $instructions[] = [
                'type' => 'urgent',
                'message' => '⚠️ URGENT: Veterinary attention needed soon',
                'action' => 'Contact your veterinarian within the next few hours',
                'actions' => [
                    'Monitor your pet closely',
                    'Keep water available',
                    'Note any changes in condition',
                    'Prepare to visit the vet if condition worsens'
                ]
            ];
        }

        return $instructions;
    }
}