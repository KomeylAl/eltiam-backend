<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Http\Resources\SocialProblemResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientSocialProblemController extends Controller
{
    public function index(User $patient): AnonymousResourceCollection
    {
        $this->authorize('view', $patient);

        $socialProblems = $patient->socialProblems()
            ->latest('date')
            ->latest('time')
            ->get();

        return SocialProblemResource::collection($socialProblems);
    }
}
