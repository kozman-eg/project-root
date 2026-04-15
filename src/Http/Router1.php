

declare(strict_types=1);

namespace App\Http;

use App\Http\Request;
use App\Http\Response;

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $handler): void
    {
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


    public function dispatch(Request $request): Response
    {
        $method = $request->getMethod();
        $uri = $request->getUri();

        foreach ($this->routes[$method] ?? [] as $pattern => $handler) {

            // تحويل /users/{id} → regex
            $regex = preg_replace(
                '#\{([\w]+)\}#',
                '(?P<$1>\d+)',
                $pattern
            );

            if (preg_match("#^{$regex}$#", $uri, $matches)) {

                // استخراج الـ params المسماة فقط
                $params = array_filter(
                    $matches,
                    'is_string',
                    ARRAY_FILTER_USE_KEY
                );

                return $this->callHandler($handler, $request, $params);
            }
        }

        return (new Response())
            ->withStatus(404)
            ->write('404 Not Found');
    }
    // داخل ملف src/Http/Router.php

private function callHandler(
    callable|array $handler,
    Request $request,
    array $params
): Response {
    if (is_array($handler) && count($handler) === 2) {
        [$controllerClass, $method] = $handler;

        /** * الإصلاح الأساسي:
         * بدلاً من $controller = new $controllerClass();
         * سنحتاج للوصول للـ Container. 
         * بما أن الـ Router يتم استدعاؤه من الـ Application، 
         * يمكننا تمرير الـ Container للدالة أو حقنه في الـ Router.
         */
         
        // لنفترض أننا سنمرر الـ Container عبر الـ Application (الحل الأسرع حالياً)
        // أو الأفضل: جعل الـ Application هو المسؤول عن الربط.
        
        // مؤقتاً لضمان عمل الكود مع هيكليتك الحالية، سنعدل الـ callHandler 
        // لتقبل بارامتر رابع هو الـ Container.
    }
}
/*
    private function callHandler(
        callable|array $handler,
        Request $request,
        array $params
    ): Response {
        if (is_array($handler) && count($handler) === 2) {

            [$controllerClass, $method] = $handler;

            // ⚠️ هنا لاحقًا سنستبدل new بـ Container
            $controller = new $controllerClass();

            return $controller->$method(
                $request,
                ...array_values($params)
            );
        }

        return $handler($request);
    }*/
}
