#!/usr/bin/env python3

from __future__ import annotations

import json
import re
from pathlib import Path

import markdown
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parents[1]
SOURCE_DIR = ROOT / "resources" / "course-content" / "building-better-business"
OUTPUT_FILE = ROOT / "database" / "seeds" / "building_better_business_courses.json"

COURSE_CONFIG = [
    {
        "file": "course_1_strategy_and_direction.md",
        "slug": "building-better-business-strategy-direction",
        "category": "Business Management",
        "subtitle": "Know your current position, define your future direction, and choose focused priorities.",
        "target_audience": "Business owners, managers, team leaders, and aspiring entrepreneurs who need a practical strategic direction.",
        "requirements": "No prior business qualification is required. Bring information about a real or planned business and be ready to complete practical worksheets.",
        "sort_order": 101,
    },
    {
        "file": "course_2_systems_and_processes.md",
        "slug": "building-better-business-systems-processes",
        "category": "Business Management",
        "subtitle": "Document reliable work, delegate clearly, protect continuity, and improve the operating system.",
        "target_audience": "Business owners, operations managers, supervisors, and team members responsible for reliable service delivery.",
        "requirements": "No prior systems qualification is required. Access to a real recurring business process is recommended for the activities.",
        "sort_order": 102,
    },
    {
        "file": "course_3_customer_value_marketing_sales.md",
        "slug": "building-better-business-customer-value-growth",
        "category": "Marketing",
        "subtitle": "Create customer value, strengthen differentiation, and build measurable marketing and sales growth.",
        "target_audience": "Business owners, marketers, sales professionals, and managers responsible for offers, customer experience, or revenue growth.",
        "requirements": "Basic calculator use is helpful. Bring information about a real offer, customer segment, and recent sales or marketing activity.",
        "sort_order": 103,
    },
    {
        "file": "course_4_leadership_culture_execution.md",
        "slug": "building-better-business-leadership-execution",
        "category": "Leadership",
        "subtitle": "Lead deliberately, shape a constructive culture, and turn strategy into accountable execution.",
        "target_audience": "Business owners, managers, supervisors, project leaders, and emerging leaders responsible for people and execution.",
        "requirements": "No prior leadership qualification is required. Learners should be willing to reflect on their own behaviour and a current business plan.",
        "sort_order": 104,
    },
]


def plain_markdown(value: str) -> str:
    value = re.sub(r"\[([^\]]+)\]\[[^\]]+\]", r"\1", value)
    value = re.sub(r"\[([^\]]+)\]\([^\)]+\)", r"\1", value)
    value = value.replace("**", "").replace("__", "").replace("`", "")
    value = re.sub(r"\s+", " ", value)
    return value.strip()


def first_paragraph(markdown_text: str) -> str:
    for block in re.split(r"\n\s*\n", markdown_text.strip()):
        block = block.strip()
        if block and not block.startswith(("|", ">", "#")):
            return plain_markdown(block)
    return ""


def html_from_markdown(value: str) -> str:
    return markdown.markdown(
        value.strip(),
        extensions=["extra", "tables", "sane_lists"],
        output_format="html5",
    )


def extract_section(text: str, heading: str) -> str:
    pattern = rf"^## {re.escape(heading)}\s*$\n(.*?)(?=^## |^# Lesson|\Z)"
    match = re.search(pattern, text, re.MULTILINE | re.DOTALL)
    return match.group(1).strip() if match else ""


def split_objectives(value: str) -> list[str]:
    clean = plain_markdown(value)
    clean = re.sub(r"^By the end of this course, you will be able to\s+", "", clean, flags=re.IGNORECASE)
    clean = clean.rstrip(".")
    parts = [part.strip(" .") for part in clean.split(";") if part.strip(" .")]
    return [part[0].upper() + part[1:] if part else part for part in parts]


def activity_blocks_for(course_slug: str, lesson_number: int) -> list[dict]:
    if course_slug != "building-better-business-strategy-direction" or lesson_number != 2:
        return []

    return [
        {
            "seed_key": "customer-demand-map",
            "type": "activity_table",
            "title": "Activity 2A: Customer and demand map",
            "content_html": (
                "<p>Describe your current and future customers using observable evidence. "
                "Tick <strong>Evidence checked</strong> when you have customer conversations, "
                "sales data, feedback, reviews, or another reliable source for that row.</p>"
            ),
            "status": "published",
            "icon": "bi-table",
            "sort_order": 10,
            "settings": {
                "version": 1,
                "seed_key": "customer-demand-map",
                "placement_heading": "Activity 2A: Customer and demand map",
                "prompt_header": "Question",
                "columns": [
                    {
                        "id": "current_customers",
                        "label": "Current customers",
                        "type": "textarea",
                        "required": True,
                        "placeholder": "Describe your current customers",
                        "width": "lg",
                    },
                    {
                        "id": "future_customers",
                        "label": "Future or desired customers",
                        "type": "textarea",
                        "required": True,
                        "placeholder": "Describe future or desired customers",
                        "width": "lg",
                    },
                    {
                        "id": "evidence_checked",
                        "label": "Evidence checked",
                        "type": "checkbox",
                        "required": False,
                        "placeholder": "",
                        "width": "sm",
                    },
                ],
                "rows": [
                    {"id": "who", "prompt": "Who are they?", "help": ""},
                    {"id": "location", "prompt": "Where are they located?", "help": ""},
                    {"id": "problem_goal", "prompt": "What problem or goal brings them to us?", "help": ""},
                    {"id": "value", "prompt": "What do they value most?", "help": ""},
                    {"id": "discovery", "prompt": "How do they find or choose us?", "help": ""},
                    {"id": "stop_buying", "prompt": "Why might they stop buying?", "help": ""},
                    {"id": "evidence", "prompt": "What evidence supports these answers?", "help": "Use facts rather than assumptions where possible."},
                ],
                "save_button": {"label": "Save Customer Map", "style": "success", "icon": "bi-check2-circle"},
                "reset_button": {"enabled": True, "label": "Clear Map", "style": "outline-secondary", "icon": "bi-arrow-counterclockwise"},
                "show_completion": True,
                "success_message": "Your customer and demand map has been saved.",
            },
        }
    ]


def parse_course(config: dict, quiz: dict) -> dict:
    path = SOURCE_DIR / config["file"]
    text = path.read_text(encoding="utf-8")

    title_match = re.search(r"^# Course \d+:\s*(.+)$", text, re.MULTILINE)
    if not title_match:
        raise ValueError(f"Course title missing in {path}")
    title = plain_markdown(title_match.group(1))

    overview_block = extract_section(text, "Course overview")
    outcome_match = re.search(r">\s*\*\*Course outcome:\*\*\s*(.+)", overview_block)
    outcome = plain_markdown(outcome_match.group(1)) if outcome_match else ""
    overview = first_paragraph(overview_block)
    description = overview + (f"\n\nCourse outcome: {outcome}" if outcome else "")

    objectives_block = extract_section(text, "Learning objectives")
    objectives = split_objectives(objectives_block)

    lesson_matches = list(re.finditer(r"^# Lesson (\d+):\s*(.+)$", text, re.MULTILINE))
    if len(lesson_matches) != 6:
        raise ValueError(f"Expected 6 lessons in {path}, found {len(lesson_matches)}")

    lessons = []
    for index, match in enumerate(lesson_matches):
        start = match.end()
        end = lesson_matches[index + 1].start() if index + 1 < len(lesson_matches) else len(text)
        body = text[start:end].strip()
        body = re.split(r"^## Reference\s*$", body, maxsplit=1, flags=re.MULTILINE)[0].strip()
        body = re.sub(
            r"\n*The Course \d+ knowledge quiz and answer key are included in the separate \*\*Assessment Pack\*\*\.\s*$",
            "",
            body,
            flags=re.MULTILINE,
        ).strip()
        lesson_title = plain_markdown(match.group(2))
        description_text = first_paragraph(body)
        lessons.append(
            {
                "number": int(match.group(1)),
                "title": lesson_title,
                "slug": re.sub(r"[^a-z0-9]+", "-", lesson_title.lower()).strip("-"),
                "description": description_text[:1000],
                "content_html": html_from_markdown(body),
                "duration": "15–20 minutes",
                "estimated_duration": 20,
                "lesson_type": "text",
                "completion_type": "manual",
                "is_required": True,
                "activity_blocks": activity_blocks_for(config["slug"], int(match.group(1))),
            }
        )

    return {
        "title": title,
        "slug": config["slug"],
        "subtitle": config["subtitle"],
        "description": description,
        "category": config["category"],
        "level": "Beginner",
        "duration": "90–120 minutes",
        "language": "English",
        "price": 0,
        "status": "published",
        "featured": False,
        "certificate_enabled": True,
        "learning_outcomes": objectives,
        "target_audience": config["target_audience"],
        "requirements": config["requirements"],
        "sort_order": config["sort_order"],
        "lessons": lessons,
        "quiz": quiz,
    }


def parse_assessments() -> list[dict]:
    text = (SOURCE_DIR / "assessment_pack.md").read_text(encoding="utf-8")
    quizzes = []

    for quiz_number in range(1, 5):
        quiz_start = re.search(rf"^# Quiz {quiz_number}:\s*(.+)$", text, re.MULTILINE)
        next_start = re.search(rf"^# Quiz {quiz_number + 1}:", text, re.MULTILINE) if quiz_number < 4 else re.search(r"^# Facilitator or administrator record", text, re.MULTILINE)
        if not quiz_start or not next_start:
            raise ValueError(f"Quiz {quiz_number} boundary not found")

        block = text[quiz_start.start():next_start.start()]
        key_heading = re.search(rf"^## Quiz {quiz_number} answer key and rationales\s*$", block, re.MULTILINE)
        learner_heading = re.search(r"^## Learner questions\s*$", block, re.MULTILINE)
        if not key_heading or not learner_heading:
            raise ValueError(f"Quiz {quiz_number} sections not found")

        learner_block = block[learner_heading.end():key_heading.start()]
        key_block = block[key_heading.end():]
        answers = {}
        for line in key_block.splitlines():
            match = re.match(r"^\|\s*(\d+)\s*\|\s*([A-D])\s*\|\s*(.*?)\s*\|\s*(.*?)\s*\|\s*$", line)
            if match:
                answers[int(match.group(1))] = {
                    "correct": match.group(2).lower(),
                    "explanation": plain_markdown(match.group(3)),
                    "review": plain_markdown(match.group(4)),
                }

        question_matches = list(re.finditer(r"^### (\d+)\.\s*(.+)$", learner_block, re.MULTILINE))
        questions = []
        for index, match in enumerate(question_matches):
            number = int(match.group(1))
            start = match.end()
            end = question_matches[index + 1].start() if index + 1 < len(question_matches) else len(learner_block)
            option_block = learner_block[start:end]
            options = {}
            for option_match in re.finditer(r"^([A-D])\.\s*(.+?)(?:\s{2})?$", option_block, re.MULTILINE):
                options[option_match.group(1).lower()] = plain_markdown(option_match.group(2))
            if len(options) != 4 or number not in answers:
                raise ValueError(f"Quiz {quiz_number}, question {number} did not parse correctly")
            questions.append(
                {
                    "question": plain_markdown(match.group(2)),
                    "options": options,
                    "correct": answers[number]["correct"],
                    "explanation": answers[number]["explanation"],
                    "review": answers[number]["review"],
                }
            )

        if len(questions) != 10:
            raise ValueError(f"Expected 10 questions in quiz {quiz_number}, found {len(questions)}")

        quizzes.append(
            {
                "title": plain_markdown(quiz_start.group(1)) + " — Final Quiz",
                "slug": f"course-{quiz_number}-final-quiz",
                "description": "Complete this ten-question assessment after finishing all six course lessons. A score of 80% is required to pass.",
                "questions": questions,
                "pass_mark": 80,
                "max_attempts": 2,
                "show_feedback": True,
                "randomize": False,
                "duration": "15 minutes",
                "estimated_duration": 15,
            }
        )

    return quizzes


def main() -> None:
    quizzes = parse_assessments()
    courses = [parse_course(config, quizzes[index]) for index, config in enumerate(COURSE_CONFIG)]
    output = {
        "program": "Building Better Businesses",
        "source": "Building Better Businesses Workbook, Blackburn Accounting, 2020",
        "course_count": len(courses),
        "lesson_count": sum(len(course["lessons"]) for course in courses),
        "quiz_count": len(quizzes),
        "question_count": sum(len(quiz["questions"]) for quiz in quizzes),
        "activity_block_count": sum(
            len(lesson.get("activity_blocks", []))
            for course in courses
            for lesson in course["lessons"]
        ),
        "courses": courses,
    }
    OUTPUT_FILE.parent.mkdir(parents=True, exist_ok=True)
    OUTPUT_FILE.write_text(json.dumps(output, ensure_ascii=False, indent=2) + "\n", encoding="utf-8")
    print(
        f"Wrote {OUTPUT_FILE} with {output['course_count']} courses, "
        f"{output['lesson_count']} lessons, {output['quiz_count']} quizzes, "
        f"{output['question_count']} questions, and {output['activity_block_count']} interactive activity block."
    )


if __name__ == "__main__":
    main()
