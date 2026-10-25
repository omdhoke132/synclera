# Synclera project overview

## Purpose

Synclera brings routine attendance activities into one web application. Administrators maintain academic accounts and records, faculty manage sessions and attendance, and students view their attendance and request corrections when a saved mark needs review.

## User roles

### Administrator

- Manage administrator accounts.
- Manage faculty and student records.
- Create and maintain subjects and class sessions.
- Review attendance-correction requests.
- View attendance dashboards and reports.

### Faculty

- Work with class sessions and attendance within the access rules enforced by the application.
- View student and attendance information.
- Review correction requests for sessions assigned to them.
- Access reports and subject workflows where permitted.

### Student

- View a student-specific dashboard and attendance records.
- View upcoming class sessions where available.
- Submit a correction request for one of their own attendance records.
- Track the status of submitted requests.

Access is enforced through authentication and the `EnsureUserHasRole` middleware, with additional ownership checks in relevant controllers.

## Main request flow

1. A visitor opens the login page and submits credentials.
2. `AuthController` authenticates active accounts and redirects them to the appropriate dashboard.
3. Route middleware checks that the signed-in user has a permitted role.
4. A controller validates the request and reads or updates Eloquent models.
5. Laravel persists data through the configured database connection.
6. A Blade view renders the page or Laravel redirects with a status or validation message.

## Attendance-correction workflow

1. A student chooses one of their attendance records and submits a requested status with a reason.
2. The request is stored separately from the attendance record with a pending status; the original mark remains unchanged.
3. An administrator or the responsible faculty member reviews the request.
4. Approval updates the attendance record and records the review; rejection leaves the original mark unchanged.

## Technology and runtime

- PHP 8.3+ and Laravel 13
- Laravel routing, middleware, validation, sessions and authentication
- Eloquent ORM and database migrations
- Blade templates with CSS and JavaScript
- Vite, Tailwind CSS 4 and Laravel's Vite integration for frontend build tooling
- PHPUnit via `php artisan test`

## Data environment

`CampusPulseSeeder` provides fictional demonstration accounts and records for local development. Treat seeded data as demo data only. Production setup uses `ProductionAdminSeeder` and deployment environment variables to initialize an administrator account.

## Further reading

- [Folder and code guide](FOLDER_GUIDE.md)
- [Database design](DATABASE_DESIGN.md)
- [Features and routes](FEATURES_AND_ROUTES.md)
