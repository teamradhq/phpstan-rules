<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Rules;

use PhpParser\Node;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt\Class_;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ReflectionProvider;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;
use PHPStan\ShouldNotHappenException;

/**
 * @implements Rule<Class_>
 */
final class AnonymousMigrationsRule implements Rule
{
    /** @var class-string[] */
    private static array $targetClasses;

    /** @var class-string[] */
    private static array $ignoreClasses;

    /**
     * @param  class-string[]  $targetClasses
     * @param  class-string[]  $ignoreClasses
     *
     * @throws ShouldNotHappenException
     */
    public function __construct(
        private readonly ReflectionProvider $reflectionProvider,
        array $targetClasses,
        array $ignoreClasses
    ) {
        if (isset(self::$targetClasses, self::$ignoreClasses)) {
            return;
        }

        if ($targetClasses === []) {
            throw new ShouldNotHappenException('At least one target class must be provided.');
        }

        self::checkClasses($targetClasses, $ignoreClasses);
        self::checkClasses($ignoreClasses, prefix: 'Ignored');

        self::$targetClasses = $targetClasses;
        self::$ignoreClasses = $ignoreClasses;
    }

    /**
     * @param  string[]  $targets
     * @param  string[]  $ignores
     *
     * @phpstan-assert-if-true class-string[] $targets
     *
     * @throws ShouldNotHappenException
     */
    public static function checkClasses(array $targets, array $ignores = [], string $prefix = 'Target'): void
    {
        foreach ($targets as $target) {
            if (!is_string($target)) {
                throw new ShouldNotHappenException('%s class must be a string.');
            }

            if (!class_exists($target)) {
                throw new ShouldNotHappenException(sprintf('%s class "%s" does not exist.', $prefix, $target));
            }

            if (in_array($target, $ignores, true)) {
                throw new ShouldNotHappenException(sprintf('%s class "%s" is targeted and ignored.', $prefix, $target));
            }
        }
    }

    public function getNodeType(): string
    {
        return Class_::class;
    }

    /**
     * @param  Class_  $node
     *
     * @throws ShouldNotHappenException
     */
    public function processNode(Node $node, Scope $scope): array
    {
        if (
            $node instanceof Class_ === false
            || !$node->extends instanceof Name
            || $node->isAnonymous()
            || !$this->reflectionProvider->hasClass($scope->resolveName($node->extends))
            || $this->isAnyClassOrDescendant($scope->resolveName($node->extends), self::$ignoreClasses)
            || !$this->isAnyClassOrDescendant($scope->resolveName($node->extends), self::$targetClasses)
        ) {
            return [];
        }

        return [RuleErrorBuilder::message(
            sprintf(
                'Migration class "%s" should be anonymous.',
                $node->name,
            ),
        )
            ->file($scope->getFile())
            ->line($node->getLine())
            ->identifier('migrations.noAnonymous')
            ->tip(implode(PHP_EOL, [
                'Resolve automatically with with AnonymousMigrationsRector rector rule. ',
                'See: https://github.com/team-rad-hq/phpstan-laravel-migrations-rules',
            ]))
            ->build()];
    }

    /**
     * The child is the same class or descendent of any provided parent.
     *
     * @param  class-string[]  $parents
     */
    private function isAnyClassOrDescendant(string $child, array $parents): bool
    {
        return array_any(
            $parents,
            fn (string $parent): bool => $this->isClassOrDescendant($child, $parent)
        );
    }

    /**
     * The child is the same class as the parent or a descendant of the parent.
     */
    private function isClassOrDescendant(string $child, string $parent): bool
    {
        if (!$this->reflectionProvider->hasClass($parent)) {
            return false;
        }

        $classReflection = $this->reflectionProvider->getClass($child);
        $targetReflection = $this->reflectionProvider->getClass($parent);

        if ($classReflection->getName() === $targetReflection->getName()) {
            return true;
        }

        return $classReflection->isSubclassOfClass($targetReflection);
    }
}
