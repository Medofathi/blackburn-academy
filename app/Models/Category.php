<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table      = 'categories';
    protected string $primaryKey = 'id';

    /**
     * All active categories ordered by name.
     */
    public function all(): array
    {
        return $this->query(
            "SELECT * FROM {$this->table} ORDER BY name ASC"
        )->fetchAll();
    }

    /**
     * Find category by slug.
     */
    public function findBySlug(string $slug)
    {
        return $this->query(
            "SELECT * FROM {$this->table} WHERE slug = :slug LIMIT 1",
            ['slug' => $slug]
        )->fetch();
    }

    /**
     * Find category by name (case-insensitive).
     */
    public function findByName(string $name)
    {
        return $this->query(
            "SELECT * FROM {$this->table} WHERE LOWER(name) = LOWER(:name) LIMIT 1",
            ['name' => $name]
        )->fetch();
    }

    /**
     * Count courses per category.
     */
    public function withCourseCounts(): array
    {
        return $this->query(
            "SELECT c.id,
                    c.name,
                    c.slug,
                    c.description,
                    COUNT(co.id) AS course_count
             FROM {$this->table} c
             LEFT JOIN courses co ON co.category_id = c.id
             GROUP BY c.id, c.name, c.slug, c.description
             ORDER BY c.name ASC"
        )->fetchAll();
    }

    /**
     * Search categories by name or description.
     */
    public function search(string $keyword): array
    {
        $keyword = '%' . $keyword . '%';
        
        return $this->query(
            "SELECT c.id,
                    c.name,
                    c.slug,
                    c.description,
                    COUNT(co.id) AS course_count
             FROM {$this->table} c
             LEFT JOIN courses co ON co.category_id = c.id
             WHERE c.name LIKE :keyword
                OR c.description LIKE :keyword
             GROUP BY c.id, c.name, c.slug, c.description
             ORDER BY c.name ASC
             LIMIT 20",
            ['keyword' => $keyword]
        )->fetchAll();
    }
}
