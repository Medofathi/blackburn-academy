# Blackburn Business Academy LMS Upgrade: Deployment Guide

**Prepared by:** Manus AI  
**Release date:** 7 August 2026

## 1. Release contents

This release adds a complete course-delivery and assessment layer to the existing PHP/MySQL academy website. It preserves the project’s current role system and extends the administrator, instructor, and student panels rather than replacing them.

| Included capability | Implementation |
|---|---|
| Four handbook-based courses | Published beginner courses with outcomes, audience, prerequisites, activities, and six content lessons each |
| Progress tracking | Required-lesson completion, synchronized percentages, next-lesson navigation, and completion timestamps |
| Quizzes and scoring | Four final quizzes, forty questions, configurable pass marks, attempt limits, server-side scoring, feedback, and grade summaries |
| Instructor tools | Curriculum access, structured quiz editor, course settings, and learner progress reports |
| Administrator tools | Course controls, instructor-tool access, certificate management, revocation, and restoration |
| Certificates | Eligibility checks, one-time issuance, immutable learner/course snapshots, printable layout, and public verification codes |
| Interactive activities | Visual instructor table builder, student text fields and checkboxes, partial saving, completion state, reset controls, and persistent per-student responses |
| Course content seeding | Idempotent seed bundle and CLI importer for all four courses plus the customer-map activity |
| Database upgrade | Rerunnable LMS and activity schema upgrade plus a schema-only public bootstrap |

## 2. Before deployment

Create a full backup of the current website directory and database before replacing files or applying schema changes. Test the release in a staging copy when possible. The upgrade runner is additive and the course seeder is idempotent, but a database backup remains the correct recovery point for any production change.

The application requires a PHP 8 environment with PDO MySQL support and a compatible MySQL or MariaDB database. The release was verified against a clean database imported from the supplied SQL dump.

## 3. Choose one database deployment path

### Path A: Existing live database

Use this path when the current website already contains live learners, instructors, enrollments, or other activity. Do **not** import the complete upgraded SQL over a live database.

From the project directory, run the schema upgrade first:

```bash
php run-lms-upgrade.php
```

Then preview the four-course import without changing data:

```bash
php seed-building-better-business.php --dry-run
```

Import the courses using the first instructor account found by the script:

```bash
php seed-building-better-business.php
```

To assign all four courses to a specific instructor or administrator, provide that user’s numeric ID:

```bash
php seed-building-better-business.php --instructor=4
```

Both scripts may be rerun. A second migration run skips existing columns and indexes. A second seed run updates the same four course slugs, sections, lessons, quizzes, and questions rather than creating duplicates.

### Path B: Fresh database or staging installation

The public repository contains a **schema-only** bootstrap and a non-personal reference seed. It deliberately contains no production users, passwords, enrollments, responses, attempts, certificates, or API credentials.

Create an empty database and import both public files:

```bash
mysql -u YOUR_USER -p YOUR_DATABASE < database/schema.sql
mysql -u YOUR_USER -p YOUR_DATABASE < database/seed.sql
```

Configure the application, register the first account at `/register`, and promote that trusted account to administrator role `1` directly in the database. Create or promote an instructor with role `2`, then run the course seeder with that instructor’s numeric ID. Public registration always assigns the student role and must not be changed to allow unauthenticated privilege selection.

## 4. Application configuration

The original defaults remain available, but deployment settings can now be supplied through environment variables. This avoids editing source files for each server.

| Variable | Purpose | Example |
|---|---|---|
| `APP_URL` | Public base URL with no trailing slash | `https://academy.example.com` |
| `APP_ENV` | Runtime environment name | `production` |
| `APP_DEBUG` | Detailed error display | `false` |
| `APP_TIMEZONE` | Application timezone | `Africa/Nairobi` |
| `DB_DRIVER` | PDO database driver | `mysql` |
| `DB_HOST` | Database host | `localhost` |
| `DB_PORT` | Database port | `3306` |
| `DB_DATABASE` | Database name | `blackburn_business_academy` |
| `DB_USERNAME` | Database username | `academy_user` |
| `DB_PASSWORD` | Database password | A strong server-side secret |
| `GEMINI_ENABLED` | Enables the optional lesson coach | `false` |
| `GEMINI_API_KEY` | Optional Gemini credential | Store only in the deployment environment |
| `GEMINI_MODEL` | Optional model name | `gemini-2.0-flash` |

For production, set `APP_ENV=production` and `APP_DEBUG=false`. Keep database and AI credentials outside publicly served directories. The lesson coach is disabled automatically when no Gemini key is supplied.

## 5. Web-server setup

The project root contains a forwarding `index.php`; the real front controller is `public/index.php`. Existing XAMPP-style subdirectory installations may continue using the project root and its rewrite file. On a production Apache or Nginx server, pointing the document root to `public/` is preferable when supported by the host.

Ensure that rewrite rules send application routes to the front controller and that the existing upload directories remain writable by the web-server account. Preserve the project’s current uploaded media when replacing files.

## 6. Post-deployment verification

After deployment, complete the checks below with one test account for each role.

| Check | Expected result |
|---|---|
| Public course page | Each new course appears as published and free |
| Student enrollment | A student can enroll and opens Lesson 1 |
| Progress | Completing a lesson updates the percentage and next-lesson state |
| Sequential access | Later lessons remain unavailable until required earlier work is complete |
| Interactive activity | Activity 2A shows text fields and evidence checkboxes; responses save, restore, and reset only for the signed-in enrolled student |
| Visual builder | The instructor can add rows, columns, text fields, checkboxes, and styled Save/Clear buttons without writing HTML |
| Quiz | The final quiz unlocks after six lessons and records score, result, and feedback |
| Grades | The student grade page shows best score and course average |
| Completion | Passing the required quiz changes the enrollment to 100% and completed |
| Certificate | The completed learner can generate one printable certificate |
| Verification | The public verification page confirms the certificate code |
| Instructor report | The course report shows lesson completion, score, activity, and certificate state |
| Administrator panel | Courses expose curriculum and progress controls; certificates are searchable and manageable |

The public verification page is available at:

```text
/certificate/verify
```

Certificates use a print-focused HTML layout. Learners may print directly or choose **Save as PDF** in the browser; no external PDF package is required.

## 7. Managing the new courses

Administrators can open **Courses** and use the curriculum, learner-progress, edit, and preview actions. Administrators may also open **Certificates** to search issued credentials, print them, verify them, revoke them, or restore a revoked credential.

Instructors can open **My Courses**, manage the curriculum, edit final quizzes using the structured question editor, add visual activity tables from the lesson editor, and open the learner-progress report. Each activity table supports configurable rows, response columns, short text, long text, checkboxes, required fields, placeholders, styled Save/Clear buttons, publication status, and live preview. Each quiz supports a pass mark, maximum attempts, answer feedback, randomized order, published status, and required-for-completion setting.

Students use **My Courses** to resume the next lesson, see real progress, and view completion state. **Quizzes** shows attempts, remaining attempts, best score, and pass status. **Grades** summarizes course and quiz performance. **Certificates** lists issued credentials and courses that are complete and ready for certificate generation.

## 8. Course-content maintenance

The editable Markdown sources are stored under:

```text
resources/course-content/building-better-business/
```

The compiled LMS seed bundle is:

```text
database/seeds/building_better_business_courses.json
```

If the Markdown source or assessment pack is intentionally changed, rebuild the JSON bundle in a development environment:

```bash
python3 tools/build_building_better_business_seed.py
```

Review the resulting JSON and rerun the PHP seeder. Python and its Markdown/BeautifulSoup dependencies are required only to rebuild the seed bundle; they are not required for normal website operation or deployment.

## 9. Rollback

If deployment must be reversed, restore the pre-deployment website backup and database backup together. Restoring only one may leave routes and schema out of sync.

For a content-only rollback, archive or delete the four courses through the administrator interface after confirming that no live learner records must be retained. Avoid manually deleting parent course rows when enrollments, attempts, or certificates exist; use a planned database restore or a controlled data-retention procedure instead.

## 10. Package map

| File or directory | Purpose |
|---|---|
| `database/schema.sql` | Schema-only fresh-install bootstrap with no private row data |
| `database/seed.sql` | Public-safe roles and categories |
| `run-lms-upgrade.php` | Recommended rerunnable LMS and activity schema upgrade |
| `database/migrations/008_lms_completion_quizzes_certificates.sql` | Completion, quiz, and certificate migration reference |
| `database/migrations/009_lesson_activity_responses.sql` | Persistent interactive activity response migration |
| `seed-building-better-business.php` | Idempotent four-course and seeded-activity importer |
| `database/seeds/building_better_business_courses.json` | Compiled course, quiz, and activity seed bundle |
| `resources/course-content/building-better-business/` | Editable source course documents and assessment pack |
| `tests/` | Service, integration, sanitizer, and optional HTTP role-flow tests |
| `docs/LMS_AUDIT.md` | Original architecture and gap assessment |
| `docs/LMS_IMPLEMENTATION_DESIGN.md` | Implemented data and application design |
| `docs/ACTIVITY_TABLE_DESIGN.md` | Visual builder, persistence, permissions, and validation contract |
| `docs/LMS_TEST_REPORT.md` | Verification summary and release invariants |
| `docs/LMS_DEPLOYMENT_GUIDE.md` | This deployment and operating guide |
