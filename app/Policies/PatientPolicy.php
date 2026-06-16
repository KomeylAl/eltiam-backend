<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === UserRole::Therapist;
    }

    public function view(User $user, User $patient): bool
    {
        return $this->ownsPatient($user, $patient);
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::Therapist;
    }

    public function update(User $user, User $patient): bool
    {
        return $this->ownsPatient($user, $patient);
    }

    public function delete(User $user, User $patient): bool
    {
        return $this->ownsPatient($user, $patient);
    }

    private function ownsPatient(User $therapist, User $patient): bool
    {
        return $therapist->role === UserRole::Therapist
            && $patient->role === UserRole::Patient
            && $patient->therapist_id === $therapist->id;
    }
}
