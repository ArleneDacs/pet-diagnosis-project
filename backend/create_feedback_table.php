<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "Creating consultation_feedback table...\n";

try {
    // Create consultation_feedback table if it doesn't exist
    if (!Illuminate\Support\Facades\Schema::hasTable('consultation_feedback')) {
        Illuminate\Support\Facades\Schema::create('consultation_feedback', function ($table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('pet_consultations')->onDelete('cascade');
            $table->tinyInteger('accuracy_rating');
            $table->boolean('was_helpful')->default(true);
            $table->text('comments')->nullable();
            $table->string('actual_diagnosis')->nullable();
            $table->timestamps();
        });
        echo "✅ consultation_feedback table created successfully!\n";
    } else {
        echo "✅ consultation_feedback table already exists.\n";
    }
    
    // Verify
    $tables = Illuminate\Support\Facades\DB::select("SELECT name FROM sqlite_master WHERE type='table'");
    echo "Current tables:\n";
    foreach ($tables as $table) {
        echo " - " . $table->name . "\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}