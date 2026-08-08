# LMS Implementation Design

## Objective

Extend the existing Blackburn Business Academy PHP/MySQL application without replacing its MVC structure or current curriculum builder. The implementation will make the existing LMS primitives production-ready and load the four handbook-based courses into the same catalogue and dashboards.

## Architectural principles

The application will continue using `courses`, `course_sections`, and `course_lessons` as the curriculum source of truth. Quiz lessons will remain `course_lessons` rows with `lesson_type='quiz'` and question JSON in `content`, so current instructor imports and existing courses remain compatible. New settings and result details will be additive. Course completion and certificate eligibility will be evaluated by one service rather than duplicated across controllers.

## Additive database migration

### Enrollment lifecycle

The migration will extend `enrollments` with the following columns:

| Column | Type | Purpose |
|---|---|---|
| `status` | enum `active`, `completed` | Explicit enrollment state |
| `started_at` | datetime nullable | First lesson activity |
| `completed_at` | datetime nullable | First time all completion rules are met |
| `last_activity_at` | datetime nullable | Latest lesson or quiz activity |
| `updated_at` | datetime | Progress update timestamp |

The existing unique key on `student_id, course_id` remains the duplicate-enrollment guard.

### Quiz settings on lesson rows

The migration will extend `course_lessons` with:

| Column | Type | Default | Purpose |
|---|---|---:|---|
| `quiz_pass_mark` | tinyint unsigned | 80 | Per-quiz pass percentage |
| `quiz_max_attempts` | smallint unsigned | 0 | Zero means unlimited attempts |
| `quiz_show_feedback` | tinyint | 1 | Whether answer-level feedback is shown after submission |
| `quiz_randomize` | tinyint | 0 | Reserved option for question-order randomization |
| `is_required` | tinyint | 1 | Whether the lesson contributes to completion |

Older quiz lessons receive defaults and remain valid.

### Quiz-attempt details

The migration will extend `lesson_quiz_attempts` with:

| Column | Type | Purpose |
|---|---|---|
| `correct_answers` | smallint unsigned | Correct-answer count |
| `total_questions` | smallint unsigned | Question count at submission time |
| `pass_mark` | tinyint unsigned | Rule used for the attempt |
| `results` | longtext JSON | Per-question submitted answer, expected answer, correctness, and explanation |
| `started_at` | datetime nullable | Reserved for timed quizzes |
| `completed_at` | datetime | Submission timestamp |

An index on `student_id, lesson_id, created_at` supports attempt history and best-score queries.

### Certificate records

The existing `certificates` table will be extended with:

| Column | Type | Purpose |
|---|---|---|
| `verification_code` | varchar(64) | Public random verification identifier |
| `student_name` | varchar(255) | Snapshot displayed on the certificate |
| `course_title` | varchar(255) | Snapshot displayed on the certificate |
| `final_score` | decimal(5,2) nullable | Average best quiz score at issue time |
| `file_path` | varchar(500) nullable | Optional future stored PDF path |
| `metadata` | longtext JSON nullable | Completion and template snapshot |
| `revoked_at` | datetime nullable | Revocation state |
| `revoked_by` | int nullable | Administrator who revoked the certificate |
| `updated_at` | datetime | Record update timestamp |

Unique keys on `enrollment_id` and `verification_code` ensure one certificate per completion and prevent code collisions. The existing `certificate_no` remains the human-readable identifier.

## Service layer

### `ProgressService`

This service will calculate and synchronize progress from published required lessons. Its main operations will be:

| Method | Responsibility |
|---|---|
| `getCourseProgress(studentId, courseId)` | Return lesson totals, completed totals, percentage, next lesson, quiz state, and completion eligibility. |
| `syncEnrollment(studentId, courseId)` | Update enrollment percentage, status, lifecycle timestamps, and last activity. |
| `markLesson(studentId, lessonId, status, watchPercent)` | Verify enrollment, upsert lesson progress, then synchronize the enrollment. |
| `studentDashboard(studentId)` | Return real stats, active courses, recent activity, and next actions. |
| `instructorCourseProgress(instructorId, courseId)` | Return authorized student progress and assessment summaries. |

The percentage will be `completed required published lessons ÷ total required published lessons × 100`. A required quiz counts as completed only after a passing attempt. A course is complete only when the percentage reaches 100 and all required quizzes are passed.

### `QuizService`

The service will normalize current and new JSON formats, validate quiz structure, enforce attempt limits, score answers server-side, create result details, save attempts, mark a passed quiz complete, and resynchronize course progress.

Each question may contain:

```json
{
  "question": "Question text",
  "options": {"a": "Option A", "b": "Option B", "c": "Option C", "d": "Option D"},
  "correct": "b",
  "explanation": "Why B is correct."
}
```

The service will accept legacy option arrays or associative option keys. It will reject empty questions, fewer than two options, or a correct key that is not present in the option set.

### `CertificateService`

The service will recalculate completion eligibility before issuance. If the course has `certificate_enabled=1`, the service will create the certificate once, generate a cryptographically random verification code and a readable number, store snapshot metadata, and return the existing certificate on subsequent requests.

The service will provide student lists, public verification lookup, printable certificate data, and administrator revocation. Printable HTML avoids introducing an external dependency and can be saved as PDF through the browser.

## Model additions and extensions

| Model | Change |
|---|---|
| `Enrollment` | Add detailed student course query, enrollment lookup, lifecycle update, counts, and instructor progress queries. |
| `LessonProgress` | Add completed counts and recent activity helpers. |
| `LessonQuizAttempt` | Add attempt count, best/latest attempt, history, result storage, and passed-any logic. |
| `Certificate` | Replace placeholder with persistence, student list, lookup by enrollment/code, and revocation methods. |
| `CourseLesson` | Add required/published lesson counts and quiz-setting updates. |

## Controller and route changes

### Student and public course actions

| Route | Controller action | Behavior |
|---|---|---|
| `POST /course/enroll` | `CourseController::enroll` | Require student/login, verify CSRF, create or retain enrollment. |
| `POST /lesson/progress` | `CourseController::markProgress` | Require enrollment and CSRF, update progress through `ProgressService`. |
| `POST /lesson/quiz/submit` | `CourseController::submitQuiz` | Verify CSRF, enrollment, access sequence, attempts, and score through `QuizService`. |
| `GET /student/quizzes` | `StudentController::quizzes` | Show all enrolled-course quizzes, attempts, best scores, and status. |
| `GET /student/grades` | `StudentController::grades` | Show course-level progress and quiz-grade summaries. |
| `GET /student/certificates` | `StudentController::certificates` | Show issued certificates and eligible completions. |
| `POST /student/certificates/issue` | `StudentController::issueCertificate` | Revalidate completion and issue once. |
| `GET /certificate` | `CertificateController::show` | Printable authorized certificate view. |
| `GET /certificate/verify` | `CertificateController::verify` | Public verification by code. |

### Instructor and administrator workflows

| Route | Behavior |
|---|---|
| `GET /instructor/curriculum/quiz/edit` | Friendly quiz editor for a quiz lesson owned by the instructor or accessible to an administrator. |
| `POST /instructor/curriculum/quiz/update` | Validate and save questions, pass mark, attempts, feedback, and required state. |
| `GET /instructor/course-progress` | Student completion and quiz summary for an owned course. |
| `GET /admin/certificates` | Certificate list and verification status. |
| `POST /admin/certificates/revoke` | Administrator-only revocation with CSRF. |

## User-interface changes

### Course player

The player will display real course progress, completed/current/locked lesson states, a clear quiz card, attempt availability, best and latest scores, per-question feedback where enabled, and a completion panel with certificate action. The mark-complete control will be hidden for quiz lessons because quizzes complete only by passing.

Lesson content will be rendered using a small allowlisted rich-text helper for headings, paragraphs, lists, tables, and emphasis. User-provided titles and metadata remain escaped. Seeded course activities will use semantic HTML in lesson content and will not execute scripts.

### Student dashboard

Demo data will be replaced with database-backed values: enrolled courses, completed courses, certificates, average progress, active course cards, next lessons, recent lesson completions, recent quiz results, and recent certificates.

### Student course and assessment pages

`My Courses` will show percentage, completed/total lessons, last activity, next lesson, completion status, and certificate status. `My Quizzes` will show attempt count, best score, pass mark, availability, and a take/review action. `Grades` will summarize quiz performance by course. `Certificates` will list issued records and eligible completions with issue or print actions.

### Instructor curriculum and reporting

Quiz lesson rows will expose an `Edit Quiz` action. The quiz editor will allow instructors to add, remove, and reorder questions; edit four answer choices; choose the correct answer; add explanations; and configure the pass mark, maximum attempts, feedback, and required state. The course-progress page will expose learner progress without allowing instructors to alter learner scores.

## Four-course content structure

Each handbook-based course will contain one ordered section with six instructional lessons and one final quiz lesson. Every instructional lesson will be required and manually completable. Every final quiz will contain ten questions, require 80%, allow unlimited attempts, and show explanations after submission. Certificates will be enabled for all four courses.

| Course | Stable slug | Lessons | Quiz |
|---|---|---:|---:|
| Know Your Business and Set Its Direction | `know-your-business-set-direction` | 6 | 10 questions |
| Build Systems That Get Results | `build-systems-that-get-results` | 6 | 10 questions |
| Create Value, Market It, and Grow Sales | `create-value-market-grow-sales` | 6 | 10 questions |
| Lead People, Shape Culture, and Execute the Plan | `lead-people-culture-execute-plan` | 6 | 10 questions |

The content SQL will resolve the Business Management category and an active instructor dynamically. It will use stable slugs and `INSERT ... ON DUPLICATE KEY UPDATE` patterns so re-running the loader updates the course rather than creating duplicates.

## Backward compatibility

Existing courses, lessons, enrollments, and quiz JSON remain readable. Existing quizzes without explicit settings receive defaults. Existing enrollment rows are synchronized the first time progress is requested. Existing certificates receive verification codes through the migration. Public catalogue, instructor ownership, and current route names remain intact.

## Test strategy

The implementation will be checked at four levels: PHP syntax for every modified file; migration execution and data constraints in MariaDB; service-level tests for progress, scoring, attempt limits, completion, and certificate issuance; and browser-level role flows for administrator, instructor, student, and public verification. State-changing endpoints will also be checked for CSRF rejection and unauthorized access.
