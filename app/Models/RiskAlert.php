<?php

namespace App\Models;

use App\Enums\RiskLevel;
use App\Enums\RiskSourceType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'patient_id',
    'source_type',
    'source_id',
    'risk_level',
    'reviewed_at',
])]
class RiskAlert extends Model
{
    protected function casts(): array
    {
        return [
            'source_type' => RiskSourceType::class,
            'risk_level' => RiskLevel::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}
