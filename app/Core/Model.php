<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;

abstract class Model
{
    /**
     * PDO Database Connection
     */
    protected PDO $db;

    /**
     * Database Table
     */
    protected string $table = '';

    /**
     * Primary Key
     */
    protected string $primaryKey = 'id';

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Get All Records
     */
    public function all(): array
    {
        $stmt = $this->db->query(
            "SELECT * FROM {$this->table}"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find Record By ID
     */
    public function find(int $id)
    {
        $stmt = $this->db->prepare(
            "SELECT *
             FROM {$this->table}
             WHERE {$this->primaryKey} = :id
             LIMIT 1"
        );

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Count Records
     */
    public function count(): int
    {
        return (int) $this->db
            ->query("SELECT COUNT(*) FROM {$this->table}")
            ->fetchColumn();
    }

    /**
     * Insert Record
     */
    public function create(array $data): bool
    {
        $columns = implode(', ', array_keys($data));

        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "
            INSERT INTO {$this->table}
            ({$columns})
            VALUES ({$placeholders})
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    /**
     * Get last inserted ID for the current database connection
     */
    public function getLastInsertId(): string
    {
        return $this->db->lastInsertId();
    }

    /**
     * Update Record
     */
    public function update(int $id, array $data): bool
    {
        $fields = [];

        foreach ($data as $column => $value) {
            $fields[] = "{$column} = :{$column}";
        }

        $sql = "
            UPDATE {$this->table}
            SET " . implode(', ', $fields) . "
            WHERE {$this->primaryKey} = :id
        ";

        $data['id'] = $id;

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    /**
     * Delete Record
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table}
             WHERE {$this->primaryKey} = :id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }

    /**
     * Execute Custom Query
     */
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);

        $stmt->execute($params);

        return $stmt;
    }
}