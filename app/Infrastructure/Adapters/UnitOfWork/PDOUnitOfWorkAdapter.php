<?php
namespace App\Infrastructure\Adapters\UnitOfWork;

use App\Application\Users\Port\Out\UnitOfWorkPort;
use PDO;

class PDOUnitOfWorkAdapter implements UnitOfWorkPort {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }
    public function begin(): void { $this->pdo->beginTransaction(); }
    public function commit(): void { $this->pdo->commit(); }
    public function rollback(): void { if ($this->pdo->inTransaction()) $this->pdo->rollBack(); }
}
