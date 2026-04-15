<?php

namespace App\Exceptions;

use App\Http\Response;
use App\Exceptions\HttpException;
use Throwable;

class Handler
{
    public static function handle(Throwable $e): void
    {
        // أضف هذا السطر مؤقتاً لتعرف القاتل الحقيقي!
    //var_dump($e->getMessage(), $e->getFile(), $e->getLine()); die();
        $response = new Response();

        if ($e instanceof ValidationException) {
            $response
                ->json([
                    'status'  => 'error',
                    'message' => 'Validation failed',
                    'errors'  => $e->errors()
                ], 422)
                ->send();
            exit;
        }

        if ($e instanceof HttpException) {
            $response
                ->json([
                    'status'  => 'error',
                    'message' => $e->getMessage()
                ], $e->getCode() ?: 400)
                ->send();
            exit;
        }

        // Default 500
        $response
            ->json([
                'status'  => 'error',
                'message' => 'Server Error'
            ], 500)
            ->send();
        exit;
    }
}
