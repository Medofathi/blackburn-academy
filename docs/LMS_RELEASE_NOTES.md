# Blackburn Business Academy LMS Release Notes

**Release:** Building Better Businesses LMS and Interactive Activities

**Date:** 7 August 2026

## Overview

This release integrates the four handbook-based courses into the existing PHP/MySQL academy and extends the same administrator, instructor, student, authentication, routing, view, and database conventions with persistent visual lesson activities.

| Area | Delivered change |
|---|---|
| Course program | Four published beginner courses with 24 content lessons and practical activities |
| Assessments | Four final quizzes containing 40 multiple-choice questions, explanations, and remediation guidance |
| Progress | Enrollment lifecycle, required-lesson completion, percentages, next lesson, and completion dates |
| Scoring | Server-side validation, pass marks, attempt limits, best scores, attempt history, and grade summaries |
| Certificates | Eligibility, one credential per enrollment, printable page, verification code, public lookup, revocation, and restoration |
| Interactive activities | Visual table builder, short and long text, checkboxes, styled buttons, live preview, partial saving, reset, and per-student restoration |
| Seeded worksheet | Customer and demand map with 14 written response fields and 7 evidence checkboxes |
| Student panel | Real dashboard data, My Courses, lesson player, activities, Quizzes, Grades, and Certificates |
| Instructor panel | Course metadata, curriculum tools, structured quiz editor, visual activity builder, and learner progress report |
| Administrator panel | Course curriculum/report actions, instructor-tool access, and certificate management |
| Security | Role and ownership checks, CSRF, prepared queries, learner-data isolation, safe lesson HTML, CLI-only maintenance scripts, and environment-managed credentials |
| Public release | Schema-only database bootstrap, non-personal reference seed, `.env.example`, runtime ignore rules, and no production users or learner data |

## Course catalogue

| Course | Lessons | Final quiz | Certificate |
|---|---:|---:|---:|
| Know Your Business and Set Its Direction | 6 | 10 questions | Enabled |
| Build Systems That Get Results | 6 | 10 questions | Enabled |
| Create Value, Market It, and Grow Sales | 6 | 10 questions | Enabled |
| Lead People, Shape Culture, and Execute the Plan | 6 | 10 questions | Enabled |

## Verification

The project passed complete PHP and JavaScript syntax checks, migration and seeder idempotency checks, database-backed progress, quiz, certificate, activity, placement, and sanitizer tests, 30 activity-specific authenticated HTTP checks, and the original 45 authenticated LMS role-flow checks. The public schema and reference seed were imported into an empty database, confirmed to contain no private rows, upgraded, and seeded twice without duplicates. A credential and image-metadata scan reported no remaining findings. See `docs/LMS_TEST_REPORT.md` for the verification summary.

## Deployment choice

For an existing live website, back up the files and database, deploy the project, run `php run-lms-upgrade.php`, preview the course import, and run `php seed-building-better-business.php --instructor=USER_ID`. For a new installation, import `database/schema.sql` and `database/seed.sql`, create the first trusted administrator and instructor, and then run the course seeder. See `docs/LMS_DEPLOYMENT_GUIDE.md` before deployment.
