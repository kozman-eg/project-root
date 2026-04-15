<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Core\Application;

final class ApplicationTest extends TestCase
{
    public function testApplicationCanBeCreated(): void
    {
        $app = new Application(__DIR__ . '/../');

        $this->assertInstanceOf(Application::class, $app);
        $this->assertNotEmpty($app->basePath());
    }

    public function testConfigCanBeRead(): void
    {
        $app = new Application(__DIR__ . '/../');

        $this->assertSame(
            'Custom PHP Framework',
            $app->config('name')
        );
    }
}
