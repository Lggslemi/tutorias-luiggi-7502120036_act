<?php
namespace App\Infrastructure\Security\Jwt;

use App\Domain\Users\Entity\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtTokenGenerator {
    private string $secret;
    private string $algo;
    public function __construct(string $secret, string $algo = 'HS256') { $this->secret = $secret; $this->algo = $algo; }

    public function generate(User $user): string {
        $payload = [
            'sub' => $user->id()->value(),
            'name' => $user->name(),
            'email' => $user->email()->value(),
            'iat' => time(),
            'exp' => time() + 3600
        ];
        return JWT::encode($payload, $this->secret, $this->algo);
    }

    public function validate(string $token): ?array {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algo));
            return (array)$decoded;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
