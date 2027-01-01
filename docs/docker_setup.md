# Docker Development Setup

## Overview

The local environment uses Docker Compose with the following services.

| Service | Purpose |
| --- | --- |
| `app` | PHP 8.4, Composer, and the Laravel development server |
| `db` | MySQL 8.4 with a persistent named volume |
| `frontend` | Node.js 22 service for Vite and Tailwind CSS asset builds or hot reload |

The Laravel application lives in `src/`. The repository starts without this directory. Docker provides PHP, Composer, and Node.js, so they do not need to be installed on the host. The frontend uses Blade and Tailwind CSS, with Vite handling asset builds and development hot reload. See the [design system](design_system.md) for the Sea palette.

## Prerequisites

- Docker Engine or Docker Desktop running with Linux containers
- Docker Compose v2 or later
- Internet access to download images and dependencies

## First-time setup

Run the following commands from the repository root. The commands work in PowerShell and common Unix shells unless noted.

1. Copy the Compose settings. On PowerShell use `Copy-Item .env.example .env`. On macOS or Linux use `cp .env.example .env`. Change the local passwords in `.env` if needed before starting MySQL.

2. Build the PHP image.

   ```sh
   docker compose build app
   ```

3. When ready to start application development, scaffold Laravel 13 into `src/`. Run this only when `src/` does not already exist. The `--no-scripts` option prevents the initial installer from running migrations before the database is ready.

   ```sh
   docker compose run --rm --no-deps app composer create-project --no-scripts laravel/laravel src "^13.0"
   ```

4. Create Laravel's environment file and run Composer scripts.

   ```sh
   docker compose run --rm --no-deps app cp src/.env.example src/.env
   docker compose run --rm --no-deps app composer --working-dir=src install
   docker compose run --rm --no-deps app sh -c "cd src && php artisan key:generate"
   ```

5. Start MySQL and run migrations.

   ```sh
   docker compose up -d db
   docker compose run --rm app sh -c "cd src && php artisan migrate"
   ```

6. Install frontend dependencies and build assets. When configuring the application, ensure Tailwind CSS is integrated with Vite and the Blade layouts load the compiled assets. The palette is specified in the design system.

   ```sh
   docker compose run --rm frontend npm install
   docker compose run --rm frontend npm run build
   ```

7. Start the application.

   ```sh
   docker compose up -d
   ```

Open [http://localhost:8000](http://localhost:8000), or the port configured in `APP_PORT`.

## Daily development

Start the application and database with `docker compose up -d`. For Vite hot reload, also run `docker compose --profile frontend up -d`. Stop the services with `docker compose down`. The database volume remains in place.

Use these commands as needed.

```sh
docker compose ps
docker compose logs -f app
docker compose logs -f db
docker compose exec app sh -c "cd src && php artisan migrate"
docker compose exec app sh -c "cd src && php artisan test"
docker compose exec app sh
```

After pulling dependency changes, run `docker compose exec app composer --working-dir=src install` and `docker compose run --rm frontend npm ci` when a package lockfile exists. Rebuild assets or restart Vite as appropriate.

## Configuration

The root `.env` controls Compose interpolation. Laravel reads `src/.env` for application settings such as `APP_KEY`. Compose supplies the database connection and `APP_URL` to the app container, overriding matching Laravel values.

| Variable | Default | Purpose |
| --- | --- | --- |
| `APP_PORT` | `8000` | Host HTTP port |
| `VITE_PORT` | `5173` | Vite development port |
| `DB_DATABASE` | `beachcms` | Database name |
| `DB_USERNAME` | `beachcms` | Application database user |
| `DB_PASSWORD` | `beachcms_local` | Application database password |
| `DB_ROOT_PASSWORD` | `root_local_only` | MySQL root password |

The app connects to MySQL at `db:3306` inside the Compose network. MySQL is not exposed to the host. The HTTP and Vite ports bind to the host loopback interface.

MySQL initialization variables apply when the data volume is first created. Changing passwords in `.env` later does not change existing MySQL accounts. Update the accounts in MySQL or back up and intentionally recreate the local database.

## Troubleshooting

- If Docker cannot connect to the daemon, start Docker Desktop and confirm Linux containers are running.
- If a host port is in use, change `APP_PORT` or `VITE_PORT` in the root `.env` and recreate the affected services.
- If the app reports missing `artisan` or `vendor/autoload.php`, complete the scaffolding and Composer steps.
- If MySQL is still starting, inspect `docker compose logs db` and wait for the health check.
- If Vite reports a missing manifest, run the frontend install and build steps or start the Vite profile.

## Data safety

`docker compose down` preserves the named database volume. **`docker compose down -v` deletes the local database volume and its data.** Back up data before removing volumes.

This configuration is for local development. Production deployment requires a separate configuration, secure secrets, TLS, and a production web server.
