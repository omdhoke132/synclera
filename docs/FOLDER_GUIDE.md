# Folder and code guide

This guide follows the existing Laravel layout. Application files remain in their established locations so Laravel's routing, autoloading and asset references continue to work.

## Repository map

```text
synclera/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Page actions, validation and workflows
│   │   └── Middleware/       # Role-based access checks
│   ├── Models/               # Eloquent models and relationships
│   └── Providers/             # Application service providers
├── bootstrap/                 # Laravel application bootstrapping
├── config/                    # Framework and service configuration
├── database/
│   ├── factories/             # Model factories for tests and development
│   ├── migrations/            # Versioned database schema changes
│   └── seeders/               # Demonstration and initial account data
├── docs/                      # Project documentation
├── public/
│   ├── synclera.css           # Main browser stylesheet
│   ├── synclera.js            # Main browser interactions
│   └── synclera-mark.svg      # Synclera brand mark
├── resources/
│   ├── css/                   # Vite CSS entrypoint
│   ├── js/                    # Vite JavaScript entrypoint
│   └── views/                 # Blade page templates
├── routes/
│   ├── console.php            # Console command routes
│   └── web.php                # Web URL definitions and middleware groups
├── storage/                   # Runtime files, logs, cache and sessions
├── tests/                     # Automated test files
├── Dockerfile                 # Container build and startup configuration
├── composer.json              # PHP dependencies and Artisan scripts
├── package.json               # Frontend dependencies and scripts
├── phpunit.xml                # PHPUnit configuration
└── vite.config.js              # Vite build configuration
```

## Where to start when reading code

| If you want to understand… | Start here |
|---|---|
| Sign-in and sign-out | `app/Http/Controllers/AuthController.php` |
| Role restrictions | `app/Http/Middleware/EnsureUserHasRole.php` |
| Which URL calls which action | `routes/web.php` |
| Administrator dashboard | `app/Http/Controllers/DashboardController.php` and `resources/views/dashboard.blade.php` |
| Faculty dashboard | `app/Http/Controllers/FacultyDashboardController.php` and `resources/views/faculty/dashboard.blade.php` |
| Student dashboard | `app/Http/Controllers/StudentDashboardController.php` and `resources/views/student/dashboard.blade.php` |
| Class sessions and attendance | `app/Http/Controllers/SessionsController.php` and `resources/views/sessions/` |
| Subject management | `app/Http/Controllers/SubjectManagementController.php` and `resources/views/subjects/` |
| Student records | `app/Http/Controllers/StudentManagementController.php` and `resources/views/admin/students/` |
| Attendance correction requests | `app/Http/Controllers/AttendanceCorrectionController.php`, `CorrectionReviewController.php` and the correction views |
| Reports and exports | `app/Http/Controllers/ReportsController.php` and `resources/views/reports/index.blade.php` |
| Database tables | `database/migrations/` |
| Demo records | `database/seeders/CampusPulseSeeder.php` |
| Initial production administrator | `database/seeders/ProductionAdminSeeder.php` |
| Browser styles and interactions | `public/synclera.css` and `public/synclera.js` |

## What the main file types do

- **Controllers** receive requests, validate input, coordinate models and select views or redirects.
- **Models** describe database-backed records and their relationships.
- **Migrations** define database structure and how it changes over time.
- **Seeders** create known development records or initialize the configured production administrator.
- **Blade views** render HTML and use Laravel route names to link to actions.
- **Routes** connect HTTP methods and URL patterns to controller methods and access middleware.
- **Public assets** are served directly by the web server. Do not move or rename them without updating the references that load them.
