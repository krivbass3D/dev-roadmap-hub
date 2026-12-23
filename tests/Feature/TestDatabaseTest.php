<?php

declare(strict_types=1);

use Illuminate\Support\Facades\DB;

it('runs tests against the dedicated PostgreSQL database', function (): void {
    expect(DB::connection()->getDriverName())->toBe('pgsql')
        ->and(DB::scalar('select current_database()'))->toBe('dev_roadmap_test');
});
