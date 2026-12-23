<?php

declare(strict_types=1);

arch('strict types are used everywhere')
    ->expect('App')
    ->toUseStrictTypes();

arch('actions do not depend on controllers')
    ->expect('App\Actions')
    ->not->toUse('App\Http\Controllers');

arch('controllers are thin and do not query models directly')
    ->expect('App\Http\Controllers')
    ->not->toUse('Illuminate\Database\Eloquent\Model');

arch('debugging functions are not left in code')
    ->expect(['dd', 'dump', 'ray', 'var_dump'])
    ->not->toBeUsed();
