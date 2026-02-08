<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Tests\Feature;

use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Artisan;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Group;
use RuntimeException;
use Symfony\Component\Console\Exception\CommandNotFoundException;
use TeamRadHQ\PHPStan\Providers\PHPStanServiceProvider;
use TeamRadHQ\PHPStan\Tests\Fixtures\TestSetupException;
use TeamRadHQ\PHPStan\Tests\TestCase;

#[CoversClass(PHPStanServiceProvider::class)]
#[Group('Feature')]
#[Group('Setup')]
final class ApplicationBootstrapTest extends TestCase
{
    /**
     * @throws TestSetupException
     * @throws RuntimeException
     */
    public function test_application_is_bootstrapped(): void
    {
        self::assertInstanceOf(Application::class, $this->app);
        self::assertTrue($this->app()->isBooted());
        self::assertTrue($this->app()->bound(ConsoleKernel::class));
        self::assertSame('testing', $this->app()->environment());
        self::assertSame('testing', config('app.env'));
        self::assertIsString($namespace = $this->app()->getNamespace());
        self::assertNotEmpty($namespace);
    }

    /**
     * @throws CommandNotFoundException
     */
    public function test_artisan_command_can_be_executed(): void
    {
        $exitCode = Artisan::call('help', ['command_name' => 'list']);

        self::assertSame(0, $exitCode);

        $output = Artisan::output();

        self::assertIsString($output);
        self::assertNotEmpty(trim($output));
        self::assertStringContainsString('list', $output);
    }

    /**
     * @throws TestSetupException
     */
    public function test_package_config_can_be_published(): void
    {
        self::assertFileDoesNotExist($this->app()->configPath('phpstan-rules.php'));
        self::assertFileExists(dirname(__DIR__, 2) . '/config/phpstan-rules.php');
    }

    /**
     * @throws BindingResolutionException
     * @throws PDOException
     * @throws TestSetupException
     */
    public function test_database_can_be_accessed(): void
    {
        self::assertInstanceOf(PDO::class, $pdo = $this->app()->make('db')->connection()->getPdo());
        self::assertSame('sqlite', $pdo->getAttribute(PDO::ATTR_DRIVER_NAME));
    }

    /**
     * @throws TestSetupException
     */
    public function test_service_container_is_functional(): void
    {
        self::assertTrue($this->app()->bound('config'));
        self::assertTrue($this->app()->bound('db'));
        self::assertTrue($this->app()->bound('files'));
        self::assertTrue($this->app()->bound('log'));
    }

    /**
     * @throws TestSetupException
     */
    public function test_base_path_is_correct(): void
    {
        self::assertIsString($basePath = $this->app()->basePath());
        self::assertDirectoryExists($basePath);
        self::assertFileExists($basePath . '/bootstrap/app.php');
    }

    /**
     * @throws TestSetupException
     */
    public function test_config_path_is_correct(): void
    {
        self::assertIsString($configPath = $this->app()->configPath());
        self::assertStringEndsWith('config', $configPath);
    }

    /**
     * @throws TestSetupException
     */
    public function test_storage_path_exists(): void
    {
        self::assertIsString($storagePath = $this->app()->storagePath());
        self::assertNotEmpty($storagePath);
    }
}
