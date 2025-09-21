<?php
namespace App\Application\Tutorias\Port\Out;

use App\Domain\Tutorias\Entity\Tutoria;

interface TutoriaRepositoryPort {
    public function save(Tutoria $tutoria): void;
    public function findById(string $id): ?Tutoria;
    public function update(Tutoria $tutoria): void;
    public function delete(string $id): void;
    public function list(int $limit = 100, int $offset = 0): array;
}