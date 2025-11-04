<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Disease Diagnosis Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo/Brand -->
                <div class="flex items-center space-x-3">
                    <span class="text-2xl">🐶</span>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Pet Diagnosis</h1>
                        <p class="text-sm text-gray-600">Health Assistant</p>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="flex items-center space-x-6">
                    <a href="{{ route('diagnosis.index') }}" 
                       class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('diagnosis.index') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('diagnosis.history') }}" 
                       class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('diagnosis.history') ? 'text-blue-600 border-b-2 border-blue-600' : '' }}">
                        History
                    </a>
                    
                    <!-- Admin Button -->
                    @if(request()->is('admin*'))
                        <a href="{{ route('diagnosis.index') }}" 
                           class="bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            <span>Back to Site</span>
                        </a>
                    @else
                        <a href="{{ route('admin.login') }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>Admin Login</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-blue-600 mb-2">
                Pet Disease Diagnosis Assistant
            </h1>
            <p class="text-gray-600 text-lg">AI-powered pet health assessment</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Diagnosis Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Enter Pet Information</h2>
                
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('diagnosis.predict') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pet Name</label>
                            <input type="text" name="pet_name" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="e.g., Max, Luna">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Species</label>
                            <select name="species" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Species</option>
                                <option value="dog">Dog</option>
                                <option value="cat">Cat</option>
                                <option value="bird">Bird</option>
                                <option value="rabbit">Rabbit</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Breed (Optional)</label>
                            <input type="text" name="breed" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="e.g., Labrador, Siamese">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Age (years)</label>
                                <input type="number" name="age" step="0.1" min="0" max="50" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="0.5">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Weight (kg)</label>
                                <input type="number" name="weight" step="0.1" min="0.1" max="200" required 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="5.0">
                            </div>
                        </div>
                    </div>

                    <!-- Quick Symptom Selector -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quick Symptom Selector</label>
                        <div class="flex flex-wrap gap-2 mb-2" id="symptom-tags">
                            @foreach($availableSymptoms as $symptom)
                                <button type="button" 
                                        class="symptom-tag bg-gray-200 hover:bg-blue-200 px-3 py-1 rounded-full text-sm transition border border-gray-300"
                                        onclick="addSymptom('{{ $symptom }}')">
                                    {{ $symptom }}
                                </button>
                            @endforeach
                        </div>
                        <textarea name="symptoms" id="symptoms-input" rows="4" required 
                            placeholder="Describe your pet's symptoms in detail, or click symptoms above..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        <p class="text-sm text-gray-500 mt-1">Click symptoms above to add them quickly</p>
                    </div>

                    <button type="submit" 
                        class="w-full bg-blue-600 text-white py-3 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 font-medium text-lg transition">
                        🐾 Analyze Symptoms
                    </button>
                </form>
            </div>

            <!-- Recent Consultations -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold">Recent Consultations</h2>
                    <a href="{{ route('diagnosis.history') }}" 
                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        View All
                    </a>
                </div>
                
                @if($consultations->count() > 0)
                    <div class="space-y-3">
                        @foreach($consultations as $consultation)
                            <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition cursor-pointer"
                                 onclick="window.location='{{ route('diagnosis.view', $consultation->id) }}'">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2 mb-1">
                                            <h3 class="font-semibold text-gray-800">{{ $consultation->pet_name }}</h3>
                                            <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full">
                                                {{ ucfirst($consultation->species) }}
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600 mb-1">{{ Str::limit($consultation->symptoms, 60) }}</p>
                                        <div class="flex items-center space-x-4 text-xs text-gray-500">
                                            <span>{{ $consultation->age }} years</span>
                                            <span>{{ $consultation->weight }} kg</span>
                                        </div>
                                    </div>
                                    <span class="text-xs text-gray-400 whitespace-nowrap">{{ $consultation->created_at->format('M j') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="text-gray-400 mb-3">
                            <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <p class="text-gray-500">No consultations yet.</p>
                        <p class="text-gray-400 text-sm mt-1">Submit your first diagnosis to see it here</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="mb-2">🐶 Pet Disease Diagnosis Assistant</p>
            <p class="text-gray-400 text-sm">AI-powered pet health assessment system</p>
            <div class="mt-4 flex justify-center space-x-6 text-sm text-gray-300">
                <span>Always consult a veterinarian for professional medical advice</span>
            </div>
        </div>
    </footer>

    <script>
    function addSymptom(symptom) {
        const textarea = document.getElementById('symptoms-input');
        const current = textarea.value.trim();
        
        if (current === '') {
            textarea.value = symptom;
        } else if (!current.includes(symptom)) {
            // Add comma if not first symptom
            textarea.value = current + (current.endsWith(',') ? ' ' : ', ') + symptom;
        }
        
        // Visual feedback
        const buttons = document.querySelectorAll('.symptom-tag');
        buttons.forEach(btn => {
            if (btn.textContent.trim() === symptom) {
                btn.classList.add('bg-blue-500', 'text-white', 'border-blue-500');
                setTimeout(() => {
                    btn.classList.remove('bg-blue-500', 'text-white', 'border-blue-500');
                }, 1000);
            }
        });
    }

    // Auto-resize textarea
    document.getElementById('symptoms-input').addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Add loading state to form submission
    document.querySelector('form').addEventListener('submit', function() {
        const button = this.querySelector('button[type="submit"]');
        button.innerHTML = '🔍 Analyzing...';
        button.disabled = true;
        button.classList.add('opacity-50');
    });
    </script>
</body>
</html>