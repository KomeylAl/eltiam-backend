<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Http\Resources\InterventionResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientInterventionController extends Controller
{
    public function index(User $patient): AnonymousResourceCollection
    {
        $this->authorize('view', $patient);

        $interventions = $patient->interventions()
            ->latest('date')
            ->latest('time')
            ->get();

        return InterventionResource::collection($interventions);
    }
}
