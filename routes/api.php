<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Sync\InterventionSyncController;
use App\Http\Controllers\Sync\MeasurementSyncController;
use App\Http\Controllers\Sync\SafetyPlanSyncController;
use App\Http\Controllers\Sync\SocialProblemSyncController;
use App\Http\Controllers\Sync\WordGameSyncController;
use App\Http\Controllers\Therapist\PatientController;
use App\Http\Controllers\Therapist\PatientInterventionController;
use App\Http\Controllers\Therapist\PatientMeasurementController;
use App\Http\Controllers\Therapist\PatientSafetyPlanController;
use App\Http\Controllers\Therapist\PatientSocialProblemController;
use App\Http\Controllers\Therapist\PatientWordGameController;
use App\Http\Controllers\Therapist\RiskAlertController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('measurements/sync', MeasurementSyncController::class);
    Route::post('interventions/sync', InterventionSyncController::class);
    Route::post('social-problems/sync', SocialProblemSyncController::class);
    Route::post('word-games/sync', WordGameSyncController::class);
    Route::post('safety-plans/sync', SafetyPlanSyncController::class);

    Route::middleware('therapist')->prefix('therapist')->group(function (): void {
        Route::apiResource('patients', PatientController::class);

        Route::get('patients/{patient}/measurements', [PatientMeasurementController::class, 'index']);
        Route::get('patients/{patient}/interventions', [PatientInterventionController::class, 'index']);
        Route::get('patients/{patient}/social-problems', [PatientSocialProblemController::class, 'index']);
        Route::get('patients/{patient}/word-games', [PatientWordGameController::class, 'index']);
        Route::get('patients/{patient}/safety-plans', [PatientSafetyPlanController::class, 'index']);

        Route::get('alerts', [RiskAlertController::class, 'index']);
    });
});
