<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class SyncService
{
    public function syncMeasurements(User $user, array $records): int
    {
        return DB::transaction(function () use ($user, $records) {
            $inserted = 0;

            foreach ($records as $record) {
                $user->measurements()->create([
                    'date' => $record['date'],
                    'time' => $record['time'],
                    'q_number' => $record['q_number'],
                    'a_number' => $record['a_number'],
                ]);

                $inserted++;
            }

            return $inserted;
        });
    }

    public function syncInterventions(User $user, array $records): int
    {
        return DB::transaction(function () use ($user, $records) {
            $inserted = 0;

            foreach ($records as $record) {
                $user->interventions()->create([
                    'date' => $record['date'],
                    'time' => $record['time'],
                    'q_number' => $record['q_number'],
                    'a_number' => $record['a_number'],
                ]);

                $inserted++;
            }

            return $inserted;
        });
    }

    public function syncSocialProblems(User $user, array $records): int
    {
        return DB::transaction(function () use ($user, $records) {
            $inserted = 0;

            foreach ($records as $record) {
                $user->socialProblems()->create([
                    'problem' => $record['problem'],
                    'reason' => $record['reason'] ?? null,
                    'solutions' => $record['solutions'] ?? null,
                    'evaluations' => $record['evaluations'] ?? null,
                    'bestindex' => $record['bestindex'] ?? null,
                    'plan' => $record['plan'] ?? null,
                    'date' => $record['date'],
                    'time' => $record['time'],
                ]);

                $inserted++;
            }

            return $inserted;
        });
    }

    public function syncWordGames(User $user, array $records): int
    {
        return DB::transaction(function () use ($user, $records) {
            $inserted = 0;

            foreach ($records as $record) {
                $user->wordGames()->create([
                    'point' => $record['point'],
                    'date' => $record['date'],
                    'time' => $record['time'],
                ]);

                $inserted++;
            }

            return $inserted;
        });
    }

    public function syncSafetyPlans(User $user, array $records): int
    {
        return DB::transaction(function () use ($user, $records) {
            $inserted = 0;

            foreach ($records as $record) {
                $user->safetyPlans()->create([
                    'question_one' => $record['question_one'] ?? null,
                    'question_two' => $record['question_two'] ?? null,
                    'thinking_feelings' => $record['thinking_feelings'] ?? null,
                    'self_help' => $record['self_help'] ?? null,
                    'others_help' => $record['others_help'] ?? null,
                    'close_people_list' => $record['close_people_list'] ?? null,
                    'close_friends_thoughts' => $record['close_friends_thoughts'] ?? null,
                    'phone_calls' => $record['phone_calls'] ?? null,
                    'protected_places' => $record['protected_places'] ?? null,
                    'date' => $record['date'],
                    'time' => $record['time'],
                ]);

                $inserted++;
            }

            return $inserted;
        });
    }
}
