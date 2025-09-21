<?php
namespace App\Domain\Tutorias\ValueObject;

class Fecha {
    private string $value;
    public function __construct(string $value) {
        $d = \DateTime::createFromFormat('Y-m-d', $value);
        if (!$d || $d->format('Y-m-d') !== $value) throw new \InvalidArgumentException('Fecha inválida, formato YYYY-MM-DD');
        $this->value = $value;
    }
    public function value(): string { return $this->value; }
}
