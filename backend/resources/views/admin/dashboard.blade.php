@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
    <p class="text-gray-600">Overview of your Pet Diagnosis system</p>
</div>

<!-- Statistics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-lg">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Total Consultations</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_consultations'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-lg">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Today's Consultations</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $stats['consultations_today'] ?? 0 }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-lg">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Average Rating</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $feedbackStats['average_rating'] ?? 0 }}/5</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-lg">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-gray-600">Helpful Feedback</p>
                <p class="text-2xl font-semibold text-gray-900">{{ $feedbackStats['helpful_percentage'] ?? 0 }}%</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Additional Stats -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Species Distribution -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Species Distribution</h3>
        <div class="space-y-2">
            @if(isset($stats['species_breakdown']) && count($stats['species_breakdown']) > 0)
                @foreach($stats['species_breakdown'] as $species => $count)
                <div class="flex justify-between items-center">
                    <span class="capitalize">{{ $species }}</span>
                    <div class="flex items-center">
                        <div class="w-32 bg-gray-200 rounded-full h-2 mr-2">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($count / max($stats['total_consultations'], 1)) * 100 }}%"></div>
                        </div>
                        <span class="text-sm text-gray-600">{{ $count }}</span>
                    </div>
                </div>
                @endforeach
            @else
                <p class="text-gray-500 text-center py-4">No consultation data available.</p>
            @endif
        </div>
    </div>

    <!-- Performance Stats -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Performance Metrics</h3>
        <div class="space-y-3">
            @if(isset($performanceStats) && count($performanceStats) > 0)
                @foreach($performanceStats as $endpoint => $data)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="capitalize">{{ str_replace('_', ' ', $endpoint) }}</span>
                        <span>{{ $data['avg_response_time'] ?? 0 }}ms</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        @php
                            $responseTime = $data['avg_response_time'] ?? 0;
                            $percentage = min(($responseTime / 1000) * 100, 100);
                            $color = $responseTime > 500 ? 'red' : ($responseTime > 200 ? 'yellow' : 'green');
                        @endphp
                        <div class="bg-{{ $color }}-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                    <div class="text-xs text-gray-500 mt-1">{{ $data['requests_count'] ?? 0 }} requests</div>
                </div>
                @endforeach
            @else
                <p class="text-gray-500 text-center py-4">No performance data available.</p>
            @endif
        </div>
    </div>
</div>

<!-- Common Symptoms -->
<div class="mt-8 bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-4">Most Common Symptoms</h3>
    <div class="flex flex-wrap gap-2">
        @if(isset($stats['common_symptoms']) && count($stats['common_symptoms']) > 0)
            @foreach($stats['common_symptoms'] as $symptom => $count)
            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                {{ $symptom }} ({{ $count }})
            </span>
            @endforeach
        @else
            <p class="text-gray-500">No symptom data available.</p>
        @endif
    </div>
</div>
@endsection