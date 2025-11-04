<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provide Feedback - Pet Diagnosis</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold text-center text-blue-600 mb-2">Provide Feedback</h1>
            <p class="text-center text-gray-600 mb-8">Help us improve our diagnosis accuracy</p>

            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Original Consultation</h2>
                <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                    <div><strong>Pet:</strong> {{ $consultation->pet_name }}</div>
                    <div><strong>Species:</strong> {{ ucfirst($consultation->species) }}</div>
                    <div><strong>Symptoms:</strong> {{ $consultation->symptoms }}</div>
                    <div><strong>Date:</strong> {{ $consultation->created_at->format('M j, Y') }}</div>
                </div>

                @if(!empty($predictions))
                <div class="border-t pt-4">
                    <h3 class="font-semibold mb-2">AI Predictions:</h3>
                    @foreach(array_slice($predictions, 0, 3) as $prediction)
                    <div class="flex justify-between items-center py-1">
                        <span>{{ $prediction['disease'] }}</span>
                        <span class="text-blue-600">{{ number_format($prediction['probability'] * 100, 1) }}%</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <form action="{{ route('feedback.store', $consultation->id) }}" method="POST" class="bg-white rounded-lg shadow-md p-6">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">How accurate was the diagnosis?</label>
                    <div class="flex justify-between items-center">
                        @for($i = 1; $i <= 5; $i++)
                        <label class="flex flex-col items-center cursor-pointer">
                            <input type="radio" name="accuracy_rating" value="{{ $i }}" class="hidden peer" required>
                            <div class="w-12 h-12 rounded-full border-2 border-gray-300 flex items-center justify-center peer-checked:bg-blue-500 peer-checked:border-blue-500 peer-checked:text-white mb-1 transition">
                                {{ $i }}
                            </div>
                            <span class="text-xs text-gray-500">
                                @if($i === 1) Very Poor
                                @elseif($i === 2) Poor
                                @elseif($i === 3) Average
                                @elseif($i === 4) Good
                                @else Excellent
                                @endif
                            </span>
                        </label>
                        @endfor
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Was the diagnosis helpful?</label>
                    <div class="flex gap-4">
                        <label class="flex items-center">
                            <input type="radio" name="was_helpful" value="1" class="mr-2" required>
                            <span>Yes, it was helpful</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="was_helpful" value="0" class="mr-2">
                            <span>No, it wasn't helpful</span>
                        </label>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Actual Diagnosis (if known)</label>
                    <input type="text" name="actual_diagnosis" 
                           placeholder="What was the actual diagnosis from your vet?"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Comments</label>
                    <textarea name="comments" rows="4" 
                              placeholder="Any other feedback or suggestions..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-blue-600 text-white py-3 rounded-md hover:bg-blue-700 font-medium">
                        Submit Feedback
                    </button>
                    <a href="{{ route('diagnosis.history') }}" class="flex-1 bg-gray-500 text-white py-3 rounded-md hover:bg-gray-600 text-center font-medium">
                        Skip Feedback
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add visual feedback for star ratings
        document.querySelectorAll('input[name="accuracy_rating"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('input[name="accuracy_rating"]').forEach(r => {
                    const label = r.parentElement;
                    const circle = label.querySelector('div');
                    if (r.checked) {
                        circle.classList.add('bg-blue-500', 'border-blue-500', 'text-white');
                    } else {
                        circle.classList.remove('bg-blue-500', 'border-blue-500', 'text-white');
                    }
                });
            });
        });
    </script>
</body>
</html>