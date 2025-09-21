<?php
namespace App\Domain\Users\Entity;

use App\Domain\Shared\AggregateRoot;
use App\Domain\Users\ValueObject\UserId;
use App\Domain\Users\ValueObject\Email;
use App\Domain\Users\ValueObject\PasswordHash;

class User extends AggregateRoot {
    private UserId $id;
    private string $name;
    private Email $email;
    private PasswordHash $password;
    private bool $isActive;
    private string $createdAt;

    public function __construct(UserId $id, string $name, Email $email, PasswordHash $password, bool $isActive = true, ?string $createdAt = null) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->isActive = $isActive;
        $this->createdAt = $createdAt ?? date('Y-m-d H:i:s');
    }

    public static function register(string $name, Email $email, PasswordHash $password): self {
        return new self(UserId::generate(), $name, $email, $password);
    }

    public function id(): UserId { return $this->id; }
    public function name(): string { return $this->name; }
    public function email(): Email { return $this->email; }
    public function password(): PasswordHash { return $this->password; }
    public function isActive(): bool { return $this->isActive; }

    public function changeName(string $name): void { $this->name = $name; }
    public function changePassword(PasswordHash $pw): void { $this->password = $pw; }
    public function deactivate(): void { $this->isActive = false; }
    public function activate(): void { $this->isActive = true; }

    // <-- getter 
    public function createdAt(): string {
        return $this->createdAt;
    }
}
