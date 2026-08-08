# Blackburn Business Academy LMS Integration Audit

## Verified platform architecture

The uploaded application is a custom PHP 8.2-style MVC project backed by MariaDB/MySQL. Requests enter through `public/index.php`, routes are registered from role-specific route files, controllers inherit from the project base controller, models use PDO prepared statements through `App\Core\Model`, and role access is enforced through the existing `Auth` and middleware classes.

| Area | Existing implementation | Integration consequence |
|---|---|---|
| Roles | Administrator, instructor, and student roles already exist. | New actions must reuse the role helpers and preserve instructor ownership checks. |
| Courses | `courses` table, public catalogue, instructor CRUD, admin CRUD. | The four new courses can use the existing course catalogue and ownership model. |
| Curriculum | Ordered `course_sections` and `course_lessons`. | Each new course will be loaded as six instructional lessons plus a final quiz lesson. |
| Lesson delivery | Enrolment-protected course player with sections, resources, notes, blocks, and navigation. | The player can be upgraded rather than replaced. |
| Progress | `lesson_progress` records started/completed status. | Aggregate enrollment progress and completion must be calculated and synchronized. |
| Quizzes | Quiz lessons store question JSON in `course_lessons.content`; attempts store score/pass/answers. | Preserve this content contract while adding settings, feedback, result details, and reporting. |
| Certificates | Basic table exists; model, service, student page, issuance, file, and verification are placeholders. | Certificate workflow must be implemented end to end. |
| Dashboards | Instructor course data is partly real; student course/progress/certificate data is demo or empty. | Student dashboard, course list, quizzes, grades, and certificates must be connected to database queries. |

## Existing LMS strengths to preserve

The application already provides instructor ownership checks, curriculum ordering, module and lesson CRUD, CSV/JSON quiz import, enrollment checks before lesson access, section gating, module-quiz gating, lesson notes and resources, and a visually coherent role-based interface. The implementation will extend these conventions instead of introducing an unrelated framework or duplicate course system.

## Confirmed functional gaps

| Gap | Current state | Required change |
|---|---|---|
| Enrollment progress | `enrollments.progress` remains at zero and is not synchronized from completed lessons. | Add a progress service that recalculates counts, percentage, completion state, and last activity. |
| Enrollment lifecycle | No started/completed timestamps or explicit completion status. | Extend enrollments with status and lifecycle timestamps. |
| Quiz rules | Pass mark is hard-coded at 70%; no attempt limit or per-quiz settings. | Add pass mark, maximum attempts, feedback behavior, and time metadata to quiz lessons. |
| Quiz feedback | Attempts keep submitted answers but not a durable result breakdown. | Store correct/incorrect results and explanations for review. |
| Attempt history | Only the latest attempt is exposed. | Add best score, attempt count, history, and student/instructor reporting. |
| Course completion | No central rule evaluates required lessons and required quizzes. | Add a single completion evaluator used by progress, dashboards, and certificates. |
| Certificates | Placeholder model/service and static empty page. | Add issuance, unique verification code, HTML/print certificate, revocation, verification page, and student listing. |
| Student dashboard | Demo statistics, courses, activity, and upcoming data. | Replace demo data with progress-aware LMS queries. |
| Student quiz page | Static page shell. | List available quizzes, status, best score, attempts, and continue/review links. |
| Instructor analytics | Instructor student list lacks detailed progress and quiz/certificate state. | Add progress summaries and per-course reports. |
| CSRF coverage | Curriculum actions use CSRF, but public enrollment, progress, personal notes, and quiz submission do not consistently verify it. | Add CSRF validation to all state-changing LMS requests and include tokens in forms/AJAX. |
| Lesson content | Main lesson text is escaped and displayed as plain text; content blocks are truncated. | Add safe rich-content rendering for structured seeded lessons while preserving output escaping for user-controlled fields. |

## Compatibility decisions

The implementation will retain `course_lessons` as the canonical content table and continue representing a quiz as a lesson with `lesson_type='quiz'`. Quiz questions will remain compatible with the existing JSON shape: `question`, `options`, and `correct`. Optional `explanation` values will be added without breaking older quiz JSON. New quiz settings will be stored as columns on the quiz lesson row, avoiding a disruptive migration to a second quiz hierarchy.

Course completion will require all published non-preview lessons to be completed and every required quiz lesson to be passed. A course may enable or disable automatic certification using the existing `courses.certificate_enabled` field. Certificate generation will use printable HTML with a unique public verification code so deployment does not depend on an external PDF library.

## Security and data-integrity requirements

All new SQL will use prepared statements. Every state-changing endpoint will verify the session CSRF token. Student actions will verify enrollment and student identity; instructor actions will verify ownership or administrator access. Quiz scoring will use server-side question data only. Certificate eligibility will always be recalculated server-side before issuance. Unique database keys will prevent duplicate enrollments, duplicate lesson progress, and duplicate active certificates for the same enrollment.

## Course-content loading strategy

A versioned SQL content pack will create or update the four handbook-aligned courses under the existing instructor account, using stable slugs rather than fixed course IDs. Each course will contain one section, six instructional lessons, and one final quiz lesson with ten questions. The content loader will use idempotent lookups so it can be run safely on the supplied database without duplicating the courses.
