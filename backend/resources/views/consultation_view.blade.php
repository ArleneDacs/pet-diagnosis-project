<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation Details - Pet Diagnosis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-blue-600">Consultation Details</h1>
                <div class="flex gap-4">
                    <a href="{{ route('diagnosis.history') }}" 
                       class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700">
                        ← Back to History
                    </a>
                    <a href="{{ route('diagnosis.index') }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        New Diagnosis
                    </a>
                </div>
            </div>

            <!-- Pet Information -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Pet Information</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                    <div>
                        <p class="text-gray-600">Name</p>
                        <p class="font-semibold">{{ $consultation->pet_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Species</p>
                        <p class="font-semibold">{{ ucfirst($consultation->species) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Breed</p>
                        <p class="font-semibold">{{ $consultation->breed ?? 'Not specified' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Age</p>
                        <p class="font-semibold">{{ $consultation->age }} years</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Weight</p>
                        <p class="font-semibold">{{ $consultation->weight }} kg</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Date</p>
                        <p class="font-semibold">{{ $consultation->created_at->format('M j, Y g:i A') }}</p>
                    </div>
                </div>
            </div>

            <!-- Symptoms -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Reported Symptoms</h2>
                <p class="text-gray-700 bg-gray-50 p-4 rounded-lg">{{ $consultation->symptoms }}</p>
            </div>

            <!-- Predictions -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">AI Diagnosis Results</h2>
                
                @if(count($predictions) > 0)
                    <div class="space-y-4">
                        @foreach($predictions as $prediction)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $prediction['disease'] }}</h3>
                                    <span class="bg-blue-100 text-blue-800 text-sm font-medium px-2 py-1 rounded">
                                        {{ number_format($prediction['probability'] * 100, 1) }}% probability
                                    </span>
                                </div>
                                
                                @if(!empty($prediction['symptoms_matched']))
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-600 mb-1">Matching symptoms:</p>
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

                                @if(isset($prediction['urgency']))
                                    <div class="mt-3">
                                        <p class="text-sm font-medium text-gray-700 mb-1">Urgency Level:</p>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $prediction['urgency'] == 'high' ? 'bg-red-100 text-red-800' : 
                                               ($prediction['urgency'] == 'medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                                            {{ ucfirst($prediction['urgency']) }} priority
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-4">No diagnosis results available for this consultation.</p>
                @endif
            </div>

            <!-- Feedback Section -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Feedback</h2>
                
                @if($consultation->feedback)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <svg class="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-medium text-green-800">Feedback Provided</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <p class="text-gray-600">Accuracy Rating</p>
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-5 h-5 {{ $i <= $consultation->feedback->accuracy_rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                    <span class="ml-2 text-gray-700">{{ $consultation->feedback->accuracy_rating }}/5</span>
                                </div>
                            </div>
                            <div>
                                <p class="text-gray-600">Was Helpful</p>
                                <p class="font-semibold {{ $consultation->feedback->was_helpful ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $consultation->feedback->was_helpful ? 'Yes' : 'No' }}
                                </p>
                            </div>
                            @if($consultation->feedback->actual_diagnosis)
                            <div class="col-span-2">
                                <p class="text-gray-600">Actual Diagnosis</p>
                                <p class="font-semibold">{{ $consultation->feedback->actual_diagnosis }}</p>
                            </div>
                            @endif
                            @if($consultation->feedback->comments)
                            <div class="col-span-2">
                                <p class="text-gray-600">Comments</p>
                                <p class="text-gray-700 bg-gray-50 p-3 rounded">{{ $consultation->feedback->comments }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 text-center">
                        <h3 class="text-lg font-semibold text-blue-800 mb-2">Help Us Improve!</h3>
                        <p class="text-blue-700 mb-4">Your feedback helps make our diagnosis system more accurate.</p>
                        <a href="{{ route('feedback.create', $consultation->id) }}" 
                           class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Provide Feedback
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>