<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Controllers\HomeController;
use App\Http\Request;

final class ControllerTest extends TestCase
{
    public function testHomeControllerIndex(): void
    {
        $request = $this->createMock(Request::class);
        $request->method('getQueryParams')->willReturn(['name' => 'John']);

        $controller = new HomeController();
        $response = $controller->index($request);

        $body = (new \ReflectionClass($response))->getProperty('body')->getValue($response);
        $this->assertSame("Hello, John", $body);
    }
}
