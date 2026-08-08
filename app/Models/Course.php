<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Course extends Model
{
    /**
     * Database Table
     */
    protected string $table = 'courses';

    /**
     * Primary Key
     */
    protected string $primaryKey = 'id';

    /**
     * Get Featured Courses — joins category and instructor name.
     * Only returns published courses ordered by newest first.
     */
    public function featured(int $limit = 6): array
    {
        $sql = "
            SELECT c.*, c.students_count AS total_students, (
                   SELECT COUNT(*) FROM course_lessons cl WHERE cl.course_id = c.id
               ) AS lessons,
                   cat.name                                AS category_name,
                   cat.name                                AS category,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor
            FROM   {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            LEFT JOIN users      u   ON u.id   = c.instructor_id
            WHERE  c.status = 'published'
            ORDER  BY c.created_at DESC
            LIMIT  :limit
        ";

        return $this->query($sql, ['limit' => $limit])->fetchAll();
    }

    /**
     * Get Latest Courses — joins category and instructor name.
     */
    public function latest(int $limit = 12): array
    {
        $sql = "
            SELECT c.*, c.students_count AS total_students, (
                   SELECT COUNT(*) FROM course_lessons cl WHERE cl.course_id = c.id
               ) AS lessons,
                   cat.name                                AS category_name,
                   cat.name                                AS category,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor
            FROM   {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            LEFT JOIN users      u   ON u.id   = c.instructor_id
            WHERE  c.status = 'published'
            ORDER  BY c.created_at DESC
            LIMIT  :limit
        ";
 
        return $this->query($sql, ['limit' => $limit])->fetchAll();
    }
 
    public function latestAll(int $limit = 5): array
    {
        $limit = max(1, $limit);

        $sql = "
            SELECT c.*, c.students_count AS total_students, (
                   SELECT COUNT(*) FROM course_lessons cl WHERE cl.course_id = c.id
               ) AS lessons,
                   cat.name                                AS category_name,
                   cat.name                                AS category,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor
            FROM   {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            LEFT JOIN users      u   ON u.id   = c.instructor_id
            ORDER  BY c.created_at DESC
            LIMIT {$limit}
        ";
 
        return $this->query($sql)->fetchAll();
    }
 
    public function countByStatus(string $status): int
    {
        return (int) $this->query(
            "SELECT COUNT(*) FROM {$this->table} WHERE status = :status",
            ['status' => $status]
        )->fetchColumn();
    }

    /**
     * Search Courses — joins category and instructor name.
     */
    public function search(string $keyword): array
    {
        $sql = "
            SELECT c.*, c.students_count AS total_students, (
                   SELECT COUNT(*) FROM course_lessons cl WHERE cl.course_id = c.id
               ) AS lessons,
                   cat.name                                AS category_name,
                   cat.name                                AS category,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor
            FROM   {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            LEFT JOIN users      u   ON u.id   = c.instructor_id
            WHERE  c.status = 'published'
            AND   (c.title       LIKE :keyword
                OR c.description LIKE :keyword)
            ORDER  BY c.title
        ";

        return $this->query($sql, ['keyword' => "%{$keyword}%"])->fetchAll();
    }

    /**
     * All published courses.
     */
    public function allPublished(): array
    {
        $sql = "
            SELECT c.*, c.students_count AS total_students, (
                   SELECT COUNT(*) FROM course_lessons cl WHERE cl.course_id = c.id
               ) AS lessons,
                   cat.name                                AS category_name,
                   cat.name                                AS category,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor
            FROM   {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            LEFT JOIN users      u   ON u.id   = c.instructor_id
            WHERE  c.status = 'published'
            ORDER  BY c.created_at DESC
        ";

        return $this->query($sql)->fetchAll();
    }

    /**
     * Find Course By Slug
     */
    public function findBySlug(string $slug)
    {
        $sql = "
            SELECT c.*, c.students_count AS students, (
                   SELECT COUNT(*) FROM course_lessons cl WHERE cl.course_id = c.id
               ) AS lessons,
                   cat.name                                AS category_name,
                   cat.name                                AS category,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor
            FROM {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            LEFT JOIN users      u   ON u.id   = c.instructor_id
            WHERE c.slug = :slug
            LIMIT 1
        ";

        return $this->query($sql, [
            'slug' => $slug
        ])->fetch();
    }

    /**
     * Get courses for instructor — joins category name.
     */
    public function forInstructor(int $instructorId): array
    {
        $sql = "
            SELECT c.*, c.students_count AS total_students, (
                   SELECT COUNT(*) FROM course_lessons cl WHERE cl.course_id = c.id
               ) AS lessons,
                   cat.name AS category_name,
                   cat.name AS category
            FROM {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            WHERE c.instructor_id = :id
            ORDER BY c.created_at DESC
        ";

        return $this->query($sql, ['id' => $instructorId])->fetchAll();
    }

    /**
     * Get Courses By Category — joins category and instructor name.
     */
    public function byCategory(int $categoryId): array
    {
        $sql = "
            SELECT c.*, c.students_count AS total_students, c.lessons_count AS lessons,
                   cat.name                                AS category_name,
                   cat.name                                AS category,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor_name,
                   CONCAT(u.first_name, ' ', u.last_name) AS instructor
            FROM   {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            LEFT JOIN users      u   ON u.id   = c.instructor_id
            WHERE  c.category_id = :category_id
            AND    c.status      = 'published'
            ORDER  BY c.title ASC
        ";

        return $this->query($sql, ['category_id' => $categoryId])->fetchAll();
    }

    public function allForAdministration(): array
    {
        $sql = "
            SELECT c.*,
                   COALESCE(c.students_count, c.total_students, 0) AS students,
                   cat.name AS category,
                   CONCAT_WS(' ', u.first_name, u.last_name) AS instructor
            FROM {$this->table} c
            LEFT JOIN categories cat ON cat.id = c.category_id
            LEFT JOIN users u ON u.id = c.instructor_id
            ORDER BY c.created_at DESC
        ";

        return $this->query($sql)->fetchAll(\PDO::FETCH_ASSOC);
    }
}