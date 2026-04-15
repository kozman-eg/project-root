<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

class User
{
    private ?int $id;
    private string $name;
    private string $email;
    private int $age;

    public function __construct(string $name, int $age, string $email, ?int $id = null)
    {
        $this->setName($name);
        $this->setAge($age);
        $this->setEmail($email);
        $this->id = $id;
    }

    // Getters
    public function id(): ?int
    {
        return $this->id;
    }

    public function age(): int
    {
        return $this->age;
    }

    public function name(): string
    {
        return $this->name;
    }

    public function email(): string
    {
        return $this->email;
    }

    /**
     * تحويل البيانات إلى مصفوفة (مفيد جداً عند إرسال JSON)
     */
    public function toArray(): array
    {
        return [
            'id'    => $this->id,
            'name'  => $this->name,
            'email' => $this->email,
            'age'   => $this->age,
        ];
    }

    public function rename(string $name): void
    {
        $this->setName($name);
    }

    public function changeEmail(string $email): void
    {
        $this->setEmail($email);
    }

    private function setName(string $name): void
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Name cannot be empty');
        }
        $this->name = $name;
    }
    private function setAge(int $age): void
    {
        if ($age < 0) {
            throw new InvalidArgumentException('Age cannot be negative');
        }
        $this->age = $age;
    }

    private function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email address');
        }
        $this->email = $email;
    }
}
