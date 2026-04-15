<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Database\DatabaseConnection;
use App\Repositories\UserRepository;
use App\Models\User;

final class UserRepositoryTest extends TestCase
{
    private UserRepository $repo;

    protected function setUp(): void
    {
        $db = new DatabaseConnection([
            'dsn' => 'sqlite::memory:',
            'username' => null,
            'password' => null,
        ]);

        $pdo = $db->pdo();
        $pdo->exec(
            'CREATE TABLE users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT,
                email TEXT
            )'
        );

        $this->repo = new UserRepository($db);
    }

    public function testSaveAndFindUser(): void
    {
        $user = new User('John', 'john@example.com');

        $saved = $this->repo->save($user);
        $this->assertNotNull($saved->id());

        $found = $this->repo->findById($saved->id());
        $this->assertSame('John', $found->name());
    }

    public function testDeleteUser(): void
    {
        $user = $this->repo->save(new User('Jane', 'jane@test.com'));
        $this->repo->delete($user);

        $this->assertNull($this->repo->findById($user->id()));
    }
}
