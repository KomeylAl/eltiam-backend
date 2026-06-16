<?php

namespace App\Models;

use App\Enums\AnswerNumber;
use App\Enums\QuestionNumber;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'date', 'time', 'q_number', 'a_number'])]
class Intervention extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'q_number' => QuestionNumber::class,
            'a_number' => AnswerNumber::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
