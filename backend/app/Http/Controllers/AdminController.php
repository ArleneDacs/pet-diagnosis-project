<?php

namespace App\Http\Controllers;

use App\Models\PetConsultation;
use App\Models\ConsultationFeedback;
use App\Services\PerformanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        try {
            // Basic stats with error handling
            $stats = [
                'total_consultations' => PetConsultation::count(),
                'consultations_today' => PetConsultation::whereDate('created_at', today())->count(),
                'consultations_week' => PetConsultation::where('created_at', '>=', now()->subWeek())->count(),
                'species_breakdown' => $this->getSpeciesBreakdown(),
                'common_symptoms' => $this->getCommonSymptoms(),
            ];

            // Feedback stats with error handling
            $feedbackStats = [
                'total_feedback' => ConsultationFeedback::count(),
                'average_rating' => round(ConsultationFeedback::avg('accuracy_rating') ?? 0, 2),
                'helpful_percentage' => round((ConsultationFeedback::where('was_helpful', true)->count() / max(ConsultationFeedback::count(), 1)) * 100, 1),
            ];

            // Performance stats
            $performanceStats = PerformanceService::getPerformanceStats();

        } catch (\Exception $e) {
            // Fallback empty data if there's an error
            $stats = [
                'total_consultations' => 0,
                'consultations_today' => 0,
                'consultations_week' => 0,
                'species_breakdown' => [],
                'common_symptoms' => [],
            ];

            $feedbackStats = [
                'total_feedback' => 0,
                'average_rating' => 0,
                'helpful_percentage' => 0,
            ];

            $performanceStats = [];
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'feedbackStats' => $feedbackStats,
            'performanceStats' => $performanceStats
        ]);
    }

    private function getSpeciesBreakdown()
    {
        try {
            return PetConsultation::select('species', DB::raw('COUNT(*) as count'))
                ->groupBy('species')
                ->get()
                ->pluck('count', 'species');
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getCommonSymptoms($limit = 10)
    {
        try {
            return PetConsultation::select('symptoms')
                ->get()
                ->flatMap(function($consultation) {
                    return array_map('trim', explode(',', $consultation->symptoms));
                })
                ->filter()
                ->countBy()
                ->sortDesc()
                ->take($limit);
        } catch (\Exception $e) {
            return [];
        }
    }

    public function consultations()
    {
        try {
            $consultations = PetConsultation::with('feedback')
                ->latest()
                ->paginate(20);
        } catch (\Exception $e) {
            $consultations = collect([]);
        }

        return view('admin.consultations', compact('consultations'));
    }

    public function feedback()
    {
        try {
            $feedback = ConsultationFeedback::with('consultation')
                ->latest()
                ->paginate(20);
        } catch (\Exception $e) {
            $feedback = collect([]);
        }

        return view('admin.feedback', compact('feedback'));
    }
}