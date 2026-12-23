<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\System\CheckDatabaseConnection;
use Inertia\Inertia;
use Inertia\Response;

final class HomeController extends Controller
{
    public function __invoke(CheckDatabaseConnection $checkDatabaseConnection): Response
    {
        return Inertia::render('Home', [
            'databaseAvailable' => $checkDatabaseConnection->handle(),
        ]);
    }
}
