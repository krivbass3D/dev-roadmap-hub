<?php

declare(strict_types=1);

/**
 * Matches "any" only in a type position, so prose in comments and JSX text is allowed.
 */
function usesAnyType(string $source): bool
{
    $before = '(?:=>|[:<|&,=(?\[]|\b(?:as|extends|keyof|readonly|satisfies|is|in))';
    $after = '(?=[ \t]*(?:[^\s\w]|(?:as|satisfies|extends)\b|$))';

    return preg_match("/{$before}\s*any\b{$after}/m", $source) === 1;
}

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

        if (usesAnyType((string) file_get_contents($file->getPathname()))) {
            $offenders[] = $file->getPathname();
        }
    }

    expect($checked)->toBeGreaterThan(0)
        ->and($offenders)->toBe([]);
});

it('detects the any type', function (string $source): void {
    expect(usesAnyType($source))->toBeTrue();
})->with([
    'let value: any;',
    "let value: any\nlet other = 1;",
    'function f(value: any): any {',
    'type F = () => any;',
    'type R = Record<string, any>;',
    'type A = readonly any[];',
    'type K = keyof any;',
    'const v = x as any;',
    'const v = x satisfies any;',
    'const v = x as any as string;',
    'const v = x as any satisfies Foo;',
    'type M = { [K in any]: 1 };',
    'const f = (x: unknown): x is any => true;',
    'type C = T extends string ? any : never;',
    "type T = [\n    any,\n];",
]);

it('allows the word any in prose and names', function (string $source): void {
    expect(usesAnyType($source))->toBeFalse();
})->with([
    '// (any value is fine)',
    '<p>Lessons, any time</p>',
    'const company: anything = many;',
]);
