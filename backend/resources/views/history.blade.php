<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation History - Pet Diagnosis Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-blue-600">Consultation History</h1>
            <div class="flex gap-4">
                <a href="{{ route('diagnosis.index') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    New Diagnosis
                </a>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <form action="{{ route('diagnosis.history') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search Pet Name</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter pet name...">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Species</label>
                    <select name="species" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Species</option>
                        <option value="dog" {{ request('species') == 'dog' ? 'selected' : '' }}>Dog</option>
                        <option value="cat" {{ request('species') == 'cat' ? 'selected' : '' }}>Cat</option>
                        <option value="bird" {{ request('species') == 'bird' ? 'selected' : '' }}>Bird</option>
                        <option value="rabbit" {{ request('species') == 'rabbit' ? 'selected' : '' }}>Rabbit</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                    <input type="date" name="date_from" value="{{ request('date_from') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        @if($consultations->count() > 0)
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pet & Symptoms</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Species</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age/Weight</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Results</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($consultations as $consultation)
                            <tr class="hover:bg-gray-50 cursor-pointer" onclick="window.location='{{ route('diagnosis.view', $consultation->id) }}'">
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900">{{ $consultation->pet_name }}</div>
                                    <div class="text-sm text-gray-500 mt-1">{{ Str::limit($consultation->symptoms, 80) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ ucfirst($consultation->species) }}
                                    </span>
                                    @if($consultation->breed)
                                        <div class="text-xs text-gray-500 mt-1">{{ $consultation->breed }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div>{{ $consultation->age }} years</div>
                                    <div class="text-xs text-gray-500">{{ $consultation->weight }} kg</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $consultation->created_at->format('M j, Y') }}
                                    <div class="text-xs text-gray-400">{{ $consultation->created_at->format('g:i A') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @if(!empty($consultation->prediction_results))
                                        @php
                                            $topPrediction = collect($consultation->prediction_results)->first();
                                        @endphp
                                        @if($topPrediction)
                                            <span class="font-medium">{{ $topPrediction['disease'] ?? 'Unknown' }}</span>
                                            <div class="text-xs text-gray-500">
                                                {{ number_format(($topPrediction['probability'] ?? 0) * 100, 1) }}% probability
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-gray-400">No results</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $consultations->links() }}
            </div>
@else
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <div class="text-gray-400 mb-4">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2 2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </div>
        <p class="text-gray-500 text-lg mb-4">No consultation history found.</p>
        <p class="text-gray-400 text-sm mb-4">Submit a diagnosis to see it appear here.</p>
        <a href="{{ route('diagnosis.index') }}" 
           class="inline-block bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
            Start First Diagnosis
        </a>
    </div>
@endif
    </div>

    <style>
    tr:hover {
        background-color: #f9fafb;
    }
    </style>
</body>
</html>