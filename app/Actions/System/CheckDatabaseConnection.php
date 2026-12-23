<?php

declare(strict_types=1);

namespace App\Actions\System;

use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\QueryException;

final readonly class CheckDatabaseConnection
{
    public function __construct(private ConnectionInterface $connection) {}

    /**
     * Причина сбоя уходит в журнал: наружу отдаём только итог, без деталей подключения.
     */
    public function handle(): bool
    {
        try {
            $this->connection->select('select 1');

            return true;
        } catch (QueryException $exception) {
            report($exception);

            return false;
        }
    }
}
