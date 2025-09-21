<?php
namespace App\Domain\Tutorias\ValueObject;

class Hora {
    private string $value;
    public function __construct(string $value) {
        $d = \DateTime::createFromFormat('H:i:s', $value);
        if (!$d) {
            $d = \DateTime::createFromFormat('H:i', $value);
            if (!$d) throw new \InvalidArgumentException('Hora inválida, formato HH:MM o HH:MM:SS');
            $value = $d->format('H:i:00');
        }
        $this->value = (new \DateTime($value))->format('H:i:s');
    }
    public function value(): string { return $this->value; }
}
