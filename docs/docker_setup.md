# Docker Development Setup

## Overview

The local environment uses Docker Compose with the following services.

| Service | Purpose |
| --- | --- |
| `app` | PHP 8.4, Composer, and the Laravel development server |
| `db` | MySQL 8.4 with a persistent named volume |
| `frontend` | Node.js 22 service for Vite and Tailwind CSS asset builds or hot reload |

The Laravel application lives in `src/`. Docker provides PHP, Composer, and Node.js, so they do not need to be installed on the host. The frontend uses Blade and Tailwind CSS, with Vite handling asset builds and development hot reload. See the [design system](design_system.md) for the Sea palette.

## Prerequisites

- Docker Engine or Docker Desktop running with Linux containers
- Docker Compose v2 or later
- Internet access to download images and dependencies

## First-time setup

Run the following commands from the repository root. The commands work in PowerShell and common Unix shells unless noted.

1. Copy the Compose settings if `.env` does not exist. On PowerShell use `Copy-Item .env.example .env`. On macOS or Linux use `cp .env.example .env`. Change the local passwords in `.env` if needed before starting MySQL.

2. Build the PHP image.

   ```sh
   docker compose build app
   ```

3. Install PHP dependencies.

   ```sh
   docker compose run --rm --no-deps app composer --working-dir=src install
   ```

4. If `src/.env` does not exist, copy `src/.env.example` to `src/.env` and generate the application key once. On PowerShell use `Copy-Item src/.env.example src/.env`. On macOS or Linux use `cp src/.env.example src/.env`.

   ```sh
   docker compose run --rm --no-deps app sh -c "cd src && php artisan key:generate"
   ```

5. Install frontend dependencies and build assets.

   ```sh
   docker compose run --rm frontend npm ci
   docker compose run --rm frontend npm run build
   ```

6. Start the application and database with Vite hot reload.

   ```sh
   docker compose --profile frontend up -d
   ```

Open [http://localhost:8000](http://localhost:8000), or the port configured in `APP_PORT`.

Run the reviewed migrations and create the initial Admin on a fresh database.

```sh
docker compose exec app sh -c "cd src && php artisan migrate --no-interaction"
docker compose exec app sh -c "cd src && php artisan beachcms:admin admin@example.com --name=Admin"
```

The Admin command prompts for a password of at least 12 characters without displaying it. It only creates the first Admin. Use CMS user management for additional accounts.

For the current local development database, initial credentials were generated in `src/storage/app/private/initial-admin-credentials.txt`. This file is ignored by Git. Sign in at [http://localhost:8000/cms/login](http://localhost:8000/cms/login), change the password in Users, and delete the local credentials file after changing it. Do not commit or share the file.

## Daily development

Start the application, database, and Vite with `docker compose --profile frontend up -d`. To use built assets without Vite, run `docker compose up -d` after stopping the frontend service. Stop all services with `docker compose down`. The database volume remains in place.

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

Vite advertises `localhost` to the browser and uses file polling in Docker to support bind-mounted files on Windows. Tests use SQLite in memory through the PHPUnit configuration, independently of the Compose MySQL database.

MySQL initialization variables apply when the data volume is first created. Changing passwords in `.env` later does not change existing MySQL accounts. Update the accounts in MySQL or back up and intentionally recreate the local database.

## Troubleshooting

- If Docker cannot connect to the daemon, start Docker Desktop and confirm Linux containers are running.
- If a host port is in use, change `APP_PORT` or `VITE_PORT` in the root `.env` and recreate the affected services.
- If the app reports missing `artisan` or `vendor/autoload.php`, check the checkout and install Composer dependencies.
- If Docker database variables change, recreate the app container. The development server uses `--no-reload` to preserve the container environment, so restart the app after changing `src/.env`.
- If MySQL is still starting, inspect `docker compose logs db` and wait for the health check.
- If Vite reports a missing manifest, run the frontend install and build steps or start the Vite profile.

## Data safety

`docker compose down` preserves the named database volume. **`docker compose down -v` deletes the local database volume and its data.** Back up data before removing volumes.

This configuration is for local development. Production deployment requires a separate configuration, secure secrets, TLS, and a production web server.
