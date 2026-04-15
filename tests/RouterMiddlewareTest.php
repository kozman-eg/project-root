<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Http\Request;
use App\Http\Response;
use App\Http\Router;
use App\Http\Middleware\ExampleMiddleware;

final class RouterMiddlewareTest extends TestCase
{
    public function testRouteDispatchWithMiddleware(): void
    {
        $container = new \App\Core\Container();
        $router = new Router();
        $request = $this->createMock(Request::class);
        $request->method('getMethod')->willReturn('GET');
        $request->method('getUri')->willReturn('/');

        $router->add('GET', '/', fn($req) => (new Response())->write("Hello"));

        $middleware = [new ExampleMiddleware()];

        $pipeline = array_reduce(
            array_reverse($middleware),
            fn($next, $mw) => fn($req) => $mw->handle($req, $next),
            fn($req) => $router->dispatch($req, $container)
        );

        $response = $pipeline($request);

        $this->assertSame("Hello", (new \ReflectionClass($response))->getProperty('body')->getValue($response));
        $this->assertArrayHasKey('X-Test-Middleware', (new \ReflectionClass($response))->getProperty('headers')->getValue($response));
    }

    public function testUnknownRouteReturns404(): void
    {
        $container = new \App\Core\Container();
        $router = new Router();
        $request = $this->createMock(Request::class);
        $request->method('getMethod')->willReturn('GET');
        $request->method('getUri')->willReturn('/not-found');

        $response = $router->dispatch($request, $container);
        //$response = $router->dispatch($request);

        $this->assertSame(404, (new \ReflectionClass($response))->getProperty('statusCode')->getValue($response));
    }
}
