<?php
namespace App\Infrastructure\Adapters\Database\Repository;

use App\Application\Users\Port\Out\UserRepositoryPort;
use App\Domain\Users\Entity\User;
use App\Domain\Users\ValueObject\UserId;
use App\Domain\Users\ValueObject\Email;
use App\Domain\Users\ValueObject\PasswordHash;
use PDO;

class PDOUserRepositoryAdapter implements UserRepositoryPort {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function save(User $user): void {
        $stmt = $this->pdo->prepare('INSERT INTO users (id, name, email, password, role, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$user->id()->value(), $user->name(), $user->email()->value(), $user->password()->value(), 'student', 1, $user->createdAt()]);
    }

    public function findById(string $id): ?User {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        return new User(new UserId($row['id']), $row['name'], new Email($row['email']), new PasswordHash($row['password']), (bool)$row['is_active'], $row['created_at']);
    }

    public function findByEmail(string $email): ?User {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;
        return new User(new UserId($row['id']), $row['name'], new Email($row['email']), new PasswordHash($row['password']), (bool)$row['is_active'], $row['created_at']);
    }

    public function update(User $user): void {
        $stmt = $this->pdo->prepare('UPDATE users SET name = ?, email = ?, password = ?, is_active = ? WHERE id = ?');
        $stmt->execute([$user->name(), $user->email()->value(), $user->password()->value(), $user->isActive() ? 1 : 0, $user->id()->value()]);
    }

    public function delete(string $id): void {
        $stmt = $this->pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function list(int $limit = 100, int $offset = 0): array {
        $stmt = $this->pdo->prepare('SELECT * FROM users LIMIT ? OFFSET ?');
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $out = [];
        foreach ($rows as $r) {
            $out[] = new User(new UserId($r['id']), $r['name'], new Email($r['email']), new PasswordHash($r['password']), (bool)$r['is_active'], $r['created_at']);
        }
        return $out;
    }
}
