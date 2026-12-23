<?php

declare(strict_types=1);

use Illuminate\Routing\Route as RegisteredRoute;
use Illuminate\Support\Facades\Route;

it('exposes no state-changing routes without auth', function (): void {
    $unprotected = collect(Route::getRoutes()->getRoutes())
        ->reject(fn (RegisteredRoute $route): bool => array_diff($route->methods(), ['GET', 'HEAD', 'OPTIONS']) === [])
        ->reject(fn (RegisteredRoute $route): bool => in_array('auth', $route->gatherMiddleware(), true))
        ->map(fn (RegisteredRoute $route): string => $route->uri())
        ->values()
        ->all();

    expect($unprotected)->toBe([]);
});
