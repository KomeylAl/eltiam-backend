<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Http\Resources\SafetyPlanResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientSafetyPlanController extends Controller
{
    public function index(User $patient): AnonymousResourceCollection
    {
        $this->authorize('view', $patient);

        $safetyPlans = $patient->safetyPlans()
            ->latest('date')
            ->latest('time')
            ->get();

        return SafetyPlanResource::collection($safetyPlans);
    }
}
