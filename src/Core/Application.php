<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\Container;
use App\Http\Request;
use App\Http\Response;
use App\Http\Router;
use App\Controllers\HomeController;
use App\Database\DatabaseConnection;
use App\Services\UserService;

use App\Repositories\UserRepository;
use App\Controllers\UserController;




/**
 * Class Application
 *
 * Kernel of the framework.
 * Responsible for bootstrapping and running the application.
 */
class Application
{
    /**
     * Base path of the project.
     */
    private string $basePath;

    /**
     * Application configuration.
     *
     * @var array<string, mixed>
     */
    private array $config = [];

    /**
     * Application constructor.
     *
     * @param string $basePath
     */
    private Container $container;

    protected Router $router;

    public function __construct(
        string $basePath = __DIR__ . '/../../',
        ?Container $container = null
    ) {
        $this->basePath  = rtrim($basePath, DIRECTORY_SEPARATOR);
        $this->container = $container ?? new Container();

        $this->loadConfig();
        $this->boot(); // تأكد أن boot تُستدعى هنا بعد تحميل الإعدادات
    }

    /**
     * Load application configuration files.
     *
     * @return void
     */
    private function loadConfig(): void
    {
        $configFile = $this->basePath . '/config/app.php';

        if (file_exists($configFile)) {
            $this->config = require $configFile;
        }
    }

    public function boot(): void
    {
        // تسجيل الأشياء الأساسية فقط التي تحتاج إعدادات
        $this->container->set(DatabaseConnection::class, function () {
            $config = require $this->basePath . '/config/database.php';
            return new DatabaseConnection($config);
        });

        // تسجيل الـ Router كـ Singleton لضمان استخدامه في كل مكان
        $this->container->set(Router::class, fn() => new Router());

        // تسجيل الـ Request والـ Response
        $this->container->set(Request::class, fn() => new Request());
        $this->container->set(Response::class, fn() => new Response());
    }


    /**
     * Run the application.
     *
     * @return void
     */
    // داخل ملف src/Http/Router.php
    public function run(): void
    {
        $request = $this->container->get(Request::class);
        $router  = $this->container->get(Router::class);

        // استيراد ملف الـ Routes وتمرير متغير $router له
        $routesPath = $this->basePath . DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'web.php';
        require $routesPath;

        // قائمة الـ Middlewares العالمية التي تعمل على كل الطلبات
        $middlewareClasses = [
            \App\Http\Middleware\ExampleMiddleware::class,
            \App\Http\Middleware\ApiKeyMiddleware::class,

        ];

        // بناء سلسلة التنفيذ (The Pipeline)
        $pipeline = array_reduce(
            array_reverse($middlewareClasses),
            function ($next, $class) {
                return function ($request) use ($next, $class) {
                    // جلب الـ Middleware من الـ Container لضمان حقن تبعياته
                    $middleware = $this->container->get($class);
                    return $middleware->handle($request, $next);
                };
            },
            // الوجهة النهائية بعد كل الفلاتر هي الـ Router
            fn($req) => $router->dispatch($req, $this->container)
        );

        // تشغيل السلسلة وإرسال الرد
        $response = $pipeline($request);
        $response->send();
    }

    /**
     * Get base path.
     */
    public function basePath(): string
    {
        return $this->basePath;
    }

    /**
     * Get config value.
     *
     * @param string $key
     * @param mixed|null $default
     * @return mixed
     */
    public function config(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }
    /** Get the container instance. */
    public function getContainer(): Container
    {
        return $this->container;
    }

    /**
     * Handle a Request and return a Response.
     *
     * @param Request $request
     * @return Response
     */
    }
/*
public function handle(Request $request): Response
    {
        $router = $this->container->get(Router::class);

        // إعداد الميدل وير (Middleware)
        $middleware = [
            \App\Http\Middleware\ExampleMiddleware::class,
            \App\Http\Middleware\ApiKeyMiddleware::class,
        ];

        $pipeline = array_reduce(
            array_reverse($middleware),
            function ($next, $class) {
                return function ($request) use ($next, $class) {
                    $middleware = $this->container->get($class);
                    return $middleware->handle($request, $next);
                };
            },
            fn($req) => $router->dispatch($req, $this->container)
        );

        return $pipeline($request);
    }


    php -S localhost:8000 -t public

    curl.exe -X POST http://localhost:8000/users `
-H "X-API-KEY: secret123" `
-H "Content-Type: application/x-www-form-urlencoded" `
-d "name=Hero User&email=hero@example.com&age=30"

*/                              