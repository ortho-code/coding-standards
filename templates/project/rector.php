<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\FuncCall\SortCallLikeNamedArgsRector;
use Rector\CodingStyle\Rector\String_\SimplifyQuoteEscapeRector;
use Rector\Config\RectorConfig;
use Rector\DeadCode\Rector\FunctionLike\NarrowWideUnionReturnTypeRector;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;
use Rector\Set\ValueObject\SetList;
use Rector\ValueObject\PhpVersion;

// The shared Rector set: evaluated by Rector inside the consumer project, never by this package.
return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->sets([
        SetList::CODE_QUALITY,
        SetList::CODING_STYLE,
        SetList::DEAD_CODE,
        SetList::PHP_VERSION_BASED_SET,
        SetList::TYPE_DECLARATION,
    ]);

    $rectorConfig->phpVersion(PhpVersion::PHP_82); // the tier's runtime floor; raise it with the php requirement, never ahead of it

    $rectorConfig->rules([
        ClassPropertyAssignToConstructorPromotionRector::class,
    ]);

    $rectorConfig->skip([
        NarrowWideUnionReturnTypeRector::class, // a wide return type is a contract
        SimplifyQuoteEscapeRector::class, // contradicts single quotes always
        SortCallLikeNamedArgsRector::class, // argument order is the author's
    ]);

    $rectorConfig->importNames();
    $rectorConfig->importShortClasses(false);
    $rectorConfig->removeUnusedImports();
    $rectorConfig->reportUnusedSkips();
};
