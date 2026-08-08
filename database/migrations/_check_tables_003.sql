USE `blackburn_business_academy`;
SELECT table_name FROM information_schema.tables
WHERE table_schema='blackburn_business_academy'
  AND table_name IN ('course_sections','course_lessons','lesson_progress');
