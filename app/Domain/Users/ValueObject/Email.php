<?php
namespace App\Domain\Users\ValueObject;

class Email {
    private string $value;
    public function __construct(string $value) {
        $value = trim(strtolower($value));
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Email inválido');
        }
        $this->value = $value;
    }
    public function value(): string { return $this->value; }
}
