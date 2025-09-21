<?php
namespace App\Infrastructure\Adapters\Database\Repository;

use App\Application\Tutorias\Port\Out\TutoriaRepositoryPort;
use App\Domain\Tutorias\Entity\Tutoria;
use App\Domain\Tutorias\ValueObject\TutoriaId;
use App\Domain\Tutorias\ValueObject\Fecha;
use App\Domain\Tutorias\ValueObject\Hora;
use PDO;

class PDOTutoriaRepositoryAdapter implements TutoriaRepositoryPort {
    private PDO $pdo;
    public function __construct(PDO $pdo) { $this->pdo = $pdo; }

    public function save(Tutoria $tutoria): void {
        $stmt = $this->pdo->prepare('INSERT INTO tutorias (id, fecha, fecha_programada, hora_inicio, hora_fin, docente_id, estudiante_id, universidad, carrera, asignatura, tematica, compromisos, es_grupal, lugar, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $tutoria->id()->value(),
            $tutoria->fecha()->value(),
            $tutoria->fechaProgramada()?->value(),
            $tutoria->horaInicio()->value(),
            $tutoria->horaFin()->value(),
            $tutoria->docenteId(),
            $tutoria->estudianteId(),
            $tutoria->universidad(),
            $tutoria->carrera(),
            $tutoria->asignatura(),
            $tutoria->tematica(),
            $tutoria->compromisos(),
            $tutoria->esGrupal() ? 1 : 0,
            $tutoria->lugar(),
            date('Y-m-d H:i:s'),
            date('Y-m-d H:i:s')
        ]);
    }

    public function findById(string $id): ?Tutoria {
        $stmt = $this->pdo->prepare('SELECT * FROM tutorias WHERE id = ?');
        $stmt->execute([$id]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$r) return null;
        return $this->mapRowToEntity($r);
    }

    public function update(Tutoria $tutoria): void {
        $stmt = $this->pdo->prepare('UPDATE tutorias SET fecha=?, fecha_programada=?, hora_inicio=?, hora_fin=?, docente_id=?, estudiante_id=?, universidad=?, carrera=?, asignatura=?, tematica=?, compromisos=?, es_grupal=?, lugar=?, updated_at=NOW() WHERE id=?');
        $stmt->execute([
            $tutoria->fecha()->value(),
            $tutoria->fechaProgramada()?->value(),
            $tutoria->horaInicio()->value(),
            $tutoria->horaFin()->value(),
            $tutoria->docenteId(),
            $tutoria->estudianteId(),
            $tutoria->universidad(),
            $tutoria->carrera(),
            $tutoria->asignatura(),
            $tutoria->tematica(),
            $tutoria->compromisos(),
            $tutoria->esGrupal() ? 1 : 0,
            $tutoria->lugar(),
            $tutoria->id()->value()
        ]);
    }

    public function delete(string $id): void {
        $stmt = $this->pdo->prepare('DELETE FROM tutorias WHERE id=?');
        $stmt->execute([$id]);
    }

    public function list(int $limit = 100, int $offset = 0): array {
        $stmt = $this->pdo->prepare('SELECT * FROM tutorias ORDER BY created_at DESC LIMIT ? OFFSET ?');
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $out = [];
        foreach ($rows as $r) $out[] = $this->mapRowToEntity($r);
        return $out;
    }

    private function mapRowToEntity(array $r): Tutoria {
        return new Tutoria(
            new TutoriaId($r['id']),
            new Fecha($r['fecha']),
            $r['fecha_programada'] ? new Fecha($r['fecha_programada']) : null,
            new Hora($r['hora_inicio']),
            new Hora($r['hora_fin']),
            $r['docente_id'],
            $r['estudiante_id'] ?? null,
            $r['universidad'] ?? null,
            $r['carrera'] ?? null,
            $r['asignatura'] ?? null,
            $r['tematica'] ?? null,
            $r['compromisos'] ?? null,
            (bool)$r['es_grupal'],
            $r['lugar'] ?? null,
            $r['created_at'] ?? null,
            $r['updated_at'] ?? null
        );
    }
}
