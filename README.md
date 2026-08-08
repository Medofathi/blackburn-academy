# Blackburn Business Academy

Blackburn Business Academy is a role-based learning management system built with **PHP and MySQL**. It provides public course discovery, student enrollment and lesson delivery, instructor curriculum management, administrator controls, quizzes and grades, progress tracking, printable verifiable certificates, and persistent interactive lesson worksheets.

This repository contains the complete application source, database schema, public-safe reference seed, four Building Better Businesses courses, automated migration and course-seeding tools, tests, documentation, and the website’s existing design media. It intentionally contains **no production users, passwords, learner responses, enrollments, quiz attempts, certificates, API keys, or database credentials**.

## Capabilities

| Area | Included functionality |
|---|---|
| Public website | Course catalogue, course details, registration, login, and certificate verification |
| Student experience | Enrollment, sequential lessons, completion progress, personal notes, quizzes, grades, saved activities, and certificates |
| Instructor experience | Course creation, curriculum management, lesson editing, structured quiz editor, visual activity-table builder, and learner progress reports |
| Administrator experience | User and course management, instructor-tool access, certificate management, revocation, restoration, and reporting |
| Assessments | Server-side scoring, configurable pass marks, attempt limits, answer feedback, best scores, and course averages |
| Certificates | Eligibility checks, one-time issuance, printable layout, immutable snapshots, revocation, and public verification codes |
| Interactive activities | Visual tables with short text, long text, checkboxes, configurable buttons, partial saving, completion percentage, and per-student persistence |
| Course package | Four courses, twenty-four content lessons, four final quizzes, forty questions, activities, and seeded course metadata |

## Technology

The application uses a custom PHP MVC structure with PDO prepared statements, server-rendered views, Bootstrap-based interfaces, vanilla JavaScript, and a MySQL-compatible database. Normal website operation does not require Node.js, Python, Composer, or a frontend build step. Python is used only when intentionally rebuilding the compiled course seed from its Markdown source.

## Requirements

Use PHP 8 or later with PDO MySQL, cURL, JSON, sessions, and common string extensions enabled. Use a current MySQL or MariaDB installation. Apache rewrite support is recommended for shared-hosting and XAMPP deployments; the PHP development server can be used for local evaluation.

## Quick start

Clone the repository and enter the project directory:

```bash
git clone https://github.com/Medofathi/blackburn-academy.git
cd blackburn-academy
```

Create an empty database, import the schema, and load only the public reference roles and categories:

```bash
mysql -u root -p -e "CREATE DATABASE blackburn_business_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p blackburn_business_academy < database/schema.sql
mysql -u root -p blackburn_business_academy < database/seed.sql
```

Supply configuration through server environment variables. The `.env.example` file is a reference template; the application reads operating-system or web-server environment variables directly.

```bash
export APP_URL=http://127.0.0.1:8000
export APP_ENV=development
export APP_DEBUG=true
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_DATABASE=blackburn_business_academy
export DB_USERNAME=root
read -rsp "Database password: " DB_PASSWORD
export DB_PASSWORD
```

Start the local server:

```bash
php -S 127.0.0.1:8000 -t .
```

Open `http://127.0.0.1:8000/register` and register the first account. Public registration always creates a student. Promote the first trusted account to administrator directly in the database:

```sql
UPDATE users SET role_id = 1 WHERE email = 'owner@example.com';
```

Register or create a second account and assign `role_id = 2` for an instructor. Never expose a public interface that lets unauthenticated users select privileged roles.

## Load the four courses

The course importer requires at least one instructor or administrator account. Preview the import first, then run it with the numeric ID of the intended course owner:

```bash
php run-lms-upgrade.php
php seed-building-better-business.php --dry-run
php seed-building-better-business.php --instructor=YOUR_INSTRUCTOR_ID
```

Both commands are rerunnable. The upgrade command adds only missing LMS structures. The course seeder updates the same course, section, lesson, quiz, question, and seeded activity identifiers rather than duplicating them.

## Environment variables

| Variable | Purpose | Safe development example |
|---|---|---|
| `APP_URL` | Application base URL without a trailing slash | `http://127.0.0.1:8000` |
| `APP_ENV` | Runtime environment | `development` |
| `APP_DEBUG` | Detailed error output | `true` locally; `false` in production |
| `APP_TIMEZONE` | Application timezone | `Africa/Nairobi` |
| `DB_DRIVER` | PDO driver | `mysql` |
| `DB_HOST` | Database host | `127.0.0.1` |
| `DB_PORT` | Database port | `3306` |
| `DB_DATABASE` | Database name | `blackburn_business_academy` |
| `DB_USERNAME` | Database user | A least-privilege application user |
| `DB_PASSWORD` | Database password | A server-side secret |
| `GEMINI_ENABLED` | Enables the optional lesson coach | `false` |
| `GEMINI_API_KEY` | Optional Gemini credential | Leave empty until configured securely |
| `GEMINI_MODEL` | Optional model name | `gemini-2.0-flash` |

The AI lesson coach is disabled automatically when no API key is supplied. Credentials must remain in the deployment environment and must never be committed to this repository.

## Interactive activity tables

Instructors can open a lesson and select **Add Interactive Table**. The visual builder supports configurable questions, response columns, short text, long text, checkboxes, required fields, placeholders, save and reset button labels, button colours, status, and a live preview. Students can save partial responses, return later, view completion percentage, and clear their own answers.

The seeded example appears in **Understand Customers and Demand** as **Activity 2A: Customer and demand map**. It contains current-customer and future-customer response columns plus an evidence checkbox for each question. The interactive component replaces the original empty worksheet table instead of duplicating it.

## Database assets

| Asset | Purpose |
|---|---|
| `database/schema.sql` | Schema-only fresh-install bootstrap with no row data |
| `database/seed.sql` | Public-safe roles and categories only |
| `database/migrations/008_lms_completion_quizzes_certificates.sql` | LMS completion, quiz, and certificate upgrade reference |
| `database/migrations/009_lesson_activity_responses.sql` | Persistent interactive activity responses |
| `run-lms-upgrade.php` | Recommended idempotent CLI upgrade for an existing database |
| `seed-building-better-business.php` | Idempotent four-course and activity importer |
| `database/seeds/building_better_business_courses.json` | Compiled course, lesson, quiz, and activity seed bundle |

For an existing live website, back up the files and database first. Run `php run-lms-upgrade.php`, preview the course import, and then seed the courses. Do not replace a live database with `database/schema.sql`.

## Testing

The repository includes syntax, service, integration, security, and optional authenticated HTTP tests. Database-backed tests should always target a disposable database.

```bash
php tests/SafeHtmlTest.php
DB_DATABASE=your_test_database php tests/LmsServiceSmokeTest.php
DB_DATABASE=your_test_database php tests/QuizServiceIntegrationTest.php
DB_DATABASE=your_test_database php tests/CertificateServiceIntegrationTest.php
DB_DATABASE=your_test_database php tests/ActivityTableServiceIntegrationTest.php
DB_DATABASE=your_test_database php tests/ActivityPlacementTest.php
```

Authenticated HTTP tests intentionally mutate their configured test database and require explicit environment confirmation. Never point them at production.

```bash
read -rsp "Temporary test password: " BBA_TEST_PASSWORD
export BBA_TEST_PASSWORD
BBA_E2E_ALLOW_MUTATION=1 \
BBA_E2E_BASE_URL='http://127.0.0.1:8000' \
python3 tests/ActivityHttpRoleTest.py
```

## Project structure

| Path | Purpose |
|---|---|
| `app/Controllers` | HTTP actions and role-aware workflows |
| `app/Models` | Database access and domain queries |
| `app/Services` | Progress, quiz, certificate, AI, and activity rules |
| `app/Views` | Public, student, instructor, administrator, and certificate interfaces |
| `config` | Environment-backed application configuration |
| `database` | Schema, migrations, safe seed, and compiled course bundle |
| `public/assets` | Styles, scripts, images, and the website’s initial media |
| `resources/course-content` | Editable course and assessment source documents |
| `routes` | Public and role-specific route registration |
| `storage` | Runtime logs, sessions, and cache placeholders |
| `tests` | Service, integration, security, and role-flow tests |
| `docs` | Audit, architecture, deployment, release, and test documentation |

## Security and privacy

Production deployments should use `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, a least-privilege database account, secure session settings, regular backups, and server-managed secrets. The project’s maintenance and migration scripts are CLI-only. Runtime logs, sessions, caches, environment files, local databases, test reports, archives, and future uploads are ignored by Git.

The repository includes the website’s initial design and course media because they are part of the supplied project. Review media and course-content rights before redistributing or reusing them. No software or content license is granted merely by the repository being public unless the repository owner adds an explicit license.

## Documentation

Begin with [`docs/LMS_DEPLOYMENT_GUIDE.md`](docs/LMS_DEPLOYMENT_GUIDE.md). The implementation design, architecture audit, activity-table design, release notes, and test report are also available under [`docs/`](docs/).
