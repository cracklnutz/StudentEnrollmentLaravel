<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Rules\PrerequisiteRule;
use App\Rules\SlotRule;
use App\Services\EnrollmentService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(EnrollmentService::class, function () {
        return new EnrollmentService([
            new PrerequisiteRule(),
            new SlotRule(),
        ]);
    });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
