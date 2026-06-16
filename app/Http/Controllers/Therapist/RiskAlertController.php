<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Http\Resources\RiskAlertResource;
use App\Models\RiskAlert;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RiskAlertController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $therapist = request()->user();

        $alerts = RiskAlert::query()
            ->with('patient')
            ->whereHas('patient', fn ($query) => $query->where('therapist_id', $therapist->id))
            ->latest()
            ->get();

        return RiskAlertResource::collection($alerts);
    }
}
