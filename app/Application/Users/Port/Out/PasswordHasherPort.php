<?php
namespace App\Application\Users\Port\Out;

interface PasswordHasherPort {
    public function hash(string $password): string;
    public function verify(string $password, string $hash): bool;
}
