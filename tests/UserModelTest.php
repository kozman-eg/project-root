<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Models\User;

final class UserModelTest extends TestCase
{
    public function testUserCanBeCreated(): void
    {
        $user = new User('John', 'john@example.com');

        $this->assertSame('John', $user->name());
        $this->assertSame('john@example.com', $user->email());
        $this->assertNull($user->id());
    }

    public function testInvalidEmailThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new User('John', 'invalid-email');
    }

    public function testRenameUser(): void
    {
        $user = new User('John', 'john@example.com');
        $user->rename('Jane');

        $this->assertSame('Jane', $user->name());
    }
}
