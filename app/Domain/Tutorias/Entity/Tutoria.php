<?php
namespace App\Domain\Tutorias\Entity;

use App\Domain\Tutorias\ValueObject\TutoriaId;
use App\Domain\Tutorias\ValueObject\Fecha;
use App\Domain\Tutorias\ValueObject\Hora;

class Tutoria {
    private TutoriaId $id;
    private Fecha $fecha;
    private ?Fecha $fechaProgramada;
    private Hora $horaInicio;
    private Hora $horaFin;
    private string $docenteId;
    private ?string $estudianteId;
    private ?string $universidad;
    private ?string $carrera;
    private ?string $asignatura;
    private ?string $tematica;
    private ?string $compromisos;
    private bool $esGrupal;
    private ?string $lugar;
    private string $createdAt;
    private string $updatedAt;

    public function __construct(
        TutoriaId $id,
        Fecha $fecha,
        ?Fecha $fechaProgramada,
        Hora $horaInicio,
        Hora $horaFin,
        string $docenteId,
        ?string $estudianteId,
        ?string $universidad,
        ?string $carrera,
        ?string $asignatura,
        ?string $tematica,
        ?string $compromisos,
        bool $esGrupal = false,
        ?string $lugar = null,
        ?string $createdAt = null,
        ?string $updatedAt = null
    ) {
        $this->id = $id;
        $this->fecha = $fecha;
        $this->fechaProgramada = $fechaProgramada;
        $this->horaInicio = $horaInicio;
        $this->horaFin = $horaFin;
        $this->docenteId = $docenteId;
        $this->estudianteId = $estudianteId;
        $this->universidad = $universidad;
        $this->carrera = $carrera;
        $this->asignatura = $asignatura;
        $this->tematica = $tematica;
        $this->compromisos = $compromisos;
        $this->esGrupal = $esGrupal;
        $this->lugar = $lugar;
        $this->createdAt = $createdAt ?? date('Y-m-d H:i:s');
        $this->updatedAt = $updatedAt ?? date('Y-m-d H:i:s');
    }

    // -----------
    public function id(): TutoriaId { return $this->id; }
    public function fecha(): Fecha { return $this->fecha; }
    public function fechaProgramada(): ?Fecha { return $this->fechaProgramada; }
    public function horaInicio(): Hora { return $this->horaInicio; }
    public function horaFin(): Hora { return $this->horaFin; }
    public function docenteId(): string { return $this->docenteId; }
    public function estudianteId(): ?string { return $this->estudianteId; }
    public function universidad(): ?string { return $this->universidad; }
    public function carrera(): ?string { return $this->carrera; }
    public function asignatura(): ?string { return $this->asignatura; }
    public function tematica(): ?string { return $this->tematica; }
    public function compromisos(): ?string { return $this->compromisos; }
    public function esGrupal(): bool { return $this->esGrupal; }
    public function lugar(): ?string { return $this->lugar; }

    public function updateDetails(array $data): void {
        if (isset($data['fecha'])) $this->fecha = new Fecha($data['fecha']);
        if (isset($data['fecha_programada'])) $this->fechaProgramada = $data['fecha_programada'] ? new Fecha($data['fecha_programada']) : null;
        if (isset($data['hora_inicio'])) $this->horaInicio = new Hora($data['hora_inicio']);
        if (isset($data['hora_fin'])) $this->horaFin = new Hora($data['hora_fin']);
        if (isset($data['universidad'])) $this->universidad = $data['universidad'];
        if (isset($data['carrera'])) $this->carrera = $data['carrera'];
        if (isset($data['asignatura'])) $this->asignatura = $data['asignatura'];
        if (isset($data['tematica'])) $this->tematica = $data['tematica'];
        if (isset($data['compromisos'])) $this->compromisos = $data['compromisos'];
        if (isset($data['es_grupal'])) $this->esGrupal = (bool)$data['es_grupal'];
        if (isset($data['lugar'])) $this->lugar = $data['lugar'];
        $this->updatedAt = date('Y-m-d H:i:s');
    }
}
