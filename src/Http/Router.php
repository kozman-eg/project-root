<?php

declare(strict_types=1);

namespace App\Http;

use App\Core\Container;
use App\Http\Request;
use App\Http\Response;

class Router
{
    private array $routes = [];
    private string $basePath = __DIR__ . '/../../';

    public function add(string $method, string $path, callable|array $handler): void
    {
        // تنظيف المسار من الـ slashes الزائدة (مثلاً /users/ تصبح users)
        $path = '/' . trim($path, '/');
        $this->routes[strtoupper($method)][$path] = $handler;
    }

    public function get(string $path, callable|array $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function dispatch(Request $request, Container $container): Response
    {

        $method = $request->getMethod();
        $uri = $request->getUri();
        //$uri = '/' . trim($request->getUri(), '/');


        // أضف هذا السطر مؤقتاً لترى ماذا يقرأ الـ Router فعلياً
       // var_dump($method, $uri, $this->routes);die();


        // فصل الـ Query String عن المسار (مثلاً /users/5?ref=web تصبح /users/5)
        $uri = parse_url($uri, PHP_URL_PATH);

        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {
            // تحويل الـ Placeholders مثل {id} إلى Regex
            $regex = preg_replace('#\{([\w]+)\}#', '(?P<$1>[^/]+)', $pattern);

            if (preg_match("#^{$regex}$#", $uri, $matches)) {
                // استخراج المتغيرات من الرابط (مثل id => 5)
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                return $this->callHandler($handler, $request, $params, $container);
            }
        }

        return (new Response())->withStatus(404)->write('404 Not Found');
    }

    private function callHandler(
        callable|array $handler,
        Request $request,
        array $params,
        Container $container
    ): Response {
        // حالة الـ Controller (Array: [ControllerClass, 'method'])
        if (is_array($handler)) {
            [$controllerClass, $method] = $handler;

            // استخدام الـ Container بدلاً من new لضمان حقن الـ UserRepository
            $controller = $container->get($controllerClass);

            return $controller->$method($request, ...array_values($params));
        }

        // حالة الـ Closure (Anonymous function)
        return $handler($request, ...array_values($params));
    }
}
