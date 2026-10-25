# Synclera — Academic Attendance Management

Synclera is a Laravel web application for managing academic attendance and related classroom workflows. It provides separate workspaces for administrators, faculty members and students.

## Main features

- Role-based sign-in for administrators, faculty and students.
- Management of administrator, faculty and student accounts.
- Subject and class-session management.
- Attendance registers with present, late and absent statuses.
- Student requests to correct an attendance mark, with administrator or faculty review.
- Role-specific dashboards, attendance reports and report export.
- Seeded demonstration records for development and evaluation.

## Technology

- **Backend:** PHP 8.3+, Laravel 13
- **Database:** Laravel migrations and Eloquent ORM; the connection is configured in `.env`
- **Frontend:** Laravel Blade templates, CSS and JavaScript
- **Frontend tooling:** Vite, Tailwind CSS 4 and the Laravel Vite plugin
- **Tests:** PHPUnit through Laravel's test runner

## Run locally

Prerequisites: PHP 8.3 or later, Composer, Node.js and npm, and a database supported by the configured Laravel connection.

1. Install PHP dependencies and create the local environment file:

   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

2. The sample environment uses SQLite. If you keep that setting, create the database file if it does not exist:

   ```sh
   touch database/database.sqlite
   ```

   If you use another database, update the relevant `DB_*` values in `.env` and make sure the database exists.

3. Run the migrations and load the development demonstration data:

   ```sh
   php artisan migrate --seed
   ```

4. Install and build the frontend dependencies:

   ```sh
   npm install
   npm run build
   ```

5. Start the local Laravel server:

   ```sh
   php artisan serve
   ```

   Open the local URL printed by Artisan. Keep `.env` and real credentials out of version control.

## Run tests

```sh
php artisan test
```

Review the test output before treating a release as verified. The repository includes Laravel example tests, so a passing baseline does not replace feature-specific tests.

## Where to find things

| Area | Location |
|---|---|
| HTTP routes | `routes/web.php` |
| Request handling and application logic | `app/Http/Controllers/` |
| Role access middleware | `app/Http/Middleware/EnsureUserHasRole.php` |
| Eloquent models | `app/Models/` |
| Database structure | `database/migrations/` |
| Development demo data | `database/seeders/CampusPulseSeeder.php` |
| Page templates | `resources/views/` |
| Main browser assets | `public/synclera.css`, `public/synclera.js` |
| Automated tests | `tests/` |

## Project guides

- [Project overview](docs/PROJECT_OVERVIEW.md)
- [Folder and code guide](docs/FOLDER_GUIDE.md)
- [Database design](docs/DATABASE_DESIGN.md)
- [Features and routes](docs/FEATURES_AND_ROUTES.md)

## Deployment note

The Docker image is configured for production deployment and runs migrations plus `ProductionAdminSeeder` at startup. Configure `ADMIN_EMAIL` and a strong `ADMIN_PASSWORD` in the deployment environment. Do not use the demo seeder or its sample accounts as production credentials.

## Important configuration

- `.env.example` is a template; create a private `.env` for local settings.
- `composer.json` and `composer.lock` describe PHP dependencies.
- `package.json` and the Vite configuration describe frontend build tooling.
- Keep credentials and environment-specific values out of commits.
