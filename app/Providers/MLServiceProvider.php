<?php

namespace App\Providers;

use App\Services\ML\PurePHPRandomForest;
use Illuminate\Support\ServiceProvider;

class MLServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(PurePHPRandomForest::class, function ($app) {
            return new PurePHPRandomForest();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
