<?php

namespace App\Http\Controllers\Sync;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sync\SyncSocialProblemsRequest;
use App\Services\SyncService;
use Illuminate\Http\JsonResponse;

class SocialProblemSyncController extends Controller
{
    public function __invoke(SyncSocialProblemsRequest $request, SyncService $syncService): JsonResponse
    {
        $inserted = $syncService->syncSocialProblems(
            $request->user(),
            $request->validated('data'),
        );

        return response()->json([
            'success' => true,
            'inserted' => $inserted,
        ]);
    }
}
