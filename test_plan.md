# Gym Workout Tracker — Test Plan

This test plan covers 24 functional, security, API, and responsive UI test cases for the **Gym Workout Tracker** application.

---

## 1. Authentication & Session Management

### TC-01: Member Registration (Valid Input)
- **Precondition**: Not signed in. Database initialized with `schema.sql`.
- **Steps**:
  1. Navigate to `/register`.
  2. Enter a unique username (`test_member`), valid email (`test_member@example.com`), password (`TestPass123!`), and matching confirmation.
  3. Submit the form.
- **Expected Result**: Account is created in `users` with `role = 'member'` and a bcrypt `password_hash`. User is redirected to `/dashboard` with a welcome banner.

### TC-02: Registration Validation (Duplicate Email / Weak Password)
- **Precondition**: `yves@gmail.com` already exists.
- **Steps**:
  1. Navigate to `/register`.
  2. Submit `yves@gmail.com` or a password shorter than 8 characters, or mismatched confirmation.
- **Expected Result**: Registration is rejected; clear error message is shown; no duplicate user row is inserted.

### TC-03: Member Login & Session Regeneration
- **Steps**:
  1. Navigate to `/login`.
  2. Enter `yves@gmail.com` and `Member123!`.
  3. Submit the form.
- **Expected Result**: Password verified via `password_verify()`, session ID regenerated via `session_regenerate_id(true)`, and user redirected to `/dashboard`.

### TC-04: Login Failure with Invalid Credentials
- **Steps**:
  1. Navigate to `/login`.
  2. Enter `yves@gmail.com` and an incorrect password (`WrongPass!`).
- **Expected Result**: Redirected back to `/login` with generic error alert; no session created.

### TC-05: Admin Login & Role-Based Redirect
- **Steps**:
  1. Navigate to `/login`.
  2. Enter `admin@gmail.com` and `Admin123!`.
  3. Submit the form.
- **Expected Result**: Administrator is authenticated and redirected directly to `/admin`.

### TC-06: Secure Logout
- **Steps**:
  1. While signed in as a member or admin, click **Logout** in the top header.
  2. Attempt to visit `/dashboard` or `/admin` immediately afterward.
- **Expected Result**: Session and session cookie are destroyed; user is redirected to `/login`; accessing protected routes redirects back to `/login`.

---

## 2. Navigation & Layout Compliance

### TC-07: Member Horizontal Top Navigation
- **Steps**: Sign in as `yves250` (`member`). Inspect the top header on desktop (`>= 1024px`).
- **Expected Result**: Single sticky white header (~75px high) displaying Gym Tracker logo on left, tabs **Home**, **Workouts**, **Exercises**, **Progress**, **Profile** in center, and avatar + `yves250` + **Logout** on right. Active tab uses green styling.

### TC-08: Administrator Horizontal Top Navigation
- **Steps**: Sign in as `admin` (`admin`). Inspect the top header on desktop (`>= 1024px`).
- **Expected Result**: Single sticky white header displaying Gym Tracker logo + Admin badge on left, tabs **Home**, **Exercises**, **Members**, **Profile** in center, and avatar + `admin` + **Logout** on right.

### TC-09: Sidebar Absence Verification
- **Steps**: Visit all member pages and all admin pages on desktop and mobile viewports.
- **Expected Result**: Zero sidebars or secondary vertical navigation bars exist anywhere in the DOM or layout.

### TC-10: Responsive Mobile Navigation & Zero Horizontal Overflow
- **Steps**: Resize browser to `375px` width (mobile). Click the hamburger menu button.
- **Expected Result**: Desktop center nav collapses cleanly; hamburger toggles mobile drawer showing user badge, all role-appropriate navigation links, and Logout button. `document.documentElement.scrollWidth <= window.innerWidth` (no horizontal overflow).

---

## 3. Member Dashboard, Profile & Goals

### TC-11: Member Dashboard Real Statistics (Seeded User)
- **Steps**: Sign in as `yves@gmail.com` and view `/dashboard`.
- **Expected Result**: Displays `Welcome back, yves250`, exact count of `yves250`'s workouts (`10`), exact sum of training minutes (`565`), total exercise entries (`31`), recent workouts list, progress overview, and `+ Quick Log Workout` button.

### TC-12: New Member Zero-State Dashboard
- **Steps**: Sign in as `jordan@gmail.com` (0 workouts) and view `/dashboard`.
- **Expected Result**: Statistics display `0` workouts, `0` minutes, `0` exercise entries, and helpful empty-state message with a `Log First Workout` CTA button.

### TC-13: Weekly & Monthly Goal Targets
- **Steps**: On `/dashboard` or `/progress`, update Weekly target to `3` and Monthly target to `12`, then submit.
- **Expected Result**: Progress bars recalculate immediately using real database workout counts for the current week and month, and a note clearly states targets are stored in the current session/browser.

### TC-14: Member Profile View & Update
- **Steps**:
  1. Navigate to `/profile`.
  2. Verify username, email, role (`Member`), and account creation date are shown.
  3. Update username or email and submit.
  4. Change password using valid current password and matching 8+ character new password.
- **Expected Result**: Updated username/email immediately reflect in the top header and database; new password works on next login while old password fails.

---

## 4. Workout CRUD & Multi-Exercise Transactions

### TC-15: Create Workout with Multiple Dynamic Exercise Rows
- **Steps**:
  1. Navigate to `/workouts/create`.
  2. Enter date, duration (`55`), and notes (`Upper body strength`).
  3. Select an exercise in row 1, enter sets (`4`), reps (`8`), weight (`75`).
  4. Click **+ Add Exercise Row**, select a second exercise, enter sets (`3`), reps (`12`), weight (`20`), and submit.
- **Expected Result**: One row is created in `workouts` and two rows in `workout_sets` inside a single PDO transaction; user is redirected to `/workouts/view?id=...` showing both exercises and computed total volume.

### TC-16: Dynamic Row Removal Guard
- **Steps**: On `/workouts/create`, add a row, remove the second row, and attempt to remove the last remaining row.
- **Expected Result**: Second row is removed cleanly; the last remaining row's **Remove** button is disabled so at least one exercise row remains.

### TC-17: Edit & Delete Own Workout
- **Steps**:
  1. Open `/workouts`, click **Edit** on a workout, modify duration and exercise sets/reps, and save.
  2. Click **Delete** on the workout and confirm in the confirmation modal.
- **Expected Result**: Edits persist transactionally in `workouts` and `workout_sets`; deletion removes the workout and cascades to `workout_sets`.

### TC-18: Search & Date Filter on Workouts
- **Steps**: On `/workouts`, enter `"Squat"` in search and set `date_from` / `date_to` around November 2026, then submit.
- **Expected Result**: Only `yves250`'s workouts matching `"Squat"` within the date range appear.

---

## 5. Exercises, Progress & JSON API

### TC-19: Exercise Library Search & Muscle-Group Filter
- **Steps**: Navigate to `/exercises`. Type `"Press"` in search and select `"Chest"` in Muscle Group.
- **Expected Result**: Fetch API queries `/api/exercises.php?q=Press&muscle_group=Chest` and updates the grid to matching Chest pressing exercises; clicking **View Details** opens the detail modal populated from `/api/exercises.php?id=...`.

### TC-20: Progress Analytics Real SQL Aggregates
- **Steps**: Navigate to `/progress` as `yves250`.
- **Expected Result**: Displays real total workouts, total minutes, exercise entries, computed weekly frequency, frequently recorded exercises table, monthly statistics table, and full workout history matching database records.

### TC-21: JSON API Endpoint Security & Responses
- **Steps**:
  1. Request `GET /api/exercises.php` while logged out.
  2. Request `GET /api/exercises.php` while logged in.
  3. Request `GET /api/exercises.php?id=99999` while logged in.
- **Expected Result**: Logged-out request returns HTTP `401` JSON; logged-in request returns HTTP `200` JSON with `success: true` and `data` array; nonexistent ID returns HTTP `404` JSON.

---

## 6. Authorization, Ownership & Admin Management

### TC-22: Role Authorization & Workout Ownership Enforcement
- **Steps**:
  1. While signed in as member `yves250`, navigate directly to `/admin`, `/admin/exercises`, and `/admin/members`.
  2. While signed in as `yves250`, visit `/workouts/view?id=11` or `/workouts/edit?id=11` (a workout belonging to `maya250`).
- **Expected Result**: Admin routes return HTTP `403 Access Denied`; another member's workout returns HTTP `404` / access blocked and cannot be viewed, edited, or deleted.

### TC-23: Admin Exercise CRUD & Delete Integrity Check
- **Steps**:
  1. Sign in as `admin`, go to `/admin/exercises`, add a new exercise (`Face Pulls`, `Shoulders`), edit it, and delete it.
  2. Attempt to delete an exercise already logged in `workout_sets` (e.g., `Barbell Bench Press`).
- **Expected Result**: New unused exercise is created, edited, and deleted cleanly. Deleting an exercise referenced by `workout_sets` is safely blocked with a clear explanatory error alert.

### TC-24: Admin Member Inspection & Role Update
- **Steps**:
  1. Go to `/admin/members`, search for `maya`, and open **View Details**.
  2. Verify no `password_hash` is ever displayed in HTML or tables.
  3. Attempt to demote your own logged-in admin account on your own details page.
- **Expected Result**: Member ID, username, email, role, registration date, and workout activity display cleanly; self-demotion is prevented with an error message; updating another user's role updates the database properly.

### TC-25: Admin Member Deletion & Self-Delete Guard
- **Steps**:
  1. Sign in as `admin`, navigate to `/admin/members`, click **Delete** on a member (e.g., `jordan250`), and confirm in the modal.
  2. Verify the member and any associated workouts are removed from the database.
  3. Attempt to POST `/admin/members/delete` targeting your own `user_id`.
- **Expected Result**: Member account is deleted cleanly (cascading to `workouts` and `workout_sets`) with a confirmation flash message; self-deletion is blocked with an error message.
