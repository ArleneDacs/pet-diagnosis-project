<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationFeedback extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'accuracy_rating',
        'was_helpful',
        'comments',
        'actual_diagnosis'
    ];

    public function consultation()
    {
        return $this->belongsTo(PetConsultation::class);
    }
}