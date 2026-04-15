<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\UserRepository;
use App\Models\User;

class UserService
{
    public function __construct(
        private UserRepository $users
    ) {}

    public function create(string $name, string $email, int $age ): User
    {
        $user = new User($name, $email, $age);
        return $this->users->save($user);
    }

    public function getById(int $id): ?User
    {
        return $this->users->findById($id);
    }

    public function update(int $id, string $name, string $email): ?User
    {
        $user = $this->users->findById($id);

        if (!$user) {
            return null;
        }

        $updated = new User($name, $email, $id);
        return $this->users->save($updated);
    }

    public function delete(int $id): bool
    {
        $user = $this->users->findById($id);

        if (!$user) {
            return false;
        }

        $this->users->delete($user);
        return true;
    }
}
