# Interactive Lesson Activity Table Design

**Prepared by:** Manus AI  
**Project:** Blackburn Business Academy

## Purpose

The lesson activity-table feature extends the existing learning-block system with an instructor-friendly visual builder. Instructors and administrators can construct responsive tables without writing HTML or JSON. Each response column may be configured as a short text field, long text field, checkbox, or read-only display column. Students can enter responses, save them, leave the lesson, and resume later with the same data restored.

The feature is intentionally additive. Existing lesson content, generic table blocks, quizzes, notes, progress, and certificates continue to function without conversion.

## Block contract

Interactive tables use the existing `lesson_blocks` table with `type = activity_table`. The block title and introductory instructions remain in the existing `title` and `content` fields. The visual structure is stored in the existing JSON `settings` column.

| Setting | Type | Purpose |
|---|---|---|
| `version` | Integer | Activity schema version; initially `1` |
| `prompt_header` | String | Heading for the first, read-only row-prompt column |
| `columns` | Array | Response-column definitions |
| `rows` | Array | Activity prompts or checklist items |
| `save_button` | Object | Save label, icon, and visual style |
| `reset_button` | Object | Reset visibility, label, icon, and visual style |
| `show_completion` | Boolean | Shows completed required fields and percentage |
| `success_message` | String | Message shown after a successful save |

Each response column contains a stable ID, label, input type, required flag, placeholder, and optional width. Each row contains a stable ID, prompt, and optional help text. Stable IDs allow instructors to rename labels without losing saved learner responses.

```json
{
  "version": 1,
  "prompt_header": "Question",
  "columns": [
    {
      "id": "current_customers",
      "label": "Current customers",
      "type": "textarea",
      "required": true,
      "placeholder": "Add your answer"
    },
    {
      "id": "future_customers",
      "label": "Future or desired customers",
      "type": "textarea",
      "required": true,
      "placeholder": "Add your answer"
    }
  ],
  "rows": [
    {"id": "who", "prompt": "Who are they?", "help": ""},
    {"id": "where", "prompt": "Where are they located?", "help": ""}
  ],
  "save_button": {"label": "Save Activity", "style": "success", "icon": "bi-check2-circle"},
  "reset_button": {"enabled": true, "label": "Clear Answers", "style": "outline-secondary", "icon": "bi-arrow-counterclockwise"},
  "show_completion": true,
  "success_message": "Your activity has been saved."
}
```

## Learner response schema

A new table stores one current response record for each student and activity block. The data is independent of lesson completion so saving a worksheet does not unexpectedly complete a lesson or course.

| Column | Purpose |
|---|---|
| `id` | Primary key |
| `block_id` | Interactive lesson block |
| `lesson_id` | Parent lesson for access and reporting |
| `student_id` | Learner who owns the response |
| `responses` | Validated JSON response map |
| `completion_percent` | Percentage of required cells completed |
| `is_complete` | Whether all required cells are complete |
| `submitted_at` | First time all required cells were completed |
| `created_at` | Initial save time |
| `updated_at` | Most recent save time |

A unique key on `(block_id, student_id)` enables safe upsert behavior. Foreign keys cascade when a block, lesson, or student is permanently removed. The service always verifies the relationship between the block and lesson before writing.

Response keys use the stable pattern `ROW_ID:COLUMN_ID`. Text values are stored as strings and checkbox values as booleans.

```json
{
  "who:current_customers": "Independent retailers",
  "who:future_customers": "Regional wholesalers",
  "evidence:verified": true
}
```

## Validation limits

| Element | Limit |
|---|---:|
| Response columns per table | 8 |
| Rows per table | 30 |
| Column or row label | 120 characters |
| Short-text response | 500 characters |
| Long-text response | 2,000 characters |
| Total accepted request body | 64 KB |

Only `text`, `textarea`, `checkbox`, and `display` are accepted as column types. Unknown keys and responses for removed rows or columns are discarded. Stored learner HTML is never rendered; all learner-entered text is escaped.

## Authorization and security

Instructor block actions require the existing instructor middleware, then verify that the lesson belongs to the authenticated instructor. Administrators retain management access. Students cannot create, edit, duplicate, delete, or reorder blocks.

Learner save and reset actions require the student role, a valid CSRF token, an active enrollment in the parent course, a published lesson, a published `activity_table` block, and a matching `block.lesson_id`. A student can read and modify only their own response. Instructor and administrator lesson previews render the table without learner persistence controls.

Generic learning blocks shown to students are limited to published blocks. Draft blocks remain visible only in the instructor builder.

## Completion behavior

Completion is calculated only from cells whose response column is marked required. Required text and textarea cells count as complete when their trimmed value is non-empty. Required checkboxes count as complete only when checked. If no cells are required, saving any response produces 100% activity completion.

Activity completion is displayed inside the worksheet but does not automatically mark the lesson complete. This preserves the existing lesson completion button, sequential-access rules, quiz requirements, and certificate logic.

## Instructor experience

Selecting **Interactive activity table** in the learning-block modal reveals a visual designer and hides the raw settings field. The designer provides controls to add, remove, and reorder rows and columns; choose the input type; mark a response column required; set placeholders; configure save and reset buttons; and preview the learner table. Existing activity blocks reopen in the same visual designer.

Generic block types continue using the existing content and settings controls. The server validates and normalizes activity settings even if client-side validation is bypassed.

## Learner experience

Published activity tables render as accessible, responsive forms inside the lesson overview. Desktop screens use a table layout comparable to the supplied customer-map example. Smaller screens convert each prompt into a stacked card so fields remain usable without narrow columns. Checkboxes receive large touch targets and clear labels.

The form displays a **Save Activity** button, an optional **Clear Answers** button, save status, last-updated time, and required-field completion. Saving uses an asynchronous request so lesson position and unsaved surrounding content are not lost.

## Routes

| Method | Route | Access | Purpose |
|---|---|---|---|
| `POST` | `/lesson/activity/save` | Enrolled student | Validate and upsert the current learner response |
| `POST` | `/lesson/activity/reset` | Enrolled student | Delete the current learner response after confirmation |
| Existing block routes | `/instructor/lesson/...` | Owning instructor or administrator | Create, update, duplicate, delete, list, and reorder activity blocks |

## Backward compatibility

The database migration creates only the response table and indexes. No existing column is modified. Existing `table` blocks remain static rich-content blocks. Existing lessons with no interactive activity table behave exactly as before. The migration runner remains rerunnable, and the feature can be deployed without reseeding all four courses.
