<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Request;
use App\Http\Response;

class ApiKeyMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response {

     // سنتأكد من وجود مفتاح سري في الطلب
        $apiKey = $request->getHeader('X-API-KEY');

        // إذا لم يكن المفتاح موجوداً أو كان خاطئاً

        if ($apiKey !== 'secret123') {
            return (new Response())
                ->withStatus(401)
                ->json([
                    'status' => 'error',
                    'message' => 'Unauthorized: Missing or Invalid API Key'
                ]);
        }
         // إذا كان المفتاح صحيحاً، مرر الطلب للخطوة التالية
        return $next($request);

        
}

}