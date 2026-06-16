<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\SafetyPlan */
class SafetyPlanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'question_one' => $this->question_one,
            'question_two' => $this->question_two,
            'thinking_feelings' => $this->thinking_feelings,
            'self_help' => $this->self_help,
            'others_help' => $this->others_help,
            'close_people_list' => $this->close_people_list,
            'close_friends_thoughts' => $this->close_friends_thoughts,
            'phone_calls' => $this->phone_calls,
            'protected_places' => $this->protected_places,
            'date' => $this->date?->toDateString(),
            'time' => $this->time,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
