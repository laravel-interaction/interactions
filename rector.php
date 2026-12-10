<?php

declare(strict_types=1);

use Rector\Naming\Rector\ClassMethod\RenameParamToMatchTypeRector;
use Rector\PHPUnit\Set\PHPUnitSetList;
use Rector\Set\ValueObject\LevelSetList;
use Zing\CodingStandard\Set\RectorSetList;

use \Rector\Config\RectorConfig;
    return RectorConfig::configure()
    ->withPhpSets()
    ->withSets([ PHPUnitSetList::PHPUNIT_CODE_QUALITY, RectorSetList::CUSTOM])
    ->withPHPStanConfigs([__DIR__ . '/phpstan.neon'])
    ->withBootstrapFiles([
        __DIR__ . '/vendor/squizlabs/php_codesniffer/autoload.php',
        __DIR__ . '/vendor/symplify/easy-coding-standard/vendor/autoload.php',
        __DIR__ . '/vendor/larastan/larastan/bootstrap.php',
    ])
    ->withSkip([RenameParamToMatchTypeRector::class])
    ->withPaths(
        [__DIR__ . '/packages', __DIR__ . '/ecs.php', __DIR__ . '/monorepo-builder.php', __DIR__ . '/rector.php']
    );

