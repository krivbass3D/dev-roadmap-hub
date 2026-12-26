<?php

declare(strict_types=1);

use Symfony\Component\Process\Process;

/**
 * The repository may belong to another user inside the container, which Git rejects by default.
 *
 * @param  list<string>  $arguments
 */
function git(array $arguments): Process
{
    $process = new Process(['git', '-c', 'safe.directory=*', ...$arguments], dirname(__DIR__, 2));
    $process->run();

    return $process;
}

/**
 * Runs the real hook with a fake "docker" that fails when its arguments contain the given text.
 */
function runPreCommit(string $failingCommand): Process
{
    $binaries = sys_get_temp_dir().'/pre-commit-'.bin2hex(random_bytes(8));
    mkdir($binaries);
    file_put_contents($binaries.'/docker', <<<'SH'
        #!/bin/sh
        case "$*" in
            *"$FAILING_COMMAND"*) exit 1 ;;
        esac
        SH);
    chmod($binaries.'/docker', 0755);

    try {
        $process = new Process(
            ['sh', '.githooks/pre-commit'],
            dirname(__DIR__, 2),
            ['PATH' => $binaries.':'.getenv('PATH'), 'FAILING_COMMAND' => $failingCommand],
        );
        $process->run();

        return $process;
    } finally {
        unlink($binaries.'/docker');
        rmdir($binaries);
    }
}

it('declares strict types in every PHP file of the project', function (): void {
    $listing = git(['ls-files', '--cached', '--others', '--exclude-standard', '--', '*.php', 'artisan', ':!*.blade.php'])
        ->mustRun()
        ->getOutput();

    $files = array_filter(
        explode("\n", trim($listing)),
        fn (string $file): bool => is_file(dirname(__DIR__, 2).'/'.$file),
    );
    $offenders = array_filter($files, fn (string $file): bool => preg_match(
        '/\A(?:#!.*\R)?<\?php\s+declare\(strict_types=1\);/',
        (string) file_get_contents(dirname(__DIR__, 2).'/'.$file),
    ) !== 1);

    expect($files)->toContain('artisan', 'public/index.php', 'tests/Pest.php')
        ->and(array_values($offenders))->toBe([]);
});

it('keeps the .env file out of Git', function (): void {
    // Succeeds only for a path that is both ignored and untracked.
    expect(git(['check-ignore', '--quiet', '.env'])->getExitCode())->toBe(0);
});

it('stores the pre-commit hook in the repository as an executable file', function (): void {
    expect(git(['ls-files', '--stage', '.githooks/pre-commit'])->getOutput())->toStartWith('100755 ');
});

it('accepts a commit when every check passes', function (): void {
    expect(runPreCommit('no such command')->getExitCode())->toBe(0);
});

it('rejects a commit when a check fails', function (string $command): void {
    expect(runPreCommit($command)->getExitCode())->not->toBe(0);
})->with([
    'Pint' => 'pint --test',
    'PHPStan' => 'phpstan analyse',
    'TypeScript' => 'npm run typecheck',
    'Pest' => 'vendor/bin/pest',
]);
