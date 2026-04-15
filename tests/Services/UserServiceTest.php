<?php

declare(strict_types=1);

namespace Tests\Services;

use App\Services\UserService;
use App\Repositories\UserRepository;
use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserServiceTest extends TestCase
{
    public function testCreateUser(): void
    {
        $repo = $this->createMock(UserRepository::class);

        $repo->expects($this->once())
            ->method('save')
            ->willReturn(new User('Ahmed', 'a@test.com', 1));

        $service = new UserService($repo);

        $user = $service->create('Ahmed', 'a@test.com');

        $this->assertSame(1, $user->id());
    }

    public function testGetByIdReturnsNullWhenNotFound(): void
    {
        $repo = $this->createMock(UserRepository::class);

        $repo->method('findById')->willReturn(null);

        $service = new UserService($repo);

        $this->assertNull($service->getById(99));
    }
}
