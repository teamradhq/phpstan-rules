<?php

declare(strict_types=1);

namespace TeamRadHQ\PHPStan\Tests\Fixtures;

use PhpParser\NodeTraverser;
use PhpParser\Parser;
use PhpParser\ParserFactory;

class NodeHelper
{
    protected static Parser $parser;

    protected static NodeTraverser $traverser;

    public static function parser(): Parser
    {
        if (!isset(static::$parser)) {
            static::$parser = (new ParserFactory)->createForNewestSupportedVersion();
        }

        return static::$parser;
    }
}
