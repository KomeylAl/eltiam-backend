<?php

namespace App\Http\Controllers\Sync;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sync\SyncInterventionsRequest;
use App\Services\SyncService;
use Illuminate\Http\JsonResponse;

class InterventionSyncController extends Controller
{
    public function __invoke(SyncInterventionsRequest $request, SyncService $syncService): JsonResponse
    {
        $inserted = $syncService->syncInterventions(
            $request->user(),
            $request->validated('data'),
        );

        return response()->json([
            'success' => true,
            'inserted' => $inserted,
        ]);
    }
}
