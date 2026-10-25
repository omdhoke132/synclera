# Database design

The schema is created by the migration files in `database/migrations/`. Use those migrations as the definitive source if this summary and the code ever differ.

## Core tables

| Table | Purpose and key fields |
|---|---|
| `users` | Login accounts: name, email, password, role, active status and timestamps. |
| `students` | Student profile: optional linked user, student code, department, semester, section and profile status. |
| `subjects` | Subject code and name, department, semester, required attendance percentage, active status and optional creator. |
| `subject_enrollments` | Many-to-many link between students and subjects. A student-subject pair is unique. |
| `class_sessions` | A scheduled or completed session for a subject, with date, start/end times, optional topic and assigned faculty account. |
| `attendance_records` | One student's attendance status for a class session, including who marked it and when. A session-student pair is unique. |
| `attendance_correction_requests` | Student request to change an attendance status, including the original status, requested status, reason, review status and reviewer details. |

Laravel also maintains supporting tables for password resets, sessions, cache and queued jobs as defined by the framework migrations.

## Important relationships

- A user may have a linked student profile.
- A student can enroll in many subjects, and a subject can have many students, through `subject_enrollments`.
- A subject can have many class sessions.
- A class session may be assigned to a faculty user.
- A student can have attendance records for many class sessions.
- Each attendance record belongs to one class session and one student.
- A correction request references the attendance record and student it concerns; the reviewer is a user account.

## Common status values

- Attendance: `present`, `late` or `absent`.
- Correction request: `pending`, `approved` or `rejected`.
- Accounts and profiles use active/inactive status fields.
- Class sessions use a status such as `scheduled` or `completed`.

## Integrity and access notes

- Foreign keys connect related records and specify the deletion behavior.
- Unique constraints prevent duplicate student enrollment in a subject and duplicate attendance for the same student-session pair.
- Correction requests are stored independently. Submitting a request does not change the saved attendance mark.
- On approval, the review controller updates the attendance record and the request within a database transaction.
- Controllers check record ownership and role restrictions before permitting student or faculty actions.

## Migrations and seed data

- Run `php artisan migrate` to apply pending migrations.
- Run `php artisan migrate --seed` in a local development database to apply migrations and load the demo seeder.
- `CampusPulseSeeder` contains fictional demonstration data. Do not treat its sample accounts as production credentials.
