<?php

use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [DiagnosisController::class, 'index'])->name('diagnosis.index');
Route::post('/predict', [DiagnosisController::class, 'predict'])->name('diagnosis.predict');
Route::get('/history', [DiagnosisController::class, 'history'])->name('diagnosis.history');
Route::get('/consultation/{id}', [DiagnosisController::class, 'view'])->name('diagnosis.view');

// Feedback routes
Route::prefix('feedback')->group(function () {
    Route::get('/{consultationId}', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/{consultationId}', [FeedbackController::class, 'store'])->name('feedback.store');
});

// Simple Admin Auth Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    
    // Protected admin routes
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/consultations', [AdminController::class, 'consultations'])->name('admin.consultations');
        Route::get('/feedback', [AdminController::class, 'feedback'])->name('admin.feedback');
    });
});