-- Migration: create user_personal_notes table

CREATE TABLE IF NOT EXISTS user_personal_notes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    lesson_id INTEGER NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL
);

-- Indexes
CREATE INDEX IF NOT EXISTS idx_user_personal_notes_user_id ON user_personal_notes(user_id);
CREATE INDEX IF NOT EXISTS idx_user_personal_notes_lesson_id ON user_personal_notes(lesson_id);
