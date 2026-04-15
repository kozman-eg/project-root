<?php

declare(strict_types=1);

namespace App\Core;

use Psr\Container\ContainerInterface;
use ReflectionClass;
use Exception;
use App\Exceptions\NotFoundException;

class Container implements ContainerInterface
{
    private array $instances = [];
    private array $definitions = [];

    public function set(string $id, mixed $concrete): void
    {
        $this->definitions[$id] = $concrete;
    }

    public function get(string $id): mixed
    {
        // 1. إذا كانت النسخة موجودة مسبقاً (Singleton)  callHandler
        if (isset($this->instances[$id])) {
            return $this->instances[$id];
        }

        // 2. إذا كان هناك تعريف يدوي (Closure)
        if (isset($this->definitions[$id])) {
            $concrete = $this->definitions[$id];
            $object = ($concrete instanceof \Closure) ? $concrete($this) : $concrete;
        } else {
            // 3. الربط التلقائي باستخدام Reflection
            $object = $this->resolve($id);
        }

        $this->instances[$id] = $object;
        return $object;
    }

    public function has(string $id): bool
    {
        return isset($this->definitions[$id]) || class_exists($id);
    }

    private function resolve(string $id)
    {


        if (!class_exists($id)) {
            throw new NotFoundException("Service or Class {$id} not found.");
        }
       

        $reflection = new ReflectionClass($id);

        if (!$reflection->isInstantiable()) {
            throw new Exception("Class {$id} cannot be instantiated.");
        }

        $constructor = $reflection->getConstructor();

        // إذا لم يوجد Constructor، ننشئ الكلاس مباشرة
        if (!$constructor) {
            return new $id();
        }

        // حل التبعيات (Dependencies) من خلال الـ Constructor
        $parameters = $constructor->getParameters();
        $dependencies = [];

        foreach ($parameters as $parameter) {
            $type = $parameter->getType();
            if (!$type || $type->isBuiltin()) {
                throw new Exception("Cannot resolve param '{$parameter->getName()}' in {$id}");
            }
            $dependencies[] = $this->get($type->getName());
        }

        return $reflection->newInstanceArgs($dependencies);
    }
}
