<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetConsultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_name',
        'species',
        'breed',
        'age', 
        'weight',
        'symptoms',
        'prediction_results',
        'explanation',
        'feedback_provided'
    ];

    protected $casts = [
        'prediction_results' => 'array',
        'explanation' => 'array',
        'feedback_provided' => 'boolean'
    ];

    public function feedback()
    {
        return $this->hasOne(ConsultationFeedback::class, 'consultation_id');
    }
}