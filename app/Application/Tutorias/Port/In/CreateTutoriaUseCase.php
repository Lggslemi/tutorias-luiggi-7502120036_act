<?php
namespace App\Application\Tutorias\Port\In;

use App\Application\Tutorias\Command\CreateTutoriaCommand;

interface CreateTutoriaUseCase {
    public function handle(CreateTutoriaCommand $command): string;
}