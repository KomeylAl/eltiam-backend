<?php

namespace App\Http\Controllers\Sync;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sync\SyncInterventionsRequest;
use App\Http\Requests\Sync\SyncMeasurementsRequest;
use App\Http\Requests\Sync\SyncSafetyPlansRequest;
use App\Http\Requests\Sync\SyncSocialProblemsRequest;
use App\Http\Requests\Sync\SyncWordGamesRequest;
use App\Services\SyncService;
use Illuminate\Http\JsonResponse;

class MeasurementSyncController extends Controller
{
    public function __invoke(SyncMeasurementsRequest $request, SyncService $syncService): JsonResponse
    {
        $inserted = $syncService->syncMeasurements(
            $request->user(),
            $request->validated('data'),
        );

        return response()->json([
            'success' => true,
            'inserted' => $inserted,
        ]);
    }
}
