<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['therapist_id', 'role', 'name', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
            'password' => 'hashed',
        ];
    }

    public function isTherapist(): bool
    {
        return $this->role === UserRole::Therapist;
    }

    public function isPatient(): bool
    {
        return $this->role === UserRole::Patient;
    }

    public function therapist(): BelongsTo
    {
        return $this->belongsTo(self::class, 'therapist_id');
    }

    public function patients(): HasMany
    {
        return $this->hasMany(self::class, 'therapist_id')
            ->where('role', UserRole::Patient);
    }

    public function measurements(): HasMany
    {
        return $this->hasMany(Measurement::class);
    }

    public function interventions(): HasMany
    {
        return $this->hasMany(Intervention::class);
    }

    public function socialProblems(): HasMany
    {
        return $this->hasMany(SocialProblem::class);
    }

    public function wordGames(): HasMany
    {
        return $this->hasMany(WordGame::class);
    }

    public function safetyPlans(): HasMany
    {
        return $this->hasMany(SafetyPlan::class);
    }

    public function riskAlerts(): HasMany
    {
        return $this->hasMany(RiskAlert::class, 'patient_id');
    }

    public function scopePatients(Builder $query): Builder
    {
        return $query->where('role', UserRole::Patient);
    }

    public function scopeTherapists(Builder $query): Builder
    {
        return $query->where('role', UserRole::Therapist);
    }
}
