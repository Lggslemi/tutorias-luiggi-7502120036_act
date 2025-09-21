<?php
namespace App\Application\Users\Port\In;

use App\Application\Users\Command\CreateUserCommand;

interface CreateUserUseCase {
    public function handle(CreateUserCommand $command): string; 
}
