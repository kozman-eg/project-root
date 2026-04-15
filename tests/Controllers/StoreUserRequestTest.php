<?php

use PHPUnit\Framework\TestCase;
use App\Http\Requests\StoreUserRequest;
use App\Exceptions\ValidationException;

class StoreUserRequestTest extends TestCase
{
    public function testValidationPasses(): void
    {
        $_POST = ['name' => 'Ahmed', 'email' => 'a@test.com'];

        $request = new StoreUserRequest();
        $request->validate();

        $this->assertEquals('Ahmed', $request->validated()['name']);
    }

    public function testValidationFails(): void
    {
        $this->expectException(ValidationException::class);

        $_POST = ['name' => 'A', 'email' => 'bad'];

        $request = new StoreUserRequest();
        $request->validate();
    }
}
