<?php

declare(strict_types=1);

namespace App\Database;

use PDO;
use PDOException;

class DatabaseConnection
{
    private PDO $pdo;

    public function __construct(array $config)
    {
        $this->pdo = $this->connect($config);
    }

    private function connect(array $config): PDO
    {
        try {
            return new PDO(
                $config['dsn'],
                $config['username'],
                $config['password'],
                $config['options'] ?? [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            throw new \RuntimeException('Database connection failed');
        }
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }
}
