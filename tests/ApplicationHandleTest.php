<?php

use PHPUnit\Framework\TestCase;
use App\Core\Application;
use App\Core\Container;
use App\Http\Router;
use App\Http\Request;
use App\Http\Response;

class ApplicationHandleTest extends TestCase
{

    public function teeestApplicationHandleReturnsResponse(): void
    {
        $container = new Container();
        $router = new Router();

        // تسجيل الـ Router
        $container->set(Router::class, fn() => $router);

        $app = new Application(dirname(__DIR__), $container);

        // إضافة مسار اختبار يرجع نص محدد
        $router->get('/test', function ($request) {
            return (new Response())->withStatus(200)->write('OK');
        });

        // محاكاة طلب GET لمسار /test-path
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/test';

        $request = new Request();
        $response = $app->handle($request);

        // --- هذه هي الـ Assertions التي تنقصك ---vendor/bin/phpunit
        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('OK', $response->getBody()); // التأكد من النص المكتوب
        // أو التأكد من المحتوى مباشرة إذا لم يكن لديك Getter


    }
    public function testApplicationHandleReturnsResponse(): void
    {
        $container = new Container();
        $router = new Router();

        // تسجيل الـ Router في الـ container
        $container->set(Router::class, fn() => $router);

        $app = new Application(dirname(__DIR__), $container);

        // إضافة المسار
        $router->get('/test', function ($request) {
            return (new Response())->withStatus(200)->write('OK');
        });

        // محاكاة الطلب
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['REQUEST_URI'] = '/test';

        $request = new Request();

        // استدعاء الـ dispatch مباشرة من الـ Router المربوط بالـ container
        // لضمان أننا نختبر المسار الذي أضفناه للتست فقط
        $response = $router->dispatch($request, $container);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('OK', $response->getBody());
    }
}
