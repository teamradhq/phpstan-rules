<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Tests;

use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase as PHPStanRuleTestCase;
use TeamRadHQ\PHPStan\Tests\Fixtures\HasPaths;
use TeamRadHQ\PHPStan\Tests\Fixtures\TestSetupException;

/**
 * @template TRule of Rule
 * @extends PHPStanRuleTestCase<TRule>
 */
abstract class RuleTestCase extends PHPStanRuleTestCase
{
    use HasPaths;

    /**
     * @throws TestSetupException
     */
    public static function getAdditionalConfigFiles(): array
    {
        return [self::basePath('/phpstan.neon')];
    }
}
