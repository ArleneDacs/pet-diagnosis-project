<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnosis Results - Pet Disease Diagnosis Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">
    <!-- Add this at the TOP of the file, right after opening body -->
@if(!empty($emergency_check['instructions']))
    @foreach($emergency_check['instructions'] as $instruction)
        <div class="border-l-4 {{ $instruction['type'] === 'emergency' ? 'border-red-500 bg-red-50' : 'border-yellow-500 bg-yellow-50' }} p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    @if($instruction['type'] === 'emergency')
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                    @else
                        <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    @endif
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium {{ $instruction['type'] === 'emergency' ? 'text-red-800' : 'text-yellow-800' }}">
                        {{ $instruction['message'] }}
                    </h3>
                    <div class="mt-2 text-sm {{ $instruction['type'] === 'emergency' ? 'text-red-700' : 'text-yellow-700' }}">
                        <p class="font-semibold">{{ $instruction['action'] }}</p>
                        <ul class="list-disc list-inside mt-1">
                            @foreach($instruction['actions'] as $action)
                                <li>{{ $action }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-center text-blue-600 mb-8">
            🐶 Diagnosis Results
        </h1>

        <div class="max-w-4xl mx-auto">
            <!-- Pet Info Summary -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Pet Information</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-gray-600">Name</p>
                        <p class="font-semibold">
                            {{ $consultation->pet_name ?? $petInfo['pet_name'] }}
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-600">Species</p>
                        <p class="font-semibold">
                            {{ ucfirst($consultation->species ?? $petInfo['species']) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-600">Age</p>
                        <p class="font-semibold">
                            {{ $consultation->age ?? $petInfo['age'] }} years
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-600">Weight</p>
                        <p class="font-semibold">
                            {{ $consultation->weight ?? $petInfo['weight'] }} kg
                        </p>
                    </div>
                </div>
                @if(!$consultation)
                    <div class="mt-4 p-3 bg-yellow-100 border border-yellow-400 rounded">
                        <p class="text-yellow-800 text-sm">Note: Consultation not saved to database</p>
                    </div>
                @endif
            </div>

            <!-- Predictions -->
<!-- Enhanced Predictions Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h2 class="text-xl font-semibold mb-4">Possible Conditions & Treatment Suggestions</h2>
    
    @if(count($predictions) > 0)
        <div class="space-y-6">
            @foreach($predictions as $prediction)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{{ $prediction['disease'] }}</h3>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                    {{ number_format($prediction['probability'] * 100, 1) }}% probability
                                </span>
                                @if(isset($prediction['urgency']))
                                    <span class="bg-{{ $prediction['urgency'] == 'high' ? 'red' : ($prediction['urgency'] == 'medium' ? 'yellow' : 'green') }}-100 text-{{ $prediction['urgency'] == 'high' ? 'red' : ($prediction['urgency'] == 'medium' ? 'yellow' : 'green') }}-800 text-xs px-2 py-1 rounded">
                                        {{ ucfirst($prediction['urgency']) }} urgency
                                    </span>
                                @endif
                                @if(isset($prediction['contagious']) && $prediction['contagious'])
                                    <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded">
                                        Contagious
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if(!empty($prediction['symptoms_matched']))
                        <div class="mt-3">
                            <p class="text-sm font-medium text-gray-700 mb-1">Matching symptoms:</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($prediction['symptoms_matched'] as $symptom)
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">
                                        {{ $symptom }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if(!empty($prediction['treatments']))
                        <div class="mt-3">
                            <p class="text-sm font-medium text-gray-700 mb-1">💊 Veterinary Treatments:</p>
                            <ul class="text-sm text-gray-600 list-disc list-inside">
                                @foreach($prediction['treatments'] as $treatment)
                                    <li>{{ $treatment }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(!empty($prediction['home_care']))
                        <div class="mt-3">
                            <p class="text-sm font-medium text-gray-700 mb-1">🏠 Home Care Tips:</p>
                            <ul class="text-sm text-gray-600 list-disc list-inside">
                                @foreach($prediction['home_care'] as $care)
                                    <li>{{ $care }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(!empty($prediction['prevention']))
                        <div class="mt-3">
                            <p class="text-sm font-medium text-gray-700 mb-1">🛡️ Prevention:</p>
                            <ul class="text-sm text-gray-600 list-disc list-inside">
                                @foreach($prediction['prevention'] as $prevent)
                                    <li>{{ $prevent }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-500 text-center py-4">No specific conditions identified based on the symptoms provided.</p>
    @endif
</div>

            <!-- Action Buttons -->
            <div class="flex gap-4 justify-center">
                <a href="{{ route('diagnosis.index') }}" 
                   class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                    New Diagnosis
                </a>
                <a href="{{ route('diagnosis.history') }}" 
                   class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700">
                    View History
                </a>
            </div>

            <!-- Disclaimer -->
            <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <p class="text-sm text-yellow-800 text-center">
                    ⚠️ <strong>Important:</strong> This is an AI-assisted diagnosis tool and should not replace professional veterinary care. 
                    Always consult with a qualified veterinarian for accurate diagnosis and treatment.
                </p>
            </div>
        </div>
    </div>
    @if(!$consultation || !$consultation->feedback_provided)
<div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
    <h3 class="text-lg font-semibold text-blue-800 mb-2">Help Us Improve!</h3>
    <p class="text-blue-700 mb-4">Your feedback helps make our diagnosis system more accurate for all pets.</p>
    @if($consultation)
        <a href="{{ route('feedback.create', $consultation->id) }}" 
           class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 inline-flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
            </svg>
            Provide Feedback
        </a>
    @endif
</div>
@endif
</body>
</html>