<?php
namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?Database $instance = null;

    private PDO $connection;

    /**
     * Create Database Connection
     */
    private function __construct()
    {
        $config = require BASE_PATH . '/config/database.php';

        $dsn = sprintf(
            "%s:host=%s;port=%s;dbname=%s;charset=%s",
            $config['driver'],
            $config['host'],
            $config['port'],
            $config['database'],
            $config['charset']
        );

        try {

            $this->connection = new PDO(
                $dsn,
                $config['username'],
                $config['password'],
                $config['options']
            );

        } catch (PDOException $e) {

            die(
                "<h2>Database Connection Failed</h2>
                 <p>{$e->getMessage()}</p>"
            );

        }
    }

    /**
     * Singleton Instance
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {

            self::$instance = new Database();

        }

        return self::$instance;
    }

    /**
     * Return PDO Connection
     */
    public function getConnection(): PDO
    {
        return $this->connection;
    }

    /**
     * Execute Query
     */
    public function query(string $sql)
    {
        return $this->connection->query($sql);
    }

    /**
     * Prepare Statement
     */
    public function prepare(string $sql)
    {
        return $this->connection->prepare($sql);
    }

    /**
     * Last Insert ID
     */
    public function lastInsertId(): string
    {
        return $this->connection->lastInsertId();
    }
}