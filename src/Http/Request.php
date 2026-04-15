<?php

declare(strict_types=1);

namespace App\Http;

/**
 * Class Request
 *
 * يمثل طلب العميل (PSR-7 أساسي)
 */
class Request
{
    private string $method;
    private string $uri;
    private array $queryParams;
    private array $postParams;
    private array $headers;
    private array $server;

    public function __construct()
    {
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $this->uri = $_SERVER['REQUEST_URI'] ?? '/';
        $this->queryParams = ['name' => $_GET['name'] ?? 'Guest'];
        $this->postParams = $_POST;
        $this->headers = $this->parseHeaders();
        $this->server = $_SERVER;
    }


    public function fromGlobals(): string
    {
        return $this->method;
    }


    public function getMethod(): string
    {
        return $this->method;
    }

    public function getUri1(): string
    {
        return parse_url($this->uri, PHP_URL_PATH);
    }

    public function getUri(): string
    {
        $uri = $this->uri;
        $scriptName = dirname($_SERVER['SCRIPT_NAME']); // سيجلب /MVC/project-root/public

        // قص الجزء الخاص بالمجلدات الفرعية من الرابط
        if (str_starts_with($uri, $scriptName)) {
            $uri = substr($uri, strlen($scriptName));
        }

        return '/' . trim(parse_url($uri, PHP_URL_PATH), '/');
    }
    public function getQueryParams(): array
    {
        return $this->queryParams;
    }

    public function getPostParams(): array
    {
        return $this->postParams;
    }

    private function parseHeaders(): array
    {
        $headers = [];

        foreach ($_SERVER as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name = str_replace('_', '-', substr($key, 5));
                $headers[$name] = $value;
            }
        }

        return $headers;
    }




    public function getServer(string $name, mixed $default = null): mixed
    {
        return $this->server[$name] ?? $default;
    }
    public function getHeader(string $name): ?string
{
    // في PHP، الـ Headers يتم تخزينها في $_SERVER وتكون مسبوقة بـ HTTP_
    $name = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
    return $_SERVER[$name] ?? null;
}
}
