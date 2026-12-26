<?php

declare(strict_types=1);

it('does not use the any type in TypeScript sources', function (): void {
    $files = new RegexIterator(
        new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__, 2).'/resources/js', FilesystemIterator::SKIP_DOTS)),
        '/\.tsx?$/',
    );

    $checked = 0;
    $offenders = [];

    /** @var SplFileInfo $file */
    foreach ($files as $file) {
        $checked++;

        if (preg_match('/(?:[:<|&,=(]|\bas|\bextends)\s*any\b/', (string) file_get_contents($file->getPathname())) === 1) {
            $offenders[] = $file->getPathname();
        }
    }

    expect($checked)->toBeGreaterThan(0)
        ->and($offenders)->toBe([]);
});
