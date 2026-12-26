<?php

// To support running PHP CS Fixer via PHAR file (e.g. in GitHub Actions)
require_once __DIR__ . '/vendor/netgen/layouts-coding-standard/lib/PhpCsFixer/Config.php';

return (new Netgen\Layouts\CodingStandard\PhpCsFixer\Config())
    ->addRules([
        // This line supports PHP 7.4, which does not allow trailing commas
        // in parameter lists, closure use lists or match expressions
        'trailing_comma_in_multiline' => ['elements' => ['arrays', 'arguments']],
    ])
    ->setFinder(
        PhpCsFixer\Finder::create()
            ->exclude(['vendor', 'node_modules'])
            ->in(__DIR__)
    )
;
