<?php

declare(strict_types=1);

use Symfony\Component\Process\Process;
use Tests\TestCase;

pest()->extend(TestCase::class)->in('Feature');

/**
 * The repository may belong to another user inside the container, which Git rejects by default.
 *
 * @param  list<string>  $arguments
 */
function git(array $arguments): Process
{
    $process = new Process(['git', '-c', 'safe.directory=*', ...$arguments], dirname(__DIR__));
    $process->run();

    return $process;
}
