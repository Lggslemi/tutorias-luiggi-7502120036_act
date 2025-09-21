<?php
namespace App\Application\Users\Service;

use App\Application\Users\Port\In\CreateUserUseCase;
use App\Application\Users\Command\CreateUserCommand;
use App\Application\Users\Port\Out\UserRepositoryPort;
use App\Application\Users\Port\Out\UnitOfWorkPort;
use App\Application\Users\Port\Out\PasswordHasherPort;
use App\Domain\Users\Entity\User;
use App\Domain\Users\ValueObject\Email;
use App\Domain\Users\ValueObject\PasswordHash;
use App\Domain\Users\ValueObject\UserId;

class CreateUserService implements CreateUserUseCase {
    private UserRepositoryPort $repo;
    private UnitOfWorkPort $uow;
    private PasswordHasherPort $hasher;

    public function __construct(UserRepositoryPort $repo, UnitOfWorkPort $uow, PasswordHasherPort $hasher) {
        $this->repo = $repo; $this->uow = $uow; $this->hasher = $hasher;
    }

    public function handle(CreateUserCommand $command): string {
        $this->uow->begin();
        try {
            $pwHash = new PasswordHash($this->hasher->hash($command->password));
            $user = new User(UserId::generate(), $command->name, new Email($command->email), $pwHash);
            $this->repo->save($user);
            $this->uow->commit();
            return $user->id()->value();
        } catch (\Throwable $e) {
            $this->uow->rollback();
            throw $e;
        }
    }
}
