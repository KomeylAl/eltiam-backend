<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'question_one',
    'question_two',
    'thinking_feelings',
    'self_help',
    'others_help',
    'close_people_list',
    'close_friends_thoughts',
    'phone_calls',
    'protected_places',
    'date',
    'time',
])]
class SafetyPlan extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
