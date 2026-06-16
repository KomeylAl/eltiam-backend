<?php

namespace App\Http\Controllers\Sync;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sync\SyncSafetyPlansRequest;
use App\Services\SyncService;
use Illuminate\Http\JsonResponse;

class SafetyPlanSyncController extends Controller
{
    public function __invoke(SyncSafetyPlansRequest $request, SyncService $syncService): JsonResponse
    {
        $inserted = $syncService->syncSafetyPlans(
            $request->user(),
            $request->validated('data'),
        );

        return response()->json([
            'success' => true,
            'inserted' => $inserted,
        ]);
    }
}
