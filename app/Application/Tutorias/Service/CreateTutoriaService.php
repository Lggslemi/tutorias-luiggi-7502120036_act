<?php
namespace App\Application\Tutorias\Service;

use App\Application\Tutorias\Port\In\CreateTutoriaUseCase;
use App\Application\Tutorias\Command\CreateTutoriaCommand;
use App\Application\Tutorias\Port\Out\TutoriaRepositoryPort;
use App\Domain\Tutorias\Entity\Tutoria;
use App\Domain\Tutorias\ValueObject\TutoriaId;
use App\Domain\Tutorias\ValueObject\Fecha;
use App\Domain\Tutorias\ValueObject\Hora;

class CreateTutoriaService implements CreateTutoriaUseCase {
    private TutoriaRepositoryPort $repo;

    public function __construct(TutoriaRepositoryPort $repo) {
        $this->repo = $repo;
    }

    public function handle(CreateTutoriaCommand $command): string {
        $d = $command->data;
        $id = TutoriaId::generate();
        $fecha = new Fecha($d['fecha']);
        $fechaProgramada = $d['fecha_programada'] ?? null;
        $fechaProgramadaVO = $fechaProgramada ? new Fecha($fechaProgramada) : null;
        $horaInicio = new Hora($d['hora_inicio']);
        $horaFin = new Hora($d['hora_fin']);

        $t = new Tutoria(
            $id,
            $fecha,
            $fechaProgramadaVO,
            $horaInicio,
            $horaFin,
            $d['docente_id'],
            $d['estudiante_id'] ?? null,
            $d['universidad'] ?? null,
            $d['carrera'] ?? null,
            $d['asignatura'] ?? null,
            $d['tematica'] ?? null,
            $d['compromisos'] ?? null,
            isset($d['es_grupal']) ? (bool)$d['es_grupal'] : false,
            $d['lugar'] ?? null
        );

        $this->repo->save($t);
        return $id->value();
    }
}
