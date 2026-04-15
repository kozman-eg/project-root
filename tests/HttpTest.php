<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Http\Request;
use App\Http\Response;

final class HttpTest extends TestCase
{
    public function testRequestHasMethodAndUri(): void
    {
        $request = new Request();
        $this->assertNotEmpty($request->getMethod());
        $this->assertNotEmpty($request->getUri());
    }

    public function testResponseCanBeModified(): void
    {
        $response = (new Response())
            ->withStatus(201)
            ->withHeader('Content-Type', 'text/plain')
            ->write('Hello');

        $this->assertSame(201, (new \ReflectionClass($response))->getProperty('statusCode')->getValue($response));
    }
}
