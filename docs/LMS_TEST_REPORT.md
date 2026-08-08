# Blackburn Business Academy Release Test Report

**Project:** Blackburn Business Academy

**Test date:** 7 August 2026

**Result:** Passed

## Verification summary

The application was tested against isolated MariaDB databases derived from the supplied website database and against a separate empty database created only from the public `database/schema.sql` and `database/seed.sql` files. Authenticated browser tests used disposable role accounts and never modified the clean release database.

| Verification area | Result | Evidence |
|---|---:|---|
| PHP syntax | Passed | 293 PHP files checked; 0 parse errors |
| JavaScript syntax | Passed | 7 browser scripts checked; 0 syntax errors |
| LMS and activity migration | Passed | Existing database upgraded successfully |
| Migration idempotency | Passed | Repeated run skipped existing structures |
| Course and activity seeding | Passed | 4 courses, 24 content lessons, 4 quizzes, 40 questions, and 1 interactive activity |
| Seeder idempotency | Passed | Second run updated the same records and created no duplicates |
| Progress service | Passed | Enrollment, required-lesson counting, next lesson, and synchronized completion verified |
| Quiz integration | Passed | Validation, scoring, results, pass rules, attempt limits, and progress synchronization verified |
| Certificate integration | Passed | Eligibility, one-time issuance, verification, revocation, restoration, and snapshots verified |
| Activity service integration | Passed | Schema validation, enrollment enforcement, sanitization, completion, save, restore, and reset verified |
| Activity placement | Passed | Customer-map activity replaced exactly the matching static table and preserved later lesson content |
| Safe lesson HTML | Passed | Scripts, event handlers, unsafe URLs, and disallowed form elements removed |
| Activity HTTP role suite | Passed | 30 of 30 checks passed |
| Full LMS HTTP regression | Passed | 45 of 45 checks passed |
| Public schema import | Passed | 18 tables imported into a new empty database with foreign keys enabled after creation |
| Public reference seed | Passed | 3 roles and 8 categories; 0 users, enrollments, or learner responses |
| Fresh-schema course import | Passed | Four courses seeded twice without duplicate lessons, quizzes, questions, or activities |
| Credential scan | Passed | 0 hard-coded credential findings |
| Sensitive image metadata scan | Passed | 0 GPS, author, copyright, description, or comment findings |
| Release hygiene | Passed | 0 whitespace errors, cache directories, environment files, logs, local databases, or private-key files |

## Activity-specific end-to-end coverage

The activity HTTP suite verified anonymous denial, student login, course enrollment, sequential access, correct placement of the customer-map activity, replacement of the original static table, fourteen written fields, seven evidence checkboxes, asset loading, CSRF rejection, 100% completion calculation, saved response restoration, checkbox restoration, student isolation from instructor APIs, instructor and administrator builder access, server-side schema limits, creation of a new visual activity, learner rendering of a newly published activity, reset behaviour, and the responsive mobile styling contract.

| Role | Verified activity capabilities |
|---|---|
| Visitor | Activity-response endpoint returns an authentication error |
| Student | Enrolled learner can save, restore, and clear only their own text and checkbox responses |
| Instructor | Course owner can open the visual builder, list blocks, validate schemas, and create published activities |
| Administrator | Administrator can access the instructor builder and block-management API |

## Full LMS regression coverage

The original 45-check HTTP suite was rerun after the activity extension. It verified public course pages, login guards, student enrollment, CSRF, lesson sequencing, progress, failed and passed quizzes, answer feedback, grades, course completion, certificate issuance, printable credentials, public verification, instructor curriculum and quiz tools, progress reports, administrator course and certificate management, and role denials.

## Public database invariants

The public schema contains table definitions only. The public seed contains non-personal roles and categories only. A disposable instructor was inserted exclusively into the isolated test database to prove that the course seeder works from a clean public installation.

| Invariant | Verified value |
|---|---:|
| Schema tables | 18 |
| Public roles | 3 |
| Public categories | 8 |
| Public users | 0 |
| Public enrollments | 0 |
| Public activity responses | 0 |
| Seeded courses | 4 |
| Seeded content lessons | 24 |
| Seeded final quizzes | 4 |
| Total seeded lesson records | 28 |
| Seeded quiz questions | 40 |
| Seeded interactive activities | 1 |
| Duplicate course or activity records after second seed | 0 |

## Deployment conclusion

The sanitized PHP/MySQL project, public schema, reference seed, additive migration, idempotent course importer, activity-table extension, tests, and documentation are ready for publication. The repository intentionally excludes production database rows, credentials, runtime state, generated reports, local environments, and private release archives.
