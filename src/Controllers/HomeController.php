<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Http\Request;
use App\Http\Response;

class HomeController
{
    public function index(Request $request): Response
    {
       // var_dump($request->getQueryParams());
        // يمكن الوصول للـ GET أو POST من $request
        $name = $request->getQueryParams()['name'] ?? 'Guest';
        return (new Response())->write("Hello, {$name}");
    }
    public function greet(Request $request, string $name): Response
{
    // نرد برسالة JSON تحتوي على الاسم القادم من الرابط
            return (new Response())->write("Hello, {$name}");

    return (new Response())->json([
        'message' => "Hello, " . ucfirst($name),
        'status'  => 'success'
    ]);
}
}
