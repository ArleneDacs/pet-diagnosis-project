<?php

namespace App\Http\Controllers;

use App\Models\PetConsultation;
use App\Services\MLService;
use App\Services\EmergencyDetector;
use App\Services\PerformanceService; // ADD THIS IMPORT
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class DiagnosisController extends Controller
{
    protected $mlService;
    protected $emergencyDetector;

    public function __construct(MLService $mlService, EmergencyDetector $emergencyDetector)
    {
        $this->mlService = $mlService;
        $this->emergencyDetector = $emergencyDetector;
    }

    public function index()
    {
        $startTime = microtime(true);

        // Cache symptoms for 1 hour
        $symptomsData = Cache::remember('available_symptoms', 3600, function () {
            return $this->mlService->getAvailableSymptoms();
        });

        // Cache recent consultations for 5 minutes
        $consultations = Cache::remember('recent_consultations', 300, function () {
            return PetConsultation::latest()->take(10)->get();
        });
        
        $responseTime = PerformanceService::logResponseTime($startTime, 'diagnosis_index');
        
        return view('diagnosis', [
            'consultations' => $consultations,
            'availableSymptoms' => $symptomsData['symptoms'] ?? [],
            'responseTime' => $responseTime // Optional: show to admin users
        ]);
    }

public function predict(Request $request)
{
    $startTime = microtime(true);

    $validated = $request->validate([
        'pet_name' => 'required|string|max:255',
        'species' => ['required', Rule::in(['dog', 'cat', 'bird', 'rabbit'])],
        'breed' => 'nullable|string|max:255',
        'age' => 'required|numeric|min:0|max:50',
        'weight' => 'required|numeric|min:0.1|max:200',
        'symptoms' => 'required|string|min:10'
    ]);

    Log::info('=== DIAGNOSIS FORM SUBMITTED ===');
    Log::info('Form data:', $validated);

    // Create cache key based on symptoms and pet info
    $cacheKey = 'diagnosis_' . md5($validated['symptoms'] . $validated['species'] . $validated['age']);

    // Try to get from cache first
    $prediction = Cache::remember($cacheKey, 1800, function () use ($validated) {
        Log::info('Calling ML service...');
        $mlResult = $this->mlService->predictDisease($validated);
        
        if (!$mlResult) {
            Log::info('ML service failed, using fallback prediction');
            $mlResult = $this->fallbackPrediction($validated);
        }
        
        Log::info('Prediction result:', $mlResult);
        return $mlResult;
    });

    // Check for emergencies (not cached)
    $emergencyCheck = $this->emergencyDetector->checkEmergencyLevel($validated['symptoms']);

    // Save consultation to database - WITH MORE DEBUGGING
 // Save consultation to database - ROBUST VERSION
$consultation = null;
try {
    Log::info('=== ATTEMPTING TO SAVE TO DATABASE ===');
    
    // Method 1: Try create first
    $consultation = PetConsultation::create([
        'pet_name' => $validated['pet_name'],
        'species' => $validated['species'],
        'breed' => $validated['breed'],
        'age' => (float)$validated['age'],
        'weight' => (float)$validated['weight'],
        'symptoms' => $validated['symptoms'],
        'prediction_results' => $prediction['predictions'] ?? [],
        'explanation' => $prediction['explanation'] ?? []
    ]);

    Log::info('✅ CONSULTATION SAVED SUCCESSFULLY WITH CREATE!');
    Log::info('Consultation ID: ' . $consultation->id);
    
} catch (\Exception $e) {
    Log::error('❌ CREATE FAILED: ' . $e->getMessage());
    
    // Method 2: Try manual insert as fallback
    try {
        Log::info('=== TRYING MANUAL INSERT ===');
        $consultationId = \Illuminate\Support\Facades\DB::table('pet_consultations')->insertGetId([
            'pet_name' => $validated['pet_name'],
            'species' => $validated['species'],
            'breed' => $validated['breed'],
            'age' => (float)$validated['age'],
            'weight' => (float)$validated['weight'],
            'symptoms' => $validated['symptoms'],
            'prediction_results' => json_encode($prediction['predictions'] ?? []),
            'explanation' => json_encode($prediction['explanation'] ?? []),
            'feedback_provided' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        $consultation = PetConsultation::find($consultationId);
        Log::info('✅ MANUAL INSERT SUCCESSFUL! ID: ' . $consultationId);
        
    } catch (\Exception $e2) {
        Log::error('❌ MANUAL INSERT ALSO FAILED: ' . $e2->getMessage());
        $consultation = null;
    }
}
    $responseTime = PerformanceService::logResponseTime($startTime, 'diagnosis_predict');
    
    return view('results', [
        'consultation' => $consultation,
        'petInfo' => $validated,
        'predictions' => $prediction['predictions'] ?? [],
        'explanation' => $prediction['explanation'] ?? [],
        'matched_symptoms' => $prediction['matched_symptoms'] ?? [],
        'emergency_check' => $emergencyCheck,
        'responseTime' => $responseTime
    ]);
}

    public function view($id)
    {
        $consultation = PetConsultation::findOrFail($id);
        
        return view('consultation_view', [
            'consultation' => $consultation,
            'predictions' => $consultation->prediction_results ?? [],
            'explanation' => $consultation->explanation ?? []
        ]);
    }

    private function fallbackPrediction($petData)
    {
        $symptoms = strtolower($petData['symptoms']);
        
        $possibleConditions = [
            [
                'disease' => 'Gastrointestinal Issue',
                'probability' => 0.8,
                'symptoms_matched' => ['vomiting', 'diarrhea']
            ],
            [
                'disease' => 'Respiratory Infection',
                'probability' => 0.7, 
                'symptoms_matched' => ['coughing', 'sneezing', 'runny nose']
            ],
            [
                'disease' => 'General Infection',
                'probability' => 0.6,
                'symptoms_matched' => ['fever', 'lethargy', 'loss of appetite']
            ],
            [
                'disease' => 'Ear Infection',
                'probability' => 0.5,
                'symptoms_matched' => ['head shaking', 'ear scratching']
            ]
        ];
        
        $matchedConditions = [];
        foreach ($possibleConditions as $condition) {
            $foundSymptoms = [];
            foreach ($condition['symptoms_matched'] as $symptom) {
                if (str_contains($symptoms, $symptom)) {
                    $foundSymptoms[] = $symptom;
                }
            }
            
            if (count($foundSymptoms) > 0) {
                $matchedConditions[] = [
                    'disease' => $condition['disease'],
                    'probability' => $condition['probability'],
                    'symptoms_matched' => $foundSymptoms
                ];
            }
        }
        
        // If no conditions matched, provide a general response
        if (empty($matchedConditions)) {
            $matchedConditions[] = [
                'disease' => 'General Health Concern',
                'probability' => 0.3,
                'symptoms_matched' => ['general symptoms']
            ];
        }
        
        return [
            'predictions' => array_slice($matchedConditions, 0, 3),
            'matched_symptoms' => [],
            'explanation' => ['note' => 'Using fallback diagnosis system']
        ];
    }

public function history(Request $request)
{
    try {
        $query = PetConsultation::query();
        
        // Search by pet name
        if ($request->has('search') && $request->search != '') {
            $query->where('pet_name', 'like', '%' . $request->search . '%');
        }
        
        // Filter by species
        if ($request->has('species') && $request->species != '') {
            $query->where('species', $request->species);
        }
        
        // Filter by date
        if ($request->has('date_from') && $request->date_from != '') {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to != '') {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $consultations = $query->latest()->paginate(20);
        
    } catch (\Exception $e) {
        Log::error('Error loading history: ' . $e->getMessage());
        $consultations = collect([]); // Return empty collection on error
    }
    
    return view('history', compact('consultations'));
}
}