<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'therapist_id' => null,
            'role' => UserRole::Therapist,
            'name' => fake()->name(),
            'phone' => fake()->unique()->numerify('09#########'),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function therapist(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Therapist,
            'therapist_id' => null,
        ]);
    }

    public function patient(?User $therapist = null): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Patient,
            'therapist_id' => $therapist?->id,
        ]);
    }
}
