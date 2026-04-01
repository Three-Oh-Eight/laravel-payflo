<?php

declare(strict_types=1);

namespace ThreeOhEight\Payflo;

use Illuminate\Support\ServiceProvider;

class PayfloServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/payflo.php', 'payflo');

        $this->app->singleton(PayfloManager::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/payflo.php' => config_path('payflo.php'),
            ], 'payflo-config');
        }
    }
}
