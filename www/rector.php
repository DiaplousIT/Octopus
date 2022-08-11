<?php

declare(strict_types=1);

use Rector\Php71\Rector\FuncCall\RemoveExtraParametersRector;
use Rector\DeadCode\Rector\Assign\RemoveUnusedVariableAssignRector;
use Rector\Php80\Rector\Catch_\RemoveUnusedVariableInCatchRector;
use Rector\Config\RectorConfig;
use Rector\Set\ValueObject\LevelSetList;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->parallel(2400, 4, 20);
    //$rectorConfig->disableParallel();

    $rectorConfig->paths([
        __DIR__ . '/src/MRQ',
        __DIR__ . '/src/LuSGlobal'
    ]);

    $rectorConfig->skip([
        __DIR__ . '/src/MRQ/uploads',
        __DIR__ . '/src/MRQ/jscript',
        __DIR__ . '/src/MRQ/images',
        __DIR__ . '/src/MRQ/help',
        __DIR__ . '/src/MRQ/css',
        __DIR__ . '/src/MRQ/Documents',
        __DIR__ . '/src/MRQ/Save',
        __DIR__ . '/src/MRQ/PHPMailer/docs',
        __DIR__ . '/src/MRQ/PHPMailer/examples',
        __DIR__ . '/src/MRQ/PHPMailer/test',
        __DIR__ . '/src/MRQ/PHPMailer/test_script',
        __DIR__ . '/src/MRQ/lib/fpdf/doc',
        __DIR__ . '/src/MRQ/lib/fpdf/tutorial',
	__DIR__ . '/src/MRQ/lib/cl_db_mysqli.php',
	__DIR__ . '/src/MRQ/adm/lib/cl_db_mysqli.php',
	RemoveExtraParametersRector::class,
	RemoveUnusedVariableInCatchRector::class,
        RemoveUnusedVariableAssignRector::class
    ]);

    // register a single rule
    //$rectorConfig->rule(InlineConstructorDefaultToPropertyRector::class);

    // define sets of rules
    $rectorConfig->sets([
         LevelSetList::UP_TO_PHP_81
    ]);
};
