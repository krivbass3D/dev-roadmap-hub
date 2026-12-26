<?php

declare(strict_types=1);

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;
use function Pest\Laravel\withoutVite;

// Page data does not depend on a frontend build; the assets have their own test.
beforeEach(function (): void {
    withoutVite();
});

it('opens for a guest and reports that the database is available', function (): void {
    get('/')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Home')
            ->where('databaseAvailable', true));
});

it('stays open and hides technical details when the database is down', function (): void {
    Exceptions::fake();
    config(['database.connections.pgsql.port' => 1, 'session.driver' => 'file']);
    DB::purge('pgsql');

    get('/')
        ->assertOk()
        ->assertInertia(fn (AssertableInertia $page) => $page
            ->component('Home')
            ->where('databaseAvailable', false))
        ->assertDontSee('SQLSTATE')
        ->assertDontSee('Connection refused');

    Exceptions::assertReported(QueryException::class);
});
