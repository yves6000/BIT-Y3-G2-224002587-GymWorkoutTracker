# Software Testing Plan — Gym Workout Tracker

## A. Introduction

This plan describes manual verification of the Gym Workout Tracker's implemented behavior. Testing checks that core workflows and saved data behave reliably, forms are usable, and role and ownership restrictions protect member and administrator areas. Cases are plans only; no execution results are claimed here.

## B. Testing objectives

- Verify user registration and login, authentication and authorization.
- Verify workout management, exercise management, progress tracking, and database operations.
- Verify server-side and browser form validation, error handling, and administrator permissions.
- Check usability, responsive layout, and supported browser compatibility.
- Check security controls visible in the application, including CSRF protection, session behavior, input handling, and record ownership.

## C. Testing scope

1. **Functional:** guest, member, and admin workflows and route behavior.
2. **Authentication:** registration, login, logout, session persistence, and password change.
3. **Database:** valid inserts/updates/deletes, constraints, foreign-key behavior, and persistence after reload.
4. **Input validation:** required fields, format, duplicates, numeric ranges, and invalid IDs.
5. **Authorization:** guest/member/admin route permissions and per-user workout ownership.
6. **Usability:** navigation, labels, feedback, confirmations, and empty/error states.
7. **Security:** CSRF checks on protected POST operations, role checks, session handling, and safe output rendering.
8. **Compatibility:** test the selected current browsers and viewport sizes listed in the environment record.
9. **Error handling:** missing routes/records and unavailable database response.

The current app implements workout create, read, update, and delete, exercise CRUD, member role changes/deletion, session-based goals, and progress summaries. Goals are session-based rather than persisted in a database table. No automated test suite is present in the repository. This is a manual plan, not an assertion that every security property has been audited.

## D. Testing environment

Fill these values for the actual test run; do not infer them from this template.

| Item | Planned / recorded value |
|---|---|
| Operating system | `[record OS and version]` |
| Browser(s) | `[record browser and version]` |
| Web server | Apache via XAMPP or equivalent; `[record version/configuration]` |
| PHP | PHP 8.0+ with PDO and `pdo_mysql`; `[record exact version]` |
| Database server | MySQL 8.0+ or MariaDB 10.4+; `[record exact version]` |
| Testing database | Dedicated disposable `gym_workout_tracker` test database imported from `database/schema.sql`; optional seed import only when acceptable because it clears rows |
| Member test account | `testmember` / `testmember@example.com` / `TestPass123!` (fictional; create during run) |
| Second member | `testmember2` / `testmember2@example.com` / `TestPass123!` (fictional) |
| Admin test account | `[create/promote a dedicated test account; never use a production account]` |
| Base URL | `[for example, http://localhost/gym_workout_tracker/public/]` |

## E. Screenshots

Screenshots of the main application pages have already been captured and are stored in `docs/screenshots/`. The README contains the page-to-file list and links. Use these as visual reference evidence when they apply to a test case; they do not by themselves confirm that a test passed. Record each case's actual result and status after executing it.

## F. Test cases

Run with a clean or disposable test database where appropriate. Obtain a fresh CSRF token from each form before submitting POST requests. “Actual Result” is intentionally blank and every case starts as **Not Run**. Mark unsupported functionality **N/A**; current code supports all core cases below unless noted.

| Test ID | Module | Test Scenario | Preconditions | Test Steps | Test Data | Expected Result | Actual Result | Status |
|---|---|---|---|---|---|---|---|---|
| TC-01 | Authentication | Successful member registration | Guest; database available; email/username unused | Open `/register`; fill fields; submit | `newmember1`, `newmember1@example.com`, `TestPass123!` twice | Account is created with member role, session begins, and browser redirects to `/dashboard`; user row is stored with password hash |  | Not Run |
| TC-02 | Authentication | Registration with existing email | Existing account for email | Open register; enter a new username and existing email; submit | `newmember2`; existing `newmember1@example.com` | Registration is rejected with duplicate-email feedback; no second account is created |  | Not Run |
| TC-03 | Authentication | Registration with invalid email | Guest | Submit registration with malformed email and otherwise valid fields | `badmail`, `invalid-email`, `TestPass123!` | Registration is rejected with validation feedback; no user row is inserted |  | Not Run |
| TC-04 | Authentication | Login with valid credentials | Existing test member; logged out | Open `/login`; enter email and password; submit | `testmember@example.com`, `TestPass123!` | Session starts and member is redirected to `/dashboard` |  | Not Run |
| TC-05 | Authentication | Login with incorrect password | Existing test member; logged out | Submit valid identifier with incorrect password | `testmember`, `WrongPass123!` | Login is rejected; user remains unauthenticated and receives invalid-credentials feedback |  | Not Run |
| TC-06 | Authentication | Login with empty fields | Guest | Submit login with both fields empty (disable browser validation if needed) | Empty identifier/password | Server rejects request with required-fields feedback; no authenticated session |  | Not Run |
| TC-07 | Authentication | Logout successfully | Signed in as test member | Submit the logout form; revisit `/dashboard` | Active member session | Session/cookie is cleared; user is redirected to login and cannot reopen protected page without signing in |  | Not Run |
| TC-08 | Member | Member accesses dashboard | Signed in as member | Open `/dashboard`; note summary and goals; refresh | `testmember` | Member dashboard renders without 403 and shows member-specific summary/goals |  | Not Run |
| TC-09 | Workout | Member creates a workout | Signed in as member; at least one exercise exists | Open `/workouts/create`; enter date/duration/notes and one exercise row; save | Today; 45 min; `Upper body training`; Bench Press; 3 sets, 10 reps, 20 kg | Redirects to workout detail; workout and set rows persist and belong to current user |  | Not Run |
| TC-10 | Workout | Submit workout with missing required data | Signed in as member | Open create form; leave date or exercise selection missing; submit | Blank date or exercise ID | Validation feedback is shown; invalid workout is not stored |  | Not Run |
| TC-11 | Workout | Edit an existing workout | Signed in as owner; workout exists | Open its edit form; change notes/duration or set values; save; reload detail | Change duration from 45 to 50; notes `Updated session` | Updated values and set details persist; unrelated users' records remain unchanged |  | Not Run |
| TC-12 | Workout | Delete an existing workout | Signed in as owner; disposable workout exists | Submit its delete form and confirm; inspect list/database | Workout created in TC-09 | Workout disappears from list and database; associated sets cascade-delete |  | Not Run |
| TC-13 | Workout | View workout history | Signed in as member; at least one workout exists | Open `/workouts`; inspect rows and use a date/search filter | Existing workout date and note keyword | Matching own workouts appear; clearing filters restores list; other users' workouts are absent |  | Not Run |
| TC-14 | Workout | Record exercise sets | Signed in as member; exercise exists | Create workout with one exercise row; inspect detail page | Bench Press, 3 sets, 10 reps, 20 kg | Detail shows exercise, sets/reps/weight and calculated volume of 600 kg for that entry |  | Not Run |
| TC-15 | Authorization | Member attempts another member's workout | Two members; known workout ID owned by second account | Sign in as first member; request `/workouts/view?id={second_member_workout_id}` and edit URL | Second member's workout ID | Workout details are not disclosed; response renders not-found behavior (404) |  | Not Run |
| TC-16 | Exercise | Member views available exercises | Signed in as member; exercises exist | Open `/exercises`; search a name and filter muscle group | `Bench`; `Chest` | Matching exercise cards appear with name/group/description; filters can be cleared |  | Not Run |
| TC-17 | Exercise Admin | Administrator adds exercise | Signed in as admin | Open admin exercise create form; submit valid unique entry | `Test Bench Press`; `Chest`; `Fictional test description.` | New exercise is saved and appears in admin list and member library |  | Not Run |
| TC-18 | Exercise Admin | Administrator edits exercise | Signed in as admin; disposable exercise exists | Open edit page; change description; save and reload | Change description to `Updated test description.` | Updated exercise fields persist |  | Not Run |
| TC-19 | Exercise Admin | Administrator deletes unused exercise | Signed in as admin; disposable exercise is not referenced | Submit delete form and confirm; reload list | TC-17 exercise with no workout references | Exercise is removed. If referenced, delete is restricted and app reports failure rather than removing it |  | Not Run |
| TC-20 | Authorization | Member opens administrator-only page | Signed in as member | Request `/admin` and `/admin/exercises` directly | Member session | Access is denied (403); no admin data/actions are shown |  | Not Run |
| TC-21 | Progress | Member views progress information | Signed in as member; workouts exist | Open `/progress`; compare totals to test data | TC-09 workout plus any other test workouts | Summary, monthly stats, and history reflect only current member's stored workouts and sets |  | Not Run |
| TC-22 | Profile | Member updates profile | Signed in as member | Open `/profile`; change username/email to unused values; submit; reload | `testmember_updated`, `testmember.updated@example.com` | Profile and session display new values; new login identifier works |  | Not Run |
| TC-23 | Profile | Submit invalid profile information | Signed in as member | Submit malformed email or invalid username | username `x`; email `not-an-email` | Server rejects update with validation feedback; stored profile stays unchanged |  | Not Run |
| TC-24 | System | Application handles database connection failure | Local test configuration; stop DB or use invalid test DB credentials; restore afterward | Request landing or a DB-backed page; observe response; restore DB | Invalid test-only `GYM_DB_*` config | App returns HTTP 503 with service/database connection message; no raw credentials/stack trace displayed |  | Not Run |
| TC-25 | Authentication | Guest attempts protected page | Logged out; fresh browser session | Request `/dashboard`, `/workouts`, `/admin` | No session cookie | Guest is redirected to `/login`; after login, role restrictions still apply |  | Not Run |
| TC-26 | Compatibility / Usability | Navigation and responsive layout | Test environment configured; member/admin accounts available | Visit main pages at desktop and narrow mobile viewport; use nav, forms, tables, dialogs | Viewports: 1366×768 and 390×844; current Chrome/Firefox/Edge as available | No horizontal overflow that prevents use; navigation, controls, tables and dialogs remain usable; no broken assets or console errors |  | Not Run |
| TC-27 | Admin Members | Administrator creates a member account | Signed in as admin; username and email are unused | Open `/admin/members`; select Add Member; enter valid account details; submit; find the account in the member list; sign in with the new credentials in a separate session | `newmember3`, `newmember3@example.com`, `TestPass123!` | Account is created with member role and a password hash; admin remains signed in; new member can sign in and reaches `/dashboard` |  | Not Run |

### Additional recommended checks

- POST a state-changing form without a valid CSRF token; expect the request to be rejected. Repeat for workout, profile, and admin changes.
- Verify admin exercise deletion is rejected for an exercise referenced by a workout set (foreign key `RESTRICT`).
- Change goals, then sign out/sign back in and confirm the app's current session-based behavior: goals may reset because they are not persisted in database tables.
- Test role change and member deletion only with disposable accounts; deleting a member also deletes their workouts and sets.

## G. Test data

Use only fictional test data in a disposable database. Values below follow current form validation; create an administrator separately by controlled database setup or use an isolated seed database.

| Entity | Sample values |
|---|---|
| Member | Username `testmember`; email `testmember@example.com`; password `TestPass123!` |
| Second member | Username `testmember2`; email `testmember2@example.com`; password `TestPass123!` |
| Exercise | Name `Bench Press`; muscle group `Chest`; description `Chest strengthening exercise.` (Ensure name is unused because exercise names are unique.) |
| Workout | Date: current date; notes `Upper body training.`; duration: 45 minutes |
| Workout set | Exercise: Bench Press; reps: 10; weight: 20 kg; sets: 3 |
| Invalid examples | Email `invalid-email`; username `x`; duration `0`; sets/reps `0`; weight `-1` |

## H. Test execution procedure

1. Prepare Apache, PHP 8.0+ with `pdo_mysql`, and MySQL 8.0+/MariaDB 10.4+; record exact versions and browsers above.
2. Create a dedicated disposable testing database. Import `database/schema.sql`; use `database/seed.sql` only when its destructive reset behavior is acceptable. Configure `GYM_DB_*` and `GYM_BASE_URL` for the local environment.
3. Create fictional member accounts through registration. Prepare a dedicated admin through controlled local database setup or a fresh seeded test database. Never use production accounts.
4. Execute cases in ID order where practical. Start each case from its stated preconditions, obtain current CSRF fields, and use disposable records for deletion and failure scenarios.
5. Enter observations in Actual Result, including response message, status code, visible state, and database persistence where relevant. Use the existing screenshots in `docs/screenshots/` as visual evidence where applicable. Capture additional test-specific screenshots only when the existing page images do not show the behavior being recorded.
6. Set status to **Pass** only when observed behavior meets every expected result; otherwise set **Fail** and create a defect. Use **N/A** only when the case is not supported or cannot apply, with a reason recorded.
7. Report defects using the template below and assign severity/priority with the project reviewer.
8. After a fix is supplied, repeat the failed case and run related regression cases; record retest evidence and update defect status.

## I. Defect report template

| Field | Details |
|---|---|
| Defect ID | `[unique identifier]` |
| Defect Title | `[short, specific summary]` |
| Module | `[authentication/workouts/exercises/etc.]` |
| Description | `[what happened and context]` |
| Steps to Reproduce | `[numbered repeatable steps]` |
| Expected Result | `[expected behavior]` |
| Actual Result | `[observed behavior]` |
| Severity | `[Critical / High / Medium / Low]` |
| Priority | `[P1 / P2 / P3 / P4]` |
| Status | `[Open / In Progress / Fixed / Retest / Closed]` |

## J. Test summary

Complete counts after execution. Do not count planned cases as passed.

| Metric | Count |
|---|---:|
| Total Test Cases | 27 |
| Passed |  |
| Failed |  |
| Not Run | 27 |
| Not Applicable |  |

## K. Acceptance criteria

- Core member registration, login, and logout work with valid and invalid input handled clearly.
- Members can perform supported workout operations and only access their own workout records.
- Administrators can manage exercises and member accounts, including creating member accounts, subject to database integrity rules.
- Workout, exercise, and profile data is stored and retrieved correctly; session-only goals are understood as temporary.
- Guest access and role-protected routes enforce the documented permissions.
- No unresolved Critical or High severity defects remain for the agreed project scope; lower-severity defects are reviewed and accepted by the project owner.
- Main pages remain usable in the browsers and viewport sizes selected for the test environment.
- Results and evidence are recorded, and this plan's summary reflects the actual test run.
