<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Tests\Unit\Rules;

use Illuminate\Database\Migrations\Migration;
use PHPStan\Rules\Rule;
use PHPStan\ShouldNotHappenException;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\TestDox;
use TeamRadHQ\PHPStan\Rules\AnonymousMigrationsRule;
use TeamRadHQ\PHPStan\Tests\Fixtures\TestSetupException;
use TeamRadHQ\PHPStan\Tests\RuleTestCase;

/**
 * @extends RuleTestCase<AnonymousMigrationsRule>
 */
#[CoversClass(AnonymousMigrationsRule::class)]
final class AnonymousMigrationsRuleTest extends RuleTestCase
{
    /**
     * The expected message that's displayed for the error.
     */
    public static function expectedMessage(
        string $className = 'NamedMigration',
    ): string {

        return sprintf('Migration class "%s" should be anonymous.', $className)
            . PHP_EOL . '    💡 Resolve automatically with with AnonymousMigrationsRector rector rule. '
            . PHP_EOL . 'See: https://github.com/team-rad-hq/phpstan-laravel-migrations-rules';
    }

    /**
     * @throws TestSetupException
     */
    #[TestDox('A named migration class the directly extends the Migration class should fail.')]
    public function test_named_migration_class_fails(): void
    {
        $this->analyse(
            [self::migrationFixture('NamedMigration.php')],
            [[self::expectedMessage(), 9]]
        );
    }

    /**
     * @throws TestSetupException
     */
    #[TestDox('An anonymous migration class should pass.')]
    public function test_anonymous_migration_class_passes(): void
    {
        $this->analyse([self::migrationFixture('valid_anonymous_migration.php')], []);
    }

    /**
     * @throws ShouldNotHappenException
     */
    protected function getRule(): Rule
    {
        return new AnonymousMigrationsRule(
            self::createReflectionProvider(),
            targetClasses: [Migration::class],
            ignoreClasses: []
        );
    }
}
