<?php
namespace App\Application\Users\Service;

use App\Application\Users\Port\Out\UserRepositoryPort;
use App\Application\Users\Port\Out\PasswordHasherPort;
use PDO;

class ResetPasswordService {
    private PDO $pdo;
    private UserRepositoryPort $repo;
    private PasswordHasherPort $hasher;

    public function __construct(PDO $pdo, UserRepositoryPort $repo, PasswordHasherPort $hasher) {
        $this->pdo = $pdo; $this->repo = $repo; $this->hasher = $hasher;
    }

    public function requestReset(string $email): string {
        $user = $this->repo->findByEmail($email);
        if (!$user) throw new \InvalidArgumentException('Usuario no encontrado');
        $token = bin2hex(random_bytes(16));
        $expires = (new \DateTime('+1 hour'))->format('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)');
        $stmt->execute([$user->id()->value(), $token, $expires]);
        return $token;
    }

    public function reset(string $token, string $newPassword): bool {
        $stmt = $this->pdo->prepare('SELECT * FROM password_resets WHERE token = ? AND expires_at >= NOW()');
        $stmt->execute([$token]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return false;
        $userId = $row['user_id'];
        $user = $this->repo->findById($userId);
        if (!$user) return false;
        $user->changePassword(new \App\Domain\Users\ValueObject\PasswordHash($this->hasher->hash($newPassword)));
        $this->repo->update($user);
        $stmt = $this->pdo->prepare('DELETE FROM password_resets WHERE id = ?');
        $stmt->execute([$row['id']]);
        return true;
    }
}
