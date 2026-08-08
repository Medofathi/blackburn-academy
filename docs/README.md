# Blackburn Business Academy Documentation

This PHP/MySQL academy project includes four Building Better Businesses courses, twenty-four content lessons, four final quizzes, forty assessment questions, synchronized progress, instructor reporting, grades, verifiable printable certificates, and persistent interactive lesson activities with written responses and checkboxes.

## Start here

| Document | Purpose |
|---|---|
| [LMS Deployment Guide](LMS_DEPLOYMENT_GUIDE.md) | Existing-site upgrades, fresh installation, environment configuration, verification, operation, and rollback |
| [LMS Test Report](LMS_TEST_REPORT.md) | Syntax, migration, seed, service, security, role-flow, activity, and release verification |
| [LMS Implementation Design](LMS_IMPLEMENTATION_DESIGN.md) | Data model, completion rules, routes, services, and role integration |
| [Activity Table Design](ACTIVITY_TABLE_DESIGN.md) | Visual builder contract, response schema, validation, persistence, and completion behavior |
| [LMS Audit](LMS_AUDIT.md) | Original architecture, existing capabilities, compatibility constraints, and identified gaps |
| [LMS Release Notes](LMS_RELEASE_NOTES.md) | User-visible changes and release assets |

## Existing live database

Back up the website and database, deploy the upgraded project files, and run:

```bash
php run-lms-upgrade.php
php seed-building-better-business.php --dry-run
php seed-building-better-business.php --instructor=USER_ID
```

The migration runner and course seeder are rerunnable. The migration adds missing LMS and activity structures; the seeder updates stable course and activity identifiers instead of creating duplicates.

## Fresh installation

Create an empty database and import only the public schema and non-personal reference data:

```bash
mysql -u YOUR_USER -p YOUR_DATABASE < database/schema.sql
mysql -u YOUR_USER -p YOUR_DATABASE < database/seed.sql
```

Register the first account at `/register`, promote that trusted account to role `1` in the database, then create or promote an instructor with role `2`. Run the course seeder with the instructor’s numeric ID. The public repository deliberately contains no production users, passwords, enrollments, learner responses, attempts, certificates, or API credentials.

## Key release files

| Path | Purpose |
|---|---|
| `database/schema.sql` | Schema-only fresh-install bootstrap |
| `database/seed.sql` | Public-safe roles and categories |
| `run-lms-upgrade.php` | Rerunnable live-database LMS and activity upgrade |
| `seed-building-better-business.php` | Idempotent four-course and seeded-activity importer |
| `database/seeds/building_better_business_courses.json` | Compiled course, quiz, and activity data |
| `resources/course-content/building-better-business/` | Editable source course documents |
| `tests/` | Progress, quiz, certificate, activity, sanitizer, and optional HTTP role-flow tests |

For environment variables, role workflows, database safeguards, and post-deployment checks, read the [LMS Deployment Guide](LMS_DEPLOYMENT_GUIDE.md).
