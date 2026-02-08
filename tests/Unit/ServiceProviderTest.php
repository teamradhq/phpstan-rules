<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Tests\Unit;

use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use ReflectionClass;
use TeamRadHQ\PHPStan\Providers\PHPStanServiceProvider;
use TeamRadHQ\PHPStan\Tests\Fixtures\TestSetupException;
use TeamRadHQ\PHPStan\Tests\TestCase;

#[CoversClass(PHPStanServiceProvider::class)]
#[Group('Unit')]
#[Group('Setup')]
final class ServiceProviderTest extends TestCase
{
    /**
     * @throws TestSetupException
     */
    public function test_service_provider_is_registered(): void
    {
        self::assertArrayHasKey(PHPStanServiceProvider::class, $providers = $this->app()->getLoadedProviders());
        self::assertTrue($providers[PHPStanServiceProvider::class]);
    }

    public function test_config_is_loaded(): void
    {
        self::assertIsArray($config = Config::get('phpstan-rules'));
        self::assertArrayHasKey('enabled', $config);
        self::assertArrayHasKey('rules', $config);
    }

    public function test_config_has_expected_defaults(): void
    {
        self::assertTrue(Config::get('phpstan-rules.enabled'));
        self::assertIsArray(Config::get('phpstan-rules.rules'));
    }

    /**
     * @throws TestSetupException
     */
    public function test_app_environment_is_testing(): void
    {
        self::assertSame('testing', $this->app()->environment());
    }

    public function test_database_connection_is_configured(): void
    {
        self::assertSame('testing', $connection = Config::get('database.default'));
        self::assertSame('sqlite', Config::get(sprintf('database.connections.%s.driver', $connection)));
        self::assertSame(':memory:', Config::get(sprintf('database.connections.%s.database', $connection)));
    }

    public function test_strict_types_are_enforced(): void
    {
        $reflectionClass = new ReflectionClass($this);

        self::assertIsString($filename = $reflectionClass->getFileName());

        /** @var non-empty-string $filename */
        $content = file_get_contents($filename);

        self::assertIsString($content);
        self::assertStringContainsString('declare(strict_types=1);', $content);
    }
}
