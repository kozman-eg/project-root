<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Http\Request;
use App\Http\Response;

class ExampleMiddleware implements MiddlewareInterface
{
    public function handle(Request $request, callable $next): Response
    {
        
        // 1. الحصول على الـ Response من الطبقة التالية
    $response = $next($request);
    
    // 2. إضافة الهيدر وإرجاع النسخة الجديدة
    return $response->withHeader('X-Test-Middleware', 'Passed');
    }

}
