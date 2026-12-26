<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

use function Pest\Laravel\get;

/*
 * A temporary public directory keeps the test independent of a real build
 * and of the "hot" file left by a running Vite dev server.
 */
beforeEach(function (): void {
    $this->publicPath = sys_get_temp_dir().'/frontend-assets-'.bin2hex(random_bytes(8));

    File::ensureDirectoryExists($this->publicPath.'/build');
    File::put($this->publicPath.'/build/manifest.json', json_encode([
        'resources/css/app.css' => ['file' => 'assets/app-test.css', 'src' => 'resources/css/app.css', 'isEntry' => true],
        'resources/js/app.tsx' => ['file' => 'assets/app-test.js', 'src' => 'resources/js/app.tsx', 'isEntry' => true],
    ], JSON_THROW_ON_ERROR));

    app()->usePublicPath($this->publicPath);
});

afterEach(function (): void {
    File::deleteDirectory($this->publicPath);
});

it('links the built script and stylesheet in the page HTML', function (): void {
    get('/')
        ->assertOk()
        ->assertSee('/build/assets/app-test.js', escape: false)
        ->assertSee('/build/assets/app-test.css', escape: false);
});

it('has source files for the linked entry points', function (): void {
    expect(resource_path('js/app.tsx'))->toBeFile()
        ->and(resource_path('css/app.css'))->toBeFile();
});

it('declares the page language as English', function (): void {
    get('/')->assertSee('<html lang="en">', escape: false);
});
