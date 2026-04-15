<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Controllers\UserController;
use App\Repositories\UserRepository;
use App\Http\Request;
use App\Models\User;
use App\Exceptions\NotFoundException;

class UserControllerTest extends TestCase
{
    public function testStoreCreatesUserAndReturns201(): void
    {
        $repo = $this->createMock(UserRepository::class);

        $repo->expects($this->once())
            ->method('create')
            ->with($this->isInstanceOf(User::class))
            ->willReturn(new User('Ahmed', 'ahmed@test.com', 1));

        $_POST = [
            'name'  => 'Ahmed',
            'email' => 'ahmed@test.com',
        ];

        $controller = new UserController($repo);
        $request    = new Request();

        $response = $controller->store($request);

        $this->assertSame(201, $response->getStatusCode());
        $this->assertJson($response->getBody());
    }

    public function testShowReturnsUserWhenExists(): void
    {
        $repo = $this->createMock(UserRepository::class);

        $repo->expects($this->once())
            ->method('findById')
            ->with(1)
            ->willReturn(new User('Ahmed', 'ahmed@test.com', 1));

        $controller = new UserController($repo);
        $request    = new Request();

        $response = $controller->show($request, 1);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertJson($response->getBody());
    }

    public function testShowReturns404WhenUserNotFound(): void
    {

        $repo = $this->createMock(UserRepository::class);

        $repo->expects($this->once())
            ->method('findById')
            ->with(99)
            ->willReturn(null);

        $controller = new UserController($repo);
        $request    = new Request();

        // 1. إخبار PHPUnit أننا نتوقع رمي هذا الاستثناء
        $this->expectException(\App\Exceptions\NotFoundException::class);

        // 2. تجهيز الـ Mock الخاص بالـ Request
        $request = $this->getMockBuilder(\App\Http\Request::class)
            ->disableOriginalConstructor()
            ->getMock();

        // 3. استدعاء الدالة (التي سترمي الاستثناء)
        // بمجرد رمي الاستثناء هنا، سيعتبر PHPUnit أن التست نجح
        $controller->show($request, 99);

    }
}
