<?php

declare(strict_types=1);

namespace App\Http;

/**
 * Class Response
 *
 * يمثل استجابة التطبيق (PSR-7 أساسي)
 */
class Response
{
    private int $statusCode = 200;
    private array $headers = [];
    private string $body = '';

    public function withStatus(int $code): self
    {
        $new = clone $this;
        $new->statusCode = $code;
        return $new;
    }

    public function withHeader(string $name, string $value): self
    {
        $new = clone $this;
        $new->headers[$name] = $value;
        return $new;
    }

    public function write(string $content): self
    {
        $new = clone $this;
        $new->body .= $content;
        return $new;
    }

    public function send(): void
    {
        http_response_code($this->statusCode);
        foreach ($this->headers as $name => $value) {
            header("{$name}: {$value}");
        }
        echo $this->body;
    }
    // داخل كلاس Response

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function json(array $data, int $status = null): self
{
    if ($status !== null) {
        $this->statusCode = $status;
    }

    $this->headers['Content-Type'] = 'application/json';

    $this->body = json_encode($data, JSON_UNESCAPED_UNICODE);

    return $this;
}

}
