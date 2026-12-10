<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;
use Rector\PHPUnit\Set\PHPUnitSetList;
use Zing\CodingStandard\Set\RectorSetList;

return RectorConfig::configure()
    ->withPhpSets()
    ->withSets([PHPUnitSetList::PHPUNIT_CODE_QUALITY, RectorSetList::CUSTOM])
    ->withPHPStanConfigs([__DIR__ . '/phpstan.neon'])
    ->withBootstrapFiles([
        __DIR__ . '/vendor/squizlabs/php_codesniffer/autoload.php',
        __DIR__ . '/vendor/symplify/easy-coding-standard/vendor/autoload.php',
        __DIR__ . '/vendor/larastan/larastan/bootstrap.php',
    ])
    ->withPaths(
        [__DIR__ . '/packages', __DIR__ . '/ecs.php', __DIR__ . '/monorepo-builder.php', __DIR__ . '/rector.php']
    );
