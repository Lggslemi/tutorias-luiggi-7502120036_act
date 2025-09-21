<?php
namespace App\Application\Tutorias\Command;

class CreateTutoriaCommand {
    public array $data;
    public function __construct(array $data) { $this->data = $data; }
}
