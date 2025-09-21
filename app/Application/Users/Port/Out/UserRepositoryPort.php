<?php
namespace App\Application\Users\Port\Out;

use App\Domain\Users\Entity\User;

interface UserRepositoryPort {
    public function save(User $user): void;
    public function findById(string $id): ?User;
    public function findByEmail(string $email): ?User;
    public function update(User $user): void;
    public function delete(string $id): void;
    public function list(int $limit = 100, int $offset = 0): array; 
}
