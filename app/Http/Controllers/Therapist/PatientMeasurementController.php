<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Http\Resources\MeasurementResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientMeasurementController extends Controller
{
    public function index(User $patient): AnonymousResourceCollection
    {
        $this->authorize('view', $patient);

        $measurements = $patient->measurements()
            ->latest('date')
            ->latest('time')
            ->get();

        return MeasurementResource::collection($measurements);
    }
}
