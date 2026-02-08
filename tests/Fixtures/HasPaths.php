<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Tests\Fixtures;

use Symfony\Component\Filesystem\Path;

trait HasPaths
{
    private static string $root;

    /**
     * Get an application base path.
     * @throws TestSetupException
     */
    protected static function basePath(string $path): string
    {
        if (!isset(self::$root)) {
            $root = dirname(__DIR__);
            $found = false;

            while ($root !== '/' && !($found = file_exists($root . '/composer.json'))) {
                $root = dirname($root);
            }

            if (!$found) {
                throw new TestSetupException('Cannot set root directory. No composer.json found.');
            }

            self::$root = $root;
        }


        return Path::canonicalize(Path::join(self::$root, $path));
    }

    /**
     * @throws TestSetupException
     */
    protected static function migrationFixture(string $path): string
    {
        return self::basePath(Path::join('tests/Fixtures/Migrations', $path));
    }
}
