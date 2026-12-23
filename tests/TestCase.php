<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Закэшированный конфиг игнорирует phpunit.xml, и тесты ушли бы в базу разработки.
     */
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        $database = $app->make('config')->get('database.connections.pgsql.database');

        if ($database !== 'dev_roadmap_test') {
            throw new RuntimeException('Тесты должны использовать dev_roadmap_test. Выполните php artisan config:clear.');
        }

        return $app;
    }
}
