# DevRoadmap Hub

A learning and interview preparation platform for developers, built with Laravel, React and PostgreSQL.

**Status: early development, not deployed yet.** The repository currently contains the application skeleton: one public page that shows whether the database is available, and the automated checks that every change must pass. The roadmap, lessons and quizzes are planned and not implemented yet.

## Screenshots

The home page at the current stage, on a desktop and on a phone:

<p>
  <img src="docs/images/home-desktop.png" width="600" alt="Home page on a desktop: the project name, a one-line description and the status Database is available">
  <img src="docs/images/home-mobile.png" width="170" alt="Home page on a phone: the same project name, description and database status in one column">
</p>

## Tech stack

- PHP 8.4, Laravel 12
- Inertia.js 2, React 19, TypeScript in strict mode, Tailwind CSS 4, Vite 7
- PostgreSQL 17
- Pest 4, PHPStan level 8 (Larastan), Laravel Pint
- Docker Compose for local development

## Requirements

- Git
- Docker with Docker Compose 2.23.1 or newer (on Windows: Docker Desktop, started before the first step)

PHP, Composer and Node.js are not needed on your machine: they run inside the `app` container.

## Getting started

Run the commands from any POSIX shell; on Windows, use Git Bash.

1. Clone the repository and turn on its Git hooks:

   ```sh
   git clone https://github.com/krivbass3D/dev-roadmap-hub.git
   cd dev-roadmap-hub
   git config core.hooksPath .githooks
   ```

2. Create your local settings file:

   ```sh
   cp .env.example .env
   ```

   If port 8000, 5173 or 5432 is already in use, set other ports now: see [Port is already in use](#port-is-already-in-use).

3. Build and start the containers. The first build takes several minutes:

   ```sh
   docker compose up -d --build
   ```

4. Install the PHP packages and create the application key. On Windows this can take several minutes:

   ```sh
   docker compose exec -T app composer install
   docker compose exec -T app php artisan key:generate
   ```

   The web server starts by itself once the packages are installed.

5. Create the database tables:

   ```sh
   docker compose exec -T app php artisan migrate
   ```

6. Install the frontend packages and build the page:

   ```sh
   docker compose exec -T app npm ci
   docker compose exec -T app npm run build
   ```

7. Open <http://localhost:8000>. The page shows "Database is available".

8. Check that everything works:

   ```sh
   docker compose exec -T app ./vendor/bin/pest
   ```

## Everyday commands

| Task | Command |
| :--- | :--- |
| Start the containers | `docker compose up -d` |
| Stop the containers, keep the data | `docker compose down` |
| Start the frontend dev server with live reload | `docker compose exec app npm run dev` |
| Build the frontend | `docker compose exec -T app npm run build` |
| Run all tests | `docker compose exec -T app ./vendor/bin/pest` |
| Run the static analysis | `docker compose exec -T app ./vendor/bin/phpstan analyse` |
| Check TypeScript types | `docker compose exec -T app npm run typecheck` |
| Check the PHP code style | `docker compose exec -T app ./vendor/bin/pint --test` |
| Fix the PHP code style | `docker compose exec -T app ./vendor/bin/pint` |
| Show the application server log | `docker compose logs app` |

Tests use a separate database, `dev_roadmap_test`, and do not change the development data in `dev_roadmap`.

## Checks before each commit

The hook in `.githooks/pre-commit` runs Pint, PHPStan, the TypeScript check and Pest inside the `app` container. If any of them fails, Git rejects the commit. The containers must be running when you commit.

## Project structure

| Path | Contents |
| :--- | :--- |
| `app/Actions/` | Business logic, one class per action |
| `app/Http/Controllers/` | Thin controllers |
| `resources/js/` | React pages and components |
| `tests/` | Feature and architecture tests |
| `docs/` | Requirements, plans and architecture decisions (in Russian) |
| `.claude/` | Configuration of the AI-assisted development workflow |

## Troubleshooting

### Cannot connect to the Docker daemon

Docker is not running. Start Docker Desktop, wait until it is ready, and repeat the command.

### Port is already in use

Add the ports you want to `.env`, then run `docker compose up -d` again:

```dotenv
APP_PORT=8080
VITE_PORT=5174
FORWARD_DB_PORT=5433
```

Open the page on the new `APP_PORT`. `FORWARD_DB_PORT` only changes the port on your machine; keep `DB_PORT` as it is.

To run a second copy of the project on the same machine, also give it its own name, so that it gets separate containers and data:

```dotenv
COMPOSE_PROJECT_NAME=dev-roadmap-hub-copy
```

### Vite manifest not found

The frontend is not built. Run `docker compose exec -T app npm run build`.

### The page is blank after the dev server was stopped

The page still looks for the dev server. Delete the `public/hot` file and build the frontend with `docker compose exec -T app npm run build`.

### Page does not open right after the first start

The server waits until the PHP packages are installed. Run step 4 and check `docker compose logs app`.

### Database "dev_roadmap_test" does not exist

The test database is created only together with a new data volume. If your volume is older, create the database once:

```sh
docker compose exec -T pgsql createdb -U postgres dev_roadmap_test
```

### Service "app" is not running during a commit

The hook needs the containers. Run `docker compose up -d` and commit again.
