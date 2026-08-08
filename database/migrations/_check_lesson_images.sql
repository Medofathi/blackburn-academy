USE `blackburn_business_academy`;
SELECT id, title, thumbnail, gallery_images FROM course_lessons WHERE thumbnail IS NOT NULL OR gallery_images IS NOT NULL LIMIT 20;
