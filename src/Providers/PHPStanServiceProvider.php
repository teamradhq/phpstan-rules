<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Providers;

use Illuminate\Support\ServiceProvider;

class PHPStanServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/phpstan-rules.php',
            'phpstan-rules'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/phpstan-rules.php' => config_path('phpstan-rules.php'),
            ], 'phpstan-rules-config');

            $this->publishes([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'phpstan-rules-migrations');
        }
    }
}
