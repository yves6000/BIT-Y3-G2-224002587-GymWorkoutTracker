# Gym Workout Tracker

A PHP and MySQL web application for members to record workouts and exercise details, review training history and progress, and manage account settings. Administrators oversee exercise catalog content and member accounts.

## Features

### Members

- Register with a username, email, and password; registration assigns the `member` role.
- Sign in with email or username and view a dashboard with workout summaries and weekly/monthly goals.
- Create, view, edit, search/filter, and delete personal workouts. A workout contains a date, duration, optional notes, and one or more exercise entries with sets, reps, and weight.
- Browse and filter the exercise library; open exercise detail dialogs.
- Review workout history, training time, exercise activity, monthly totals, and training volume on the progress page.
- Update username, email, and password; sign out.

### Administrators

- View aggregate dashboard totals and recent activity.
- Add, list, edit, search/filter, and delete exercises. Exercises already referenced by workout entries cannot be deleted (the database foreign key restricts this).
- Search and filter registered accounts, inspect a member's activity, change a user's role, or delete an account. Deleting a user cascades to their workouts and workout entries.
- Create member accounts with an initial password; new accounts are assigned the `member` role.
- Manage their own profile and password; sign out.

## Technologies

- PHP 8.0+ (strict types and PHP 8 string functions are used), with PDO and `pdo_mysql`.
- MySQL 8.0+ or MariaDB 10.4+; InnoDB, `utf8mb4`.
- HTML5, custom CSS3, and vanilla JavaScript.
- Apache rewrite rules via `public/.htaccess` for front-controller URLs.
- Google Fonts (Inter) loaded by the layout from Google Fonts. No Bootstrap or Composer dependencies are present.

## Project structure

```text
database/
  schema.sql                 Creates database and four tables (drops existing tables first)
  seed.sql                   Optional demo data (clears existing rows first)
public/
  index.php                  Application front controller and route registration
  .htaccess                  Rewrites non-file paths to index.php
  api/exercises.php          Authenticated JSON exercise read endpoint
  assets/css/style.css       Application styling and responsive layouts
  assets/js/app.js           Form behavior, exercise filtering/details, confirmations
  assets/images/logo.png     Logo image
src/
  config/config.php          App constants and environment-backed DB/base URL config
  Controllers/               Authentication, member, workout, profile, progress, admin logic
  Core/                      Database connection, router, views, CSRF and shared helpers
  Models/                    User, Exercise, Workout, and WorkoutSet queries
  Views/                     Guest, auth, member, admin, layout and error templates
docs/
  README.md                  Copy of this project guide
  TEST_PLAN.md               Copy of the manual testing plan
```

## Requirements

- Windows, Linux, or macOS with Apache and URL rewriting enabled. XAMPP is the documented local option; an equivalent Apache/PHP/MySQL stack also works.
- PHP 8.0 or newer with PDO and the PDO MySQL driver enabled.
- MySQL 8.0+ or MariaDB 10.4+.
- Current desktop browser with JavaScript and cookies enabled (Chrome, Firefox, Edge, or Safari recommended).
- A modest local development machine (at least 2 GB RAM and 1 GB free disk space for the stack and project is sufficient); no special hardware is required.

## Installation and setup

1. Download or clone this project.
2. Place it in the server's document tree, for example `C:\xampp\htdocs\gym_workout_tracker`.
3. Start Apache and MySQL from XAMPP (or start the equivalent services).
4. Create/import the database by running `database/schema.sql` in phpMyAdmin or the MySQL client. **This script drops and recreates the four application tables. Back up any data first.**
5. Optionally run `database/seed.sql` to populate demo records and sample workouts. **The seed script deletes all current rows before inserting its records.**
6. Configure the database using the `GYM_DB_HOST`, `GYM_DB_PORT`, `GYM_DB_NAME`, `GYM_DB_USER`, and `GYM_DB_PASS` environment variables, or edit the defaults in `src/config/config.php`. Defaults are `127.0.0.1:3306`, database `gym_workout_tracker`, user `root`, and an empty password, as commonly configured by local XAMPP. Use a restricted account and private secret settings outside local development.
7. Usually `BASE_URL` is detected automatically. If links are incorrect, set `GYM_BASE_URL` to the URL path that serves `public`, such as `/gym_workout_tracker/public` (no trailing slash). Apache must allow the included `.htaccess` rewrite rules. The project is intended to be reached through its `public/` directory.
8. Open `http://localhost/gym_workout_tracker/public/` in a browser.
9. Select registration and create a member account. New registrations are always assigned the `member` role.
10. For administrator access, use a trusted existing admin account or create/promote an account by controlled database administration (set `users.role` to `admin`). There is no public admin registration or in-app admin creation route. If importing the optional seed, demo credentials are documented in the next section; change/remove demo accounts before any shared deployment.

### Optional seeded accounts

`database/seed.sql` contains demo credentials in its comments: admin `admin@gmail.com` / `Admin123!`; members `yves@gmail.com`, `didier@gmail.com`, and other listed accounts use `Member123!`. These are demonstration credentials only. Seed import also inserts exercise and workout history and resets tables; it is not appropriate for a database containing data to keep.

## Database

The SQL creates database `gym_workout_tracker` using `utf8mb4`. Runtime connection defaults are in `src/config/config.php`; environment variables override them. Keep production credentials private and replace the local XAMPP root/empty-password default with a least-privilege database user.

| Table | Columns and keys | Relationships |
|---|---|---|
| `users` | `user_id` unsigned integer PK; `username` (unique); `email` (unique); `password_hash`; `role` (`member`/`admin`, default member); `created_at` | One user has many workouts. Deleting a user cascades to workouts. |
| `exercises` | `exercise_id` unsigned integer PK; `name` (unique); `muscle_group`; `description` | One exercise may be referenced by many workout sets. Delete is restricted while referenced. |
| `workouts` | `workout_id` unsigned integer PK; `user_id` FK; `workout_date`; nullable `notes`; `duration_minutes` | Many workouts belong to one user; user FK cascades on delete/update. One workout has many workout sets; deleting a workout cascades to sets. |
| `workout_sets` | `set_id` unsigned integer PK; `workout_id` FK; `exercise_id` FK; `reps`; `weight_kg`; `sets` | Each row references one workout and one exercise. Workout FK cascades; exercise FK restricts deletion. |

The schema defines checks for duration >= 1, reps >= 1, sets >= 1, and weight >= 0. The app also validates workout input ranges. There are no additional goals or profile tables: dashboard goals are stored in the PHP session, not in MySQL.

## Routes and access

All routes below are registered in `public/index.php` and served through the front controller. GET routes display/read data; POST routes process changes. The separate JSON endpoint is `GET /api/exercises.php` with optional `id`, `q`, and `muscle_group` parameters; it requires a signed-in user and returns JSON. Unsupported methods return 405.

| Method | Path | Purpose / access |
|---|---|---|
| GET | `/` | Landing page for guests; signed-in users are redirected to their dashboard. |
| GET, POST | `/login` | Show/process login; guests only. |
| GET, POST | `/register` | Show/process member registration; guests only. |
| GET, POST | `/logout` | Sign out; authenticated. POST form includes CSRF token; GET is also registered. |
| GET | `/dashboard` | Member dashboard; member only. |
| POST | `/goals` | Update weekly/monthly session goals; member only. |
| GET | `/workouts` | List/filter own workouts; member only. |
| GET | `/workouts/create` | New workout form; member only. |
| POST | `/workouts/store` | Create workout and exercise entries; member only. |
| GET | `/workouts/view?id={id}` | View own workout; member only. |
| GET | `/workouts/edit?id={id}` | Edit form for own workout; member only. |
| POST | `/workouts/update` | Update own workout; member only. |
| POST | `/workouts/delete` | Delete own workout; member only. |
| GET | `/exercises` | Browse/search/filter exercise library; member only. |
| GET | `/progress` | View own progress/history; member only. |
| GET | `/profile` | View own profile; signed-in member or admin. |
| POST | `/profile/update` | Update own username/email; signed-in member or admin. |
| POST | `/profile/password` | Change own password; signed-in member or admin. |
| GET | `/admin` | Administrator dashboard; admin only. |
| GET | `/admin/exercises` | List/filter exercises; admin only. |
| GET | `/admin/exercises/create` | Exercise creation form; admin only. |
| POST | `/admin/exercises/store` | Add exercise; admin only. |
| GET | `/admin/exercises/edit?id={id}` | Exercise edit form; admin only. |
| POST | `/admin/exercises/update` | Update exercise; admin only. |
| POST | `/admin/exercises/delete` | Delete exercise if it is not referenced; admin only. |
| GET | `/admin/members` | Search/filter accounts; admin only. |
| GET | `/admin/members/create` | Show member creation form; admin only. |
| POST | `/admin/members/store` | Create a member account; admin only. |
| GET | `/admin/members/view?id={id}` | Inspect member account/activity; admin only. |
| POST | `/admin/members/role` | Change a user's role; admin only. |
| POST | `/admin/members/delete` | Delete a user; admin only. |
| GET | `/admin/profile` | Alias to shared profile controller; signed-in user, renders profile based on own role. |

## Roles and permissions

- **Guest:** can view the landing page, register, and sign in. Protected pages redirect to login.
- **Member:** can access member dashboard, own workout CRUD/history, exercise browsing, progress, goals, profile/password operations, and logout. Workout queries scope records to the signed-in user; another member's workout is not exposed.
- **Administrator:** can access admin dashboard, exercise CRUD, member search/details, role changes, member deletion, own profile/password, and logout. Member-only pages return access denied to admins; admin-only routes return access denied to members.

## Screenshots and test evidence

Screenshots for the main application pages have been captured and are included in [`docs/screenshots/`](docs/screenshots/). The filenames are:

| Screen | Screenshot |
|---|---|
| Landing page | [`Landing.png`](docs/screenshots/Landing.png) |
| Login page | [`Login .png`](docs/screenshots/Login%20.png) |
| Registration page | [`Registration .png`](docs/screenshots/Registration%20.png) |
| Member dashboard | [`Member dashboard.png`](docs/screenshots/Member%20dashboard.png) |
| Workout management | [`Workouts.png`](docs/screenshots/Workouts.png) |
| Exercise library | [`Exercises .png`](docs/screenshots/Exercises%20.png) |
| Progress page | [`Progress.png`](docs/screenshots/Progress.png) |
| Admin dashboard | [`Admin dashboard.png`](docs/screenshots/Admin%20dashboard.png) |
| Exercise management | [`Admin-exercises.png`](docs/screenshots/Admin-exercises.png) |
| Member management | [`Admin-members.png`](docs/screenshots/Admin-members.png) |

These images document the displayed pages. Test case outcomes still need to be recorded separately in `TEST_PLAN.md`; a screenshot alone does not mark a case as passed.

## Troubleshooting

- **Database connection failure:** confirm MySQL is running, `pdo_mysql` is enabled, the schema exists, and `GYM_DB_*` settings match the server. The front controller displays a 503 response when connection setup fails.
- **Apache port conflict:** check which service is using port 80/443 and adjust Apache's configured port or stop the conflicting local service.
- **MySQL port conflict:** check port 3306 and align the MySQL server and `GYM_DB_PORT` setting.
- **Incorrect credentials:** review environment values or `src/config/config.php`; do not expose production secrets in source control.
- **Page not found:** access through `public/`, enable `mod_rewrite`, and allow `.htaccess` overrides. The direct exercise API is under `/api/exercises.php`.
- **Login failure:** use the registered email/username and correct password. If using the optional seed, ensure it completed and use only the demo credentials listed above.
- **Session problems:** enable browser cookies, keep the same host/scheme, and ensure PHP's session directory is writable. Clear old site cookies if a stale session persists.

## Future improvements

Possible next steps include automated unit/integration tests, rate limiting for login, removing state-changing GET logout, persistent goals, configurable account recovery, deployment-specific environment examples, and broader accessibility/compatibility checks. These are suggestions and are not represented as current features.

