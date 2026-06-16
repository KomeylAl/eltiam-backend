<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\SocialProblem */
class SocialProblemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'problem' => $this->problem,
            'reason' => $this->reason,
            'solutions' => $this->solutions,
            'evaluations' => $this->evaluations,
            'bestindex' => $this->bestindex,
            'plan' => $this->plan,
            'date' => $this->date?->toDateString(),
            'time' => $this->time,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
