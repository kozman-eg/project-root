<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Core\Container;

final class ContainerTest extends TestCase
{
    public function testCanRegisterAndRetrieveService(): void
    {
        $container = new Container();

        $container->set('foo', fn() => 'bar');

        $this->assertTrue($container->has('foo'));
        $this->assertSame('bar', $container->get('foo'));
    }

    public function testThrowsExceptionForUnknownService(): void
    {
        $this->expectException(\Psr\Container\NotFoundExceptionInterface::class);

        $container = new Container();
        $container->get('unknown');
    }
}
