<?php

namespace App\Http\Controllers\Therapist;

use App\Http\Controllers\Controller;
use App\Http\Resources\WordGameResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientWordGameController extends Controller
{
    public function index(User $patient): AnonymousResourceCollection
    {
        $this->authorize('view', $patient);

        $wordGames = $patient->wordGames()
            ->latest('date')
            ->latest('time')
            ->get();

        return WordGameResource::collection($wordGames);
    }
}
