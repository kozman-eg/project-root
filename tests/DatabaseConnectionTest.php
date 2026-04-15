<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Database\DatabaseConnection;

final class DatabaseConnectionTest extends TestCase
{
    public function testDatabaseConnectionCanBeCreated(): void
    {
        $config = [
            'dsn' => 'sqlite::memory:',
            'username' => null,
            'password' => null,
        ];

        $db = new DatabaseConnection($config);

        $this->assertInstanceOf(PDO::class, $db->pdo());
    }
}
