<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\App;
use Orchestra\Testbench\TestCase as Orchestra;
use RuntimeException;
use TeamRadHQ\PHPStan\Providers\PHPStanServiceProvider;
use Tests\Fixtures\TestSetupException;

abstract class TestCase extends Orchestra
{
    /**
     * @var Application|null The application instance
     */
    protected $app;

    /**
     * @throws TestSetupException
     */
    public function app(): Application
    {
        try {
            if (is_null($app = $this->app ?? App::getInstance())) {
                throw new TestSetupException('Application instance not found.');
            }

            return $app;
        } catch (RuntimeException $runtimeException) {
            throw TestSetupException::wrap($runtimeException, 'Could not create Application instance.');
        }
    }

    /**
     * Get package providers.
     *
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            PHPStanServiceProvider::class,
        ];
    }

    /**
     * Define environment setup.
     *
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        // Setup default database to use sqlite :memory:
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }
}
