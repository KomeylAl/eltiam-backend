<?php

namespace App\Providers;

use App\Models\Intervention;
use App\Models\Measurement;
use App\Models\User;
use App\Observers\InterventionObserver;
use App\Observers\MeasurementObserver;
use App\Policies\PatientPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(User::class, PatientPolicy::class);

        Measurement::observe(MeasurementObserver::class);
        Intervention::observe(InterventionObserver::class);

        Route::bind('patient', function (string $value): User {
            return User::query()
                ->patients()
                ->whereKey($value)
                ->firstOrFail();
        });
    }
}
