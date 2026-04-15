<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database\DatabaseConnection;
use App\Models\User;
use PDO;

class UserRepository
{
    private PDO $pdo;
    

    public function __construct(DatabaseConnection $db)
    {
        $this->pdo = $db->pdo();
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, name, email FROM users WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        if (!$data) {
            return null;
        }

        return $this->mapToUser($data);
    }

    public function save(User $user): User
    {
        if ($user->id() === null) {
            $stmt = $this->pdo->prepare(
                'INSERT INTO users (name, email) VALUES (:name, :email)'
            );

            $stmt->execute([
                'name'  => $user->name(),
                'email' => $user->email(),
            ]);

            return new User(
                $user->name(),
                $user->age(),
                $user->email(),
                (int) $this->pdo->lastInsertId()
            );
        }

        $stmt = $this->pdo->prepare(
            'UPDATE users SET name = :name, email = :email WHERE id = :id'
        );

        $stmt->execute([
            'id'    => $user->id(),
            'name'  => $user->name(),
            'email' => $user->email(),
            'age'   => $user->age(),
        ]);

        return $user;
    }

    public function delete(User $user): void
    {
        if ($user->id() === null) {
            return;
        }

        $stmt = $this->pdo->prepare(
            'DELETE FROM users WHERE id = :id'
        );

        $stmt->execute(['id' => $user->id()]);
    }
    public function create(User $user): User
    {
        if ($user->id() !== null) {
            throw new \InvalidArgumentException('User ID must be null for creation');
        }

        $stmt = $this->pdo->prepare(
            'INSERT INTO users (name, email, age) VALUES (:name, :email, :age)'
        );

        $stmt->execute([
            'name'  => $user->name(),
            'email' => $user->email(),
            'age'   => $user->age(),
        ]);

        return new User(
            $user->name(),
            $user->age(),
            $user->email(),
            (int) $this->pdo->lastInsertId()
        );
    }

    
    private function mapToUser(array $data): User
    {
        return new User(
            $data['name'],
            (int) $data['age'],
            $data['email'],
            (int) $data['id'],
        );
    }
}
