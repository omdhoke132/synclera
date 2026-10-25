# Features and routes

The application routes are declared in `routes/web.php`. Routes use Laravel authentication and the `EnsureUserHasRole` middleware to limit access by role. The table below summarizes the main URL groups; controller code and route declarations remain the source of truth.

## Authentication and dashboards

| URL / method | Purpose | Main handler |
|---|---|---|
| `GET /` | Redirect to the dashboard or login page | Closure in `routes/web.php` |
| `GET /login` | Show the sign-in page | `AuthController@create` |
| `POST /login` | Validate credentials and sign in | `AuthController@store` |
| `POST /logout` | Sign out and invalidate the session | `AuthController@destroy` |
| `GET /dashboard` | Redirect to the dashboard for the signed-in role | Closure in `routes/web.php` |
| `GET /admin/dashboard` | Administrator overview | `DashboardController@index` |
| `GET /faculty/dashboard` | Faculty overview | `FacultyDashboardController@index` |
| `GET /student/dashboard` | Student overview | `StudentDashboardController@index` |

Login is throttled to help limit repeated attempts. The authentication controller only accepts active accounts.

## Administration

| URL group | Purpose | Main handler |
|---|---|---|
| `/admin/administrators` | List, create, edit, update and deactivate administrator accounts | `AdminAccountManagementController` |
| `/admin/faculty` | Manage faculty accounts | `FacultyManagementController` |
| `/admin/students` | Manage student profiles and accounts | `StudentManagementController` |

Account-management routes are restricted by the administrator role.

## Subjects, sessions and attendance

| URL group | Purpose | Main handler |
|---|---|---|
| `/subjects` | Browse and manage subjects; create/edit and toggle active state where permitted | `SubjectManagementController` |
| `/sessions` | Browse class sessions and open attendance registers | `SessionsController` |
| `/sessions/create` | Create a class session | `SessionsController@create` |
| `/sessions/{classSession}/attendance` | View the register for a session | `SessionsController@attendance` |
| `PUT /sessions/{classSession}/attendance` | Save attendance updates for a session | `SessionsController@updateAttendance` |
| `/students` | Browse student attendance information | `StudentsController` |
| `/reports` | View attendance reports and filters | `ReportsController@index` |
| `GET /reports/export` | Export report data | `ReportsController@export` |

These workflow routes are available to administrators and faculty according to the route and controller access checks. Some management actions are limited to administrators.

## Attendance corrections

| URL / method | Purpose | Main handler |
|---|---|---|
| `GET /student/corrections` | View a student's own correction requests | `AttendanceCorrectionController@index` |
| `GET /student/corrections/{attendanceRecord}/create` | Open a correction form for an attendance record | `AttendanceCorrectionController@create` |
| `POST /student/corrections/{attendanceRecord}` | Submit a correction request | `AttendanceCorrectionController@store` |
| `GET /correction-requests` | Review requests as an administrator or permitted faculty member | `CorrectionReviewController@index` |
| `PATCH /correction-requests/{correctionRequest}` | Approve or reject a pending request | `CorrectionReviewController@update` |

Students may request a correction only for their own attendance record. Faculty review is scoped to sessions assigned to them. An approved request updates the attendance record; a rejected request leaves the original status unchanged.

## How to trace a feature

1. Find the URL and HTTP method in `routes/web.php`.
2. Check the route middleware for authentication and role restrictions.
3. Open the controller method and follow its validation and model queries.
4. Check the relevant model and migration for stored fields and relationships.
5. Open the Blade template under `resources/views/` to understand the displayed form or page.
