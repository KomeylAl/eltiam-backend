<?php

namespace App\Http\Controllers\Sync;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sync\SyncWordGamesRequest;
use App\Services\SyncService;
use Illuminate\Http\JsonResponse;

class WordGameSyncController extends Controller
{
    public function __invoke(SyncWordGamesRequest $request, SyncService $syncService): JsonResponse
    {
        $inserted = $syncService->syncWordGames(
            $request->user(),
            $request->validated('data'),
        );

        return response()->json([
            'success' => true,
            'inserted' => $inserted,
        ]);
    }
}
