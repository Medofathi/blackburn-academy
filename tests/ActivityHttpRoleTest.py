#!/usr/bin/env python3

from __future__ import annotations

import json
import os
import re
import sys
from pathlib import Path
from urllib.parse import parse_qs, urljoin, urlparse

import requests
from bs4 import BeautifulSoup

BASE = os.environ.get("BBA_E2E_BASE_URL", "http://127.0.0.1:8099").rstrip("/")
PASSWORD = os.environ.get("BBA_TEST_PASSWORD", "")
ALLOW_MUTATION = os.environ.get("BBA_E2E_ALLOW_MUTATION") == "1"
REPORT_PATH = Path(os.environ.get("BBA_E2E_REPORT", str(Path(__file__).resolve().parent / "activity_http_report.json")))
COURSE_SLUG = "building-better-business-strategy-direction"
CUSTOMER_LESSON = "Understand Customers and Demand"
ACTIVITY_TITLE = "Activity 2A: Customer and demand map"

if not PASSWORD:
    raise SystemExit("BBA_TEST_PASSWORD is required.")
if not ALLOW_MUTATION:
    raise SystemExit("Set BBA_E2E_ALLOW_MUTATION=1 to confirm this test may mutate an isolated test database.")

checks: list[dict] = []
context: dict = {}
created_block_id: int | None = None
instructor_session: requests.Session | None = None
instructor_csrf = ""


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


def lesson_links_from(response: requests.Response) -> list[tuple[int, str, str]]:
    links: list[tuple[int, str, str]] = []
    seen: set[int] = set()
    for anchor in soup(response).select(".lesson-item a[href*='lesson_id=']"):
        href = urljoin(BASE, anchor.get("href", ""))
        query = parse_qs(urlparse(href).query)
        lesson_id = int(query["lesson_id"][0])
        if lesson_id not in seen:
            links.append((lesson_id, anchor.get_text(" ", strip=True), href))
            seen.add(lesson_id)
    return links


try:
    anonymous = requests.Session()
    anonymous_save = anonymous.post(
        BASE + "/lesson/activity/save",
        json={"_csrf": "invalid", "block_id": 1, "responses": {}},
        timeout=20,
    )
    record("Anonymous activity save returns JSON 401", anonymous_save.status_code == 401 and not anonymous_save.json().get("success"), anonymous_save.text)

    student = login("student@blackburnacademy.com", "/student/dashboard")
    course_page = student.get(BASE + f"/course?slug={COURSE_SLUG}", timeout=20)
    enrollment_form = soup(course_page).find("form", action=re.compile(r"/course/enroll$"))
    record("Seeded course can be enrolled for the activity test", enrollment_form is not None)
    course_id = int(enrollment_form.find("input", attrs={"name": "course_id"})["value"])
    enrollment_token = str(enrollment_form.find("input", attrs={"name": "_csrf"})["value"])
    context["course_id"] = course_id

    enrolled = student.post(
        BASE + "/course/enroll",
        data={"course_id": course_id, "_csrf": enrollment_token},
        allow_redirects=True,
        timeout=20,
    )
    record("Student enrolls before saving activities", enrolled.status_code == 200 and "/lesson" in enrolled.url, enrolled.url)
    links = lesson_links_from(enrolled)
    first_lesson = links[0]
    customer_lesson = next(item for item in links if CUSTOMER_LESSON in item[1])
    customer_lesson_id = customer_lesson[0]
    context["customer_lesson_id"] = customer_lesson_id

    first_page = student.get(first_lesson[2], timeout=20)
    first_token = csrf_from(first_page)
    first_progress = student.post(
        BASE + "/lesson/progress",
        data={"lesson_id": first_lesson[0], "status": "completed", "watch_percent": 100, "_csrf": first_token},
        timeout=20,
    )
    record("Sequential access prerequisite is completed", first_progress.status_code == 200 and first_progress.json().get("success"), first_progress.text)

    activity_page = student.get(customer_lesson[2], timeout=20)
    activity_soup = soup(activity_page)
    activity_card = activity_soup.select_one("[data-activity-block][data-interactive='1']")
    record("Customer-map activity renders at the intended lesson", activity_page.status_code == 200 and activity_card is not None and ACTIVITY_TITLE in activity_card.get_text(" ", strip=True))
    record("Static customer-map table is replaced rather than duplicated", activity_page.text.count(ACTIVITY_TITLE) == 1, f"count={activity_page.text.count(ACTIVITY_TITLE)}")
    record("Learner activity assets are loaded", "lesson-activities.css" in activity_page.text and "lesson-activities.js" in activity_page.text)

    block_id = int(activity_card["data-activity-block"])
    context["activity_block_id"] = block_id
    textareas = activity_card.select("textarea[data-response-key]")
    checkboxes = activity_card.select("input[type='checkbox'][data-response-key]")
    record("Customer map has fourteen written fields", len(textareas) == 14, f"count={len(textareas)}")
    record("Customer map has seven visual evidence checkboxes", len(checkboxes) == 7, f"count={len(checkboxes)}")
    activity_csrf_node = activity_card.select_one("[data-activity-csrf]")
    activity_csrf = str(activity_csrf_node.get("value", ""))

    invalid_csrf = student.post(
        BASE + "/lesson/activity/save",
        json={"_csrf": "invalid", "block_id": block_id, "responses": {}},
        timeout=20,
    )
    record("Activity save rejects invalid CSRF", invalid_csrf.status_code == 400 and not invalid_csrf.json().get("success"), invalid_csrf.text)

    response_values: dict[str, object] = {}
    for index, field in enumerate(textareas, start=1):
        response_values[str(field["data-response-key"])] = f"E2E customer-map response {index}"
    for field in checkboxes:
        response_values[str(field["data-response-key"])] = True

    saved = student.post(
        BASE + "/lesson/activity/save",
        json={"_csrf": activity_csrf, "block_id": block_id, "responses": response_values},
        timeout=20,
    )
    saved_payload = saved.json()
    record("Enrolled student saves all table and checkbox responses", saved.status_code == 200 and saved_payload.get("success") and saved_payload.get("completion_percent") == 100 and saved_payload.get("is_complete") is True, saved.text)

    restored_page = student.get(customer_lesson[2], timeout=20)
    restored_soup = soup(restored_page)
    restored_card = restored_soup.select_one(f"[data-activity-block='{block_id}']")
    restored_textareas = restored_card.select("textarea[data-response-key]")
    restored_checkboxes = restored_card.select("input[type='checkbox'][data-response-key]")
    record("Written activity responses are restored on return", restored_textareas and restored_textareas[0].get_text() == "E2E customer-map response 1")
    record("Checkbox responses are restored on return", len(restored_checkboxes) == 7 and all(field.has_attr("checked") for field in restored_checkboxes))
    record("Saved activity displays 100 percent completion", "100%" in restored_card.get_text(" ", strip=True))

    student_block_api = student.get(BASE + f"/instructor/lesson/{customer_lesson_id}/blocks", allow_redirects=False, timeout=20)
    record("Student cannot access instructor block management", student_block_api.status_code in (302, 403), f"status={student_block_api.status_code}")

    instructor_session = login("teacher@blackburnacademy.com", "/instructor/dashboard")
    curriculum = instructor_session.get(BASE + "/instructor/curriculum", params={"course": course_id}, timeout=20)
    edit_link = soup(curriculum).find("a", href=re.compile(rf"/instructor/curriculum/lesson/edit.*(?:lesson|id)={customer_lesson_id}(?:&|$)"))
    if edit_link is None:
        edit_page_url = BASE + f"/instructor/curriculum/lesson/edit?lesson={customer_lesson_id}"
    else:
        edit_page_url = urljoin(BASE, str(edit_link.get("href")))
    editor = instructor_session.get(edit_page_url, timeout=20)
    editor_soup = soup(editor)
    record("Instructor lesson editor loads the visual activity builder", editor.status_code == 200 and editor_soup.select_one("#addActivityTableBtn") is not None and editor_soup.select_one("#activityTableDesigner") is not None)
    builder_script = instructor_session.get(BASE + "/public/assets/js/lesson-builder.js", timeout=20)
    record(
        "Instructor builder offers checkbox and written response types",
        editor_soup.select_one("#blockType option[value='activity_table']") is not None
        and builder_script.status_code == 200
        and "Checkbox" in builder_script.text
        and "Long text" in builder_script.text,
    )
    instructor_csrf = csrf_from(editor)

    block_list = instructor_session.get(BASE + f"/instructor/lesson/{customer_lesson_id}/blocks", timeout=20)
    block_payload = block_list.json()
    seeded_block = next((item for item in block_payload.get("blocks", []) if int(item.get("id", 0)) == block_id), None)
    record("Instructor block API returns the seeded visual schema", block_list.status_code == 200 and seeded_block is not None and seeded_block.get("settings", {}).get("seed_key") == "customer-demand-map")

    instructor_save = instructor_session.post(
        BASE + "/lesson/activity/save",
        json={"_csrf": instructor_csrf, "block_id": block_id, "responses": {}},
        timeout=20,
    )
    record("Instructor cannot write a learner activity response", instructor_save.status_code == 403 and not instructor_save.json().get("success"), instructor_save.text)

    too_many_columns = [
        {"id": f"column_{index}", "label": f"Column {index}", "type": "text", "required": False}
        for index in range(1, 10)
    ]
    invalid_create = instructor_session.post(
        BASE + f"/instructor/lesson/{customer_lesson_id}/blocks",
        json={
            "_csrf": instructor_csrf,
            "type": "activity_table",
            "title": "E2E Activity Invalid",
            "content": "Invalid schema test",
            "status": "published",
            "settings": {"columns": too_many_columns, "rows": [{"id": "one", "prompt": "One"}]},
        },
        timeout=20,
    )
    record("Instructor API rejects oversized visual table schemas", invalid_create.status_code == 422 and not invalid_create.json().get("success"), invalid_create.text)

    created = instructor_session.post(
        BASE + f"/instructor/lesson/{customer_lesson_id}/blocks",
        json={
            "_csrf": instructor_csrf,
            "type": "activity_table",
            "title": "E2E Activity Builder Test",
            "content": "Temporary role-flow activity.",
            "icon": "bi-table",
            "status": "published",
            "settings": {
                "prompt_header": "Checklist item",
                "columns": [
                    {"id": "notes", "label": "Notes", "type": "text", "required": True, "placeholder": "Add a note"},
                    {"id": "done", "label": "Done", "type": "checkbox", "required": False},
                ],
                "rows": [{"id": "item", "prompt": "Review this item", "help": ""}],
                "save_button": {"label": "Save Test", "style": "primary", "icon": "bi-check2-circle"},
                "reset_button": {"enabled": True, "label": "Clear Test", "style": "outline-secondary", "icon": "bi-arrow-counterclockwise"},
                "show_completion": True,
            },
        },
        timeout=20,
    )
    created_payload = created.json()
    created_block_id = int(created_payload.get("block", {}).get("id", 0))
    record("Instructor creates a visual text-and-checkbox activity", created.status_code == 200 and created_block_id > 0, created.text)

    after_create = student.get(customer_lesson[2], timeout=20)
    new_card = soup(after_create).select_one(f"[data-activity-block='{created_block_id}']")
    record("Newly published instructor activity appears for the learner", new_card is not None and "E2E Activity Builder Test" in new_card.get_text(" ", strip=True))

    admin = login("admin@blackburnacademy.test", "/admin/dashboard")
    admin_editor = admin.get(edit_page_url, timeout=20)
    record("Administrator may use the visual activity builder", admin_editor.status_code == 200 and "Add Interactive Table" in admin_editor.text and "Visual Activity Table Builder" in admin_editor.text)
    admin_blocks = admin.get(BASE + f"/instructor/lesson/{customer_lesson_id}/blocks", timeout=20)
    record("Administrator may list course activity blocks", admin_blocks.status_code == 200 and admin_blocks.json().get("success") is True)

    restored_csrf = str(restored_card.select_one("[data-activity-csrf]").get("value", ""))
    reset = student.post(
        BASE + "/lesson/activity/reset",
        json={"_csrf": restored_csrf, "block_id": block_id},
        timeout=20,
    )
    record("Student can clear their own saved activity", reset.status_code == 200 and reset.json().get("success") is True, reset.text)
    cleared_page = student.get(customer_lesson[2], timeout=20)
    cleared_card = soup(cleared_page).select_one(f"[data-activity-block='{block_id}']")
    cleared_textareas = cleared_card.select("textarea[data-response-key]")
    cleared_checkboxes = cleared_card.select("input[type='checkbox'][data-response-key]")
    record("Reset removes restored text and checkbox values", all(not field.get_text().strip() for field in cleared_textareas) and all(not field.has_attr("checked") for field in cleared_checkboxes))

    css = anonymous.get(BASE + "/public/assets/css/lesson-activities.css", timeout=20)
    record("Activity styling includes a mobile stacked layout", css.status_code == 200 and "@media (max-width: 767.98px)" in css.text and "content: attr(data-label)" in css.text)

finally:
    if created_block_id and instructor_session and instructor_csrf:
        try:
            instructor_session.post(
                BASE + f"/instructor/lesson/block/{created_block_id}/delete",
                json={"_csrf": instructor_csrf},
                timeout=20,
            )
        except Exception:
            pass

    report = {
        "base_url": BASE,
        "passed": bool(checks) and all(check["passed"] for check in checks),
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
