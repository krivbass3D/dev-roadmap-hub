# ADR-002: Local environment and quality checks of the application skeleton

* **Status:** Accepted
* **Date:** 2026-12-26
* **Feature:** `docs/prd/laravel-skeleton.md`

## Context
The skeleton must start from a fresh clone using only the README, and every change must pass the same checks on any machine.

## Decisions
1. **All tools run in the `app` container.** PHP, Composer and Node.js are not required on the host. The container waits for `vendor/autoload.php` before it starts the web server, so `composer install` can run inside it on a fresh clone.
2. **Host ports and the Compose project name are configurable.** `APP_PORT`, `VITE_PORT`, `FORWARD_DB_PORT` and `COMPOSE_PROJECT_NAME` in `.env` allow a second copy with its own containers and data.
3. **The pre-commit hook is stored in `.githooks`.** It runs Pint, PHPStan, the TypeScript check and Pest, and rejects the commit if any of them fails.

## Trade-offs
* Every commit runs all checks and needs running containers. This is slower, but errors are found before they reach the history.
* The hook works only after `git config core.hooksPath .githooks`. There is no CI on GitHub yet, so a clone without this setting has no automatic protection.
* Installing packages through a Windows bind mount takes several minutes.
* The Claude Code hooks run on the host, while Pest runs in a Linux container. Windows path handling in these hooks is therefore checked by hand.
