<?php
namespace App\Domain\Users\ValueObject;

class UserId {
    private string $value;
    public function __construct(string $value) { $this->value = $value; }
    public function value(): string { return $this->value; }
    public static function generate(): self { return new self(bin2hex(random_bytes(16))); }
}
