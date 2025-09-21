<?php
namespace App\Application\Users\Service;

use App\Application\Users\Port\Out\UserRepositoryPort;
use App\Application\Users\Port\Out\PasswordHasherPort;
use App\Infrastructure\Security\Jwt\JwtTokenGenerator;

class LoginService {
    private UserRepositoryPort $repo;
    private PasswordHasherPort $hasher;
    private JwtTokenGenerator $tokenGen;

    public function __construct(UserRepositoryPort $repo, PasswordHasherPort $hasher, JwtTokenGenerator $tokenGen) {
        $this->repo = $repo; $this->hasher = $hasher; $this->tokenGen = $tokenGen;
    }

    public function authenticate(string $email, string $password): ?string {
        $user = $this->repo->findByEmail($email);
        if (!$user) return null;
        if (!$this->hasher->verify($password, $user->password()->value())) return null;
        return $this->tokenGen->generate($user);
    }
}
