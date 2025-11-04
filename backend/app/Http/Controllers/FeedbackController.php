<?php

namespace App\Http\Controllers;

use App\Models\PetConsultation;
use App\Models\ConsultationFeedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function create($consultationId)
    {
        $consultation = PetConsultation::findOrFail($consultationId);
        
        return view('feedback', [
            'consultation' => $consultation,
            'predictions' => $consultation->prediction_results ?? []
        ]);
    }

    public function store(Request $request, $consultationId)
    {
        $validated = $request->validate([
            'accuracy_rating' => 'required|integer|between:1,5',
            'was_helpful' => 'required|boolean',
            'comments' => 'nullable|string|max:1000',
            'actual_diagnosis' => 'nullable|string|max:255'
        ]);

        $consultation = PetConsultation::findOrFail($consultationId);

        // Create or update feedback
        $consultation->feedback()->create($validated);
        
        // Mark consultation as having feedback
        $consultation->update(['feedback_provided' => true]);

        return redirect()->route('diagnosis.history')
            ->with('success', 'Thank you for your feedback! It helps improve our diagnosis system.');
    }

    public function analytics()
    {
        $totalFeedback = ConsultationFeedback::count();
        $averageRating = ConsultationFeedback::avg('accuracy_rating');
        $helpfulPercentage = ConsultationFeedback::where('was_helpful', true)->count() / max($totalFeedback, 1) * 100;
        
        $ratingDistribution = ConsultationFeedback::selectRaw('accuracy_rating, COUNT(*) as count')
            ->groupBy('accuracy_rating')
            ->orderBy('accuracy_rating')
            ->get()
            ->pluck('count', 'accuracy_rating');

        $commonActualDiagnoses = ConsultationFeedback::whereNotNull('actual_diagnosis')
            ->selectRaw('actual_diagnosis, COUNT(*) as count')
            ->groupBy('actual_diagnosis')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return view('feedback_analytics', [
            'totalFeedback' => $totalFeedback,
            'averageRating' => round($averageRating, 2),
            'helpfulPercentage' => round($helpfulPercentage, 1),
            'ratingDistribution' => $ratingDistribution,
            'commonDiagnoses' => $commonActualDiagnoses
        ]);
    }
}