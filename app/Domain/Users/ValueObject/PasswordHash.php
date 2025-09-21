<?php
namespace App\Domain\Users\ValueObject;

class PasswordHash {
    private string $value;
    public function __construct(string $hash) { $this->value = $hash; }
    public function value(): string { return $this->value; }
}
