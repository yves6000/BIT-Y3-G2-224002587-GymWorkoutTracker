# Gym Workout Tracker

A complete, zero-framework PHP, MySQL (PDO), HTML5, CSS3, and Vanilla JavaScript web application for logging gym workouts, exploring exercises, tracking real training progress, and managing members and exercises.

## Key Features

- **Role-Based Interface**: Distinct horizontal top-bar navigation and permissions for **Members** and **Administrators**.
- **Member Portal**:
  - **Home Dashboard**: Real-time summary of total workouts, training minutes, exercise entries, recent sessions, weekly/monthly target progress, and Quick Log Workout button.
  - **Workouts (Full CRUD)**: Create, view, edit, and delete workouts with multiple dynamic exercise rows (sets, reps, weight in kg) saved atomically using PDO database transactions. Search by exercise/notes and filter by date range.
  - **Exercises Library**: Browse exercises with live search and muscle-group filtering powered by the JSON API (`public/api/exercises.php`) and Fetch API.
  - **Progress Analytics**: SQL-aggregated total workouts, minutes, exercise entries, average weekly frequency, top exercises, monthly statistics, and complete workout history.
  - **Profile Management**: Update username, email, and password securely (`password_hash` / `password_verify`).
- **Administrator Portal**:
  - **Home Dashboard**: Platform totals (registered members, exercises, workouts), recent workout activity, and recently joined members.
  - **Exercise Management**: Full CRUD with search, muscle-group filtering, and referential integrity checks before deletion.
  - **Member Management**: Search users, inspect member workout activity (never exposing password hashes), and update user roles safely.
- **Security**: Prepared PDO statements, CSRF tokens on all state-changing forms, `session_regenerate_id(true)` on login/registration/password change, `htmlspecialchars()` output escaping, strict role authorization, and workout ownership verification.

---

## Folder Structure

```text
gym_workout_tracker/
├── database/
│   ├── schema.sql
│   └── seed.sql
├── public/
│   ├── api/
│   │   └── exercises.php
│   ├── assets/
│   │   ├── css/style.css
│   │   ├── js/app.js
│   │   └── images/logo.svg
│   ├── .htaccess
│   └── index.php
├── src/
│   ├── config/config.php
│   ├── Core/
│   ├── Models/
│   ├── Controllers/
│   └── Views/
│       ├── layout/
│       ├── auth/
│       ├── member/
│       ├── admin/
│       └── errors/
|___Demo
|
├── README.md
└── test_plan.md
```

---

## Installation Instructions (XAMPP on Windows)

1. **Copy the project into XAMPP**:
   Place the `gym_workout_tracker` folder inside `C:\xampp\htdocs\` so the path is `C:\xampp\htdocs\gym_workout_tracker`.
2. **Start Apache and MySQL**:
   Open the **XAMPP Control Panel** and click **Start** next to **Apache** and **MySQL**. Ensure `mod_rewrite` is enabled in `C:\xampp\apache\conf\httpd.conf` (enabled by default in XAMPP).
3. **Open phpMyAdmin**:
   Navigate to `http://localhost/phpmyadmin` in your browser.
4. **Import `database/schema.sql`**:
   - Click the **Import** tab in phpMyAdmin.
   - Choose `C:\xampp\htdocs\gym_workout_tracker\database\schema.sql` and click **Go** (or **Import**).
   - This creates the `gym_workout_tracker` database and the four core 3NF tables: `users`, `exercises`, `workouts`, and `workout_sets`.
5. **Import `database/seed.sql`**:
   - Select the `gym_workout_tracker` database (or stay on Import) and import `C:\xampp\htdocs\gym_workout_tracker\database\seed.sql`.
   - This inserts sample users, 16 exercises, and realistic workout history.
6. **Configure MySQL credentials in `src/config/config.php`**:
   Open `src/config/config.php` and verify the database constants match your MySQL setup (XAMPP defaults are `127.0.0.1`, port `3306`, database `gym_workout_tracker`, user `root`, empty password `''`):
   ```php
   define('DB_HOST', '127.0.0.1');
   define('DB_PORT', '3306');
   define('DB_NAME', 'gym_workout_tracker');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
7. **Configure the application base URL**:
   In `src/config/config.php`, `BASE_URL` defaults to `''` (auto-detected from `SCRIPT_NAME`, which works automatically for both `http://localhost/gym_workout_tracker/public` and virtual hosts). To lock it explicitly for XAMPP, set:
   ```php
   define('BASE_URL', '/gym_workout_tracker/public');
   ```
8. **Open the application**:
   Visit `http://localhost/gym_workout_tracker/public/` in your browser.

---

## Seeded Demo Accounts

| Role | Email | Username | Password | Notes |
| --- | --- | --- | --- | --- |
| **Admin** | `admin@gmail.com` | `admin` | `Admin123!` | Full administrator portal |
| **Member** | `yves@gmail.com` | `yves250` | `Member123!` | 10 logged workouts for testing analytics |
| **Member** | `maya@gmail.com` | `maya250` | `Member123!` | 3 logged workouts |
| **Member** | `jordan@gmail.com` | `jordan250` | `Member123!` | 0 workouts (tests zero/empty states) |

---

## Registering an Administrator & Assigning the Admin Role Safely

For security, public self-registration (`/register`) always creates accounts with the `member` role and ignores any submitted role field. To create an administrator safely:

1. **Method A — Promote via an Existing Admin Account (Recommended)**:
   - Register the new user through the standard **Create Account** page (`/register`).
   - Sign in as an existing administrator (e.g. `admin@gmail.com`).
   - Open **Members** in the top navigation, click **View Details** on the new user, select **Administrator** in **Account Role**, and click **Update Role**.
2. **Method B — Promote Directly via SQL / phpMyAdmin (Initial Setup)**:
   - Register the user through `/register` so `password_hash()` generates a valid bcrypt hash.
   - Run the following parameterized/targeted SQL in phpMyAdmin:
     ```sql
     USE gym_workout_tracker;
     UPDATE users SET role = 'admin' WHERE email = 'your-admin@example.com' LIMIT 1;
     ```

---

## Goal-Setting Feature & Core Schema Note

The **Weekly & Monthly Targets** widget on the Member Home and Progress pages compares your chosen targets against **real workout counts** queried from `workouts`. Targets are stored transparently in your active PHP session and browser `localStorage` so the four core tables (`users`, `exercises`, `workouts`, `workout_sets`) remain strictly unchanged."# BIT-Y3-G2-224002587-GymWorkoutTracker" 
"# GymWorkoutTracker" 
