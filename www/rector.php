<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\Class_\InlineConstructorDefaultToPropertyRector;
use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\LevelSetList;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->skip([
        __DIR__ . '/src/MRQ/upload',
        __DIR__ . '/src/MRQ/jscript',
        __DIR__ . '/src/MRQ/images',
        __DIR__ . '/src/MRQ/help',
        __DIR__ . '/src/MRQ/css',
        __DIR__ . '/src/MRQ/Documents'
    ]);

    $rectorConfig->paths([
        __DIR__ . '/src/MRQ',
        __DIR__ . '/src/LuSGlobal'
    ]);

    // register a single rule
    //$rectorConfig->rule(InlineConstructorDefaultToPropertyRector::class);

    // define sets of rules
    $rectorConfig->sets([
         LevelSetList::UP_TO_PHP_81
    ]);
};
