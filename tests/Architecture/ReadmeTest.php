<?php

declare(strict_types=1);

function projectFile(string $path): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/'.$path);
}

/**
 * @return array<string, string> Image path => text description.
 */
function readmeImages(): array
{
    preg_match_all('/<img\b[^>]*>/', projectFile('README.md'), $tags);

    $images = [];
    foreach ($tags[0] as $tag) {
        preg_match('/\bsrc="([^"]*)"/', $tag, $source);
        preg_match('/\balt="([^"]*)"/', $tag, $description);
        $images[$source[1] ?? ''] = trim($description[1] ?? '');
    }

    return $images;
}

it('shows a desktop and a mobile screenshot with text descriptions', function (): void {
    expect(array_keys(readmeImages()))->toBe(['docs/images/home-desktop.png', 'docs/images/home-mobile.png'])
        ->and(array_filter(readmeImages()))->toHaveCount(2);
});

it('stores every README image in the repository as a valid PNG', function (): void {
    expect(readmeImages())->not->toBeEmpty();

    foreach (array_keys(readmeImages()) as $path) {
        expect(git(['ls-files', '--', $path])->getOutput())->toBe($path."\n")
            ->and(getimagesizefromstring(projectFile($path))['mime'] ?? null)->toBe('image/png');
    }
});

it('states the project stage and that there is no deployed site', function (): void {
    expect(projectFile('README.md'))
        ->toContain('**Status: early development, not deployed yet.**');
});

it('describes only the purpose of the platform in the owner description', function (): void {
    expect(projectFile('docs/01-PRD-PRODUCT-SPEC.md'))
        ->toContain('**Owner and audience:** A personal platform for studying Backend and AI Engineering.');
});
