<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pet_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('pet_name');
            $table->string('species');
            $table->string('breed')->nullable();
            $table->float('age');
            $table->float('weight');
            $table->text('symptoms');
            $table->json('prediction_results')->nullable();
            $table->json('explanation')->nullable();
            $table->boolean('feedback_provided')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pet_consultations');
    }
};