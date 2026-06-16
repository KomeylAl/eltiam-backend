<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class TherapistSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['phone' => '09120000000'],
            [
                'name' => 'Demo Therapist',
                'password' => 'password',
                'role' => UserRole::Therapist,
                'therapist_id' => null,
            ],
        );
    }
}
