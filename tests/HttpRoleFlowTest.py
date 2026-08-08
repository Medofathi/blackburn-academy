#!/usr/bin/env python3

from __future__ import annotations

import json
import os
import re
import sys
from pathlib import Path
from urllib.parse import urljoin, urlparse, parse_qs

import requests
from bs4 import BeautifulSoup

BASE = os.environ.get("BBA_E2E_BASE_URL", "http://127.0.0.1:8099").rstrip("/")
PASSWORD = os.environ.get("BBA_TEST_PASSWORD", "")
ALLOW_MUTATION = os.environ.get("BBA_E2E_ALLOW_MUTATION") == "1"
REPORT_PATH = Path(os.environ.get("BBA_E2E_REPORT", str(Path(__file__).resolve().parent / "http_role_flow_report.json")))
COURSE_SLUG = "building-better-business-strategy-direction"
COURSE_TITLE = "Know Your Business and Set Its Direction"
CORRECT_ANSWERS = ["b", "c", "d", "c", "b", "d", "a", "c", "b", "a"]

if not PASSWORD:
    raise SystemExit("BBA_TEST_PASSWORD is required.")
if not ALLOW_MUTATION:
    raise SystemExit("Set BBA_E2E_ALLOW_MUTATION=1 to confirm this test may enroll a test student and create progress records.")

checks: list[dict] = []
context: dict = {}


def record(name: str, passed: bool, detail: str = "") -> None:
    checks.append({"name": name, "passed": bool(passed), "detail": detail})
    if not passed:
        raise AssertionError(f"{name}: {detail}")


def soup(response: requests.Response) -> BeautifulSoup:
    return BeautifulSoup(response.text, "html.parser")


def csrf_from(response: requests.Response) -> str:
    node = soup(response).find("input", attrs={"name": "_csrf"})
    if node and node.get("value"):
        return str(node["value"])
    match = re.search(r"_csrf:\s*['\"]([^'\"]+)['\"]", response.text)
    if match:
        return match.group(1)
    raise AssertionError(f"CSRF token not found at {response.url}")


def login(email: str, expected_path: str) -> requests.Session:
    session = requests.Session()
    response = session.post(
        BASE + "/login",
        data={"email": email, "password": PASSWORD},
        allow_redirects=True,
        timeout=20,
    )
    record(
        f"Login redirects {email} to the correct dashboard",
        response.status_code == 200 and urlparse(response.url).path == expected_path,
        f"status={response.status_code}, url={response.url}",
    )
    return session


try:
    anonymous = requests.Session()
    response = anonymous.get(BASE + "/student/dashboard", allow_redirects=False, timeout=20)
    record("Anonymous student dashboard guard", response.status_code in (301, 302, 303), f"status={response.status_code}")
    record("Anonymous guard redirects to login", "/login" in response.headers.get("Location", ""), response.headers.get("Location", ""))

    public_course = anonymous.get(BASE + f"/course?slug={COURSE_SLUG}", timeout=20)
    record("Seeded course detail is public", public_course.status_code == 200 and COURSE_TITLE in public_course.text)
    record("Course detail exposes four-course metadata", "What You Will Learn" in public_course.text and "90–120 minutes" in public_course.text)

    student = login("student@blackburnacademy.com", "/student/dashboard")
    response = student.get(BASE + f"/course?slug={COURSE_SLUG}", timeout=20)
    course_form = soup(response).find("form", action=re.compile(r"/course/enroll$"))
    record("Enrollment form is available", course_form is not None)
    course_id = int(course_form.find("input", attrs={"name": "course_id"})["value"])
    token = course_form.find("input", attrs={"name": "_csrf"})["value"]
    context["course_id"] = course_id

    invalid = student.post(
        BASE + "/course/enroll",
        data={"course_id": course_id, "_csrf": "invalid"},
        allow_redirects=True,
        timeout=20,
    )
    record("Enrollment rejects invalid CSRF", "Invalid CSRF token" in invalid.text)

    enrolled = student.post(
        BASE + "/course/enroll",
        data={"course_id": course_id, "_csrf": token},
        allow_redirects=True,
        timeout=20,
    )
    record("Student can enroll in the free course", enrolled.status_code == 200 and "/lesson" in enrolled.url, enrolled.url)

    lesson_links: list[tuple[int, str, str]] = []
    for anchor in soup(enrolled).select(".lesson-item a[href*='lesson_id=']"):
        href = urljoin(BASE, anchor.get("href", ""))
        lesson_id = int(parse_qs(urlparse(href).query)["lesson_id"][0])
        lesson_links.append((lesson_id, anchor.get_text(" ", strip=True), href))
    unique_links = []
    seen_ids = set()
    for item in lesson_links:
        if item[0] not in seen_ids:
            unique_links.append(item)
            seen_ids.add(item[0])
    lesson_links = unique_links
    record("Learner sidebar contains six lessons and one quiz", len(lesson_links) == 7, str(lesson_links))

    quiz_item = next(item for item in lesson_links if "Final Quiz" in item[1])
    content_items = [item for item in lesson_links if item[0] != quiz_item[0]]
    context["quiz_lesson_id"] = quiz_item[0]

    for index, (lesson_id, title, href) in enumerate(content_items):
        page = student.get(href, timeout=20)
        record(f"Lesson {index + 1} is accessible in sequence", page.status_code == 200 and title in page.text, page.url)
        token = csrf_from(page)
        if index == 0:
            bad_progress = student.post(
                BASE + "/lesson/progress",
                data={"lesson_id": lesson_id, "status": "completed", "watch_percent": 100, "_csrf": "invalid"},
                timeout=20,
            )
            record("Progress endpoint rejects invalid CSRF", bad_progress.status_code == 419 and not bad_progress.json().get("success"), bad_progress.text)
        progress = student.post(
            BASE + "/lesson/progress",
            data={"lesson_id": lesson_id, "status": "completed", "watch_percent": 100, "_csrf": token},
            timeout=20,
        )
        payload = progress.json()
        record(f"Lesson {index + 1} completion is persisted", progress.status_code == 200 and payload.get("success") is True, progress.text)

    quiz_page = student.get(quiz_item[2] + "&quiz=1", timeout=20)
    record("Final quiz unlocks after six required lessons", quiz_page.status_code == 200 and "Submit Quiz" in quiz_page.text)
    token = csrf_from(quiz_page)

    wrong_data = {"lesson_id": quiz_item[0], "_csrf": token}
    wrong_data.update({f"answers[{index}]": "a" for index in range(10)})
    wrong_attempt = student.post(BASE + "/lesson/quiz/submit", data=wrong_data, allow_redirects=True, timeout=20)
    record("Failed quiz attempt is scored and feedback is shown", "did not reach the pass mark" in wrong_attempt.text and "Answer Feedback" in wrong_attempt.text)

    token = csrf_from(wrong_attempt)
    correct_data = {"lesson_id": quiz_item[0], "_csrf": token}
    correct_data.update({f"answers[{index}]": answer for index, answer in enumerate(CORRECT_ANSWERS)})
    passed_attempt = student.post(BASE + "/lesson/quiz/submit", data=correct_data, allow_redirects=True, timeout=20)
    record("Correct quiz attempt passes at 100 percent", "You have passed this quiz" in passed_attempt.text and "Score: 100%" in passed_attempt.text)
    record("Course completion exposes certificate prompt", "certificate is ready" in passed_attempt.text.lower())

    grades = student.get(BASE + "/student/grades", timeout=20)
    record("Student grades page shows the completed assessment", grades.status_code == 200 and COURSE_TITLE in grades.text and "100%" in grades.text)

    certificates = student.get(BASE + "/student/certificates", timeout=20)
    issue_forms = soup(certificates).find_all("form", action=re.compile(r"/student/certificates/issue$"))
    issue_form = next(
        (
            form for form in issue_forms
            if int(form.find("input", attrs={"name": "course_id"})["value"]) == course_id
        ),
        None,
    )
    record("Completed course is certificate eligible", issue_form is not None)
    issue_token = issue_form.find("input", attrs={"name": "_csrf"})["value"]
    issue_course_id = int(issue_form.find("input", attrs={"name": "course_id"})["value"])
    issued = student.post(
        BASE + "/student/certificates/issue",
        data={"course_id": issue_course_id, "_csrf": issue_token},
        allow_redirects=True,
        timeout=20,
    )
    record("Eligible student can generate a printable certificate", issued.status_code == 200 and "Certificate of Completion" in issued.text, issued.url)
    certificate_id = int(parse_qs(urlparse(issued.url).query)["id"][0])
    code_match = re.search(r"Verification Code</strong>\s*([a-f0-9]{32})", issued.text, re.IGNORECASE)
    record("Certificate contains a 32-character verification code", code_match is not None)
    verification_code = code_match.group(1).lower()
    context.update({"certificate_id": certificate_id, "verification_code": verification_code})

    verified = anonymous.get(BASE + "/certificate/verify", params={"code": verification_code}, timeout=20)
    record("Public verification confirms the certificate", verified.status_code == 200 and "Certificate Valid" in verified.text and COURSE_TITLE in verified.text)
    invalid_verify = anonymous.get(BASE + "/certificate/verify", params={"code": "0" * 32}, timeout=20)
    record("Public verification rejects an unknown code", "Certificate Not Found" in invalid_verify.text)

    my_courses = student.get(BASE + "/student/my-courses", timeout=20)
    record("Student course page shows completed status", COURSE_TITLE in my_courses.text and "Completed" in my_courses.text and "100%" in my_courses.text)

    blocked_admin = student.get(BASE + "/admin/certificates", allow_redirects=False, timeout=20)
    record("Student cannot access administrator certificates", blocked_admin.status_code == 403, f"status={blocked_admin.status_code}")

    instructor = login("teacher@blackburnacademy.com", "/instructor/dashboard")
    instructor_courses = instructor.get(BASE + "/instructor/courses", timeout=20)
    record("Instructor course list includes seeded course", instructor_courses.status_code == 200 and COURSE_TITLE in instructor_courses.text)
    curriculum = instructor.get(BASE + "/instructor/curriculum", params={"course": course_id}, timeout=20)
    record("Instructor curriculum shows all lessons and assessment", "Final Assessment" in curriculum.text and "Understand Your Business Today" in curriculum.text)
    quiz_editor = instructor.get(BASE + "/instructor/curriculum/quiz/edit", params={"lesson": quiz_item[0]}, timeout=20)
    quiz_editor_text = soup(quiz_editor).get_text(" ", strip=True)
    record(
        "Instructor structured quiz editor loads assessment content correctly",
        quiz_editor.status_code == 200 and "Which purpose statement" in quiz_editor.text and "Pass mark %" in quiz_editor_text and "Add Question" in quiz_editor_text,
        f"status={quiz_editor.status_code}, question={'Which purpose statement' in quiz_editor.text}, settings={'Pass mark %' in quiz_editor_text}, controls={'Add Question' in quiz_editor_text}",
    )
    progress_report = instructor.get(BASE + "/instructor/course-progress", params={"course": course_id}, timeout=20)
    record("Instructor progress report shows learner completion", progress_report.status_code == 200 and "100%" in progress_report.text and "student@blackburnacademy.com" in progress_report.text)
    instructor_admin = instructor.get(BASE + "/admin/certificates", allow_redirects=False, timeout=20)
    record("Instructor cannot access administrator certificates", instructor_admin.status_code == 403, f"status={instructor_admin.status_code}")

    admin = login("admin@blackburnacademy.test", "/admin/dashboard")
    admin_courses = admin.get(BASE + "/admin/courses", timeout=20)
    record("Administrator course table exposes seeded course management", admin_courses.status_code == 200 and COURSE_TITLE in admin_courses.text and "/instructor/curriculum" in admin_courses.text)
    admin_certificates = admin.get(BASE + "/admin/certificates", timeout=20)
    record("Administrator certificate table shows issued credential", admin_certificates.status_code == 200 and COURSE_TITLE in admin_certificates.text and verification_code in admin_certificates.text)
    admin_quiz = admin.get(BASE + "/instructor/curriculum/quiz/edit", params={"lesson": quiz_item[0]}, timeout=20)
    admin_quiz_text = soup(admin_quiz).get_text(" ", strip=True)
    record("Administrator may use instructor quiz tools", admin_quiz.status_code == 200 and "Which purpose statement" in admin_quiz.text and "Add Question" in admin_quiz_text)
    admin_progress = admin.get(BASE + "/instructor/course-progress", params={"course": course_id}, timeout=20)
    record("Administrator may view course progress reports", admin_progress.status_code == 200 and "100%" in admin_progress.text)

except Exception as exception:
    checks.append({"name": "Unhandled test exception", "passed": False, "detail": f"{type(exception).__name__}: {exception}"})
finally:
    report = {
        "base_url": BASE,
        "passed": all(check["passed"] for check in checks),
        "check_count": len(checks),
        "passed_count": sum(1 for check in checks if check["passed"]),
        "failed_count": sum(1 for check in checks if not check["passed"]),
        "context": context,
        "checks": checks,
    }
    REPORT_PATH.parent.mkdir(parents=True, exist_ok=True)
    REPORT_PATH.write_text(json.dumps(report, indent=2) + "\n", encoding="utf-8")
    print(json.dumps(report, indent=2))

sys.exit(0 if report["passed"] else 1)
