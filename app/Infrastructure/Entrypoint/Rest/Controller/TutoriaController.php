<?php
namespace App\Infrastructure\Entrypoint\Rest\Controller;

use App\Application\Tutorias\Command\CreateTutoriaCommand;
use App\Application\Tutorias\Service\CreateTutoriaService;
use App\Application\Tutorias\Port\Out\TutoriaRepositoryPort;
use App\Application\Tutorias\Service\CreateTutoriaService as CTS;

class TutoriaController {
    private CTS $createService;
    private TutoriaRepositoryPort $repo;

    public function __construct(array $services) {
        $this->createService = $services['create_tutoria_service'];
        $this->repo = $services['tutoria_repository'];
    }

    private function getJsonBody(): array {
        $b = file_get_contents('php://input');
        $data = json_decode($b, true);
        return is_array($data) ? $data : [];
    }

    public function create() {
        try {
            $d = $this->getJsonBody();
            $cmd = new CreateTutoriaCommand($d);
            $id = $this->createService->handle($cmd);
            http_response_code(201);
            echo json_encode(['id'=>$id]);
        } catch (\Throwable $e) {
            http_response_code(400);
            echo json_encode(['error'=>$e->getMessage()]);
        }
    }

    public function get($id) {
        $t = $this->repo->findById($id);
        if (!$t) { http_response_code(404); echo json_encode(['error'=>'Tutoria no encontrada']); return; }
        echo json_encode([
            'id'=>$t->id()->value(),
            'fecha'=>$t->fecha()->value(),
            'fecha_programada'=>$t->fechaProgramada()?->value(),
            'hora_inicio'=>$t->horaInicio()->value(),
            'hora_fin'=>$t->horaFin()->value(),
            'docente_id'=>$t->docenteId(),
            'estudiante_id'=>$t->estudianteId(),
            'universidad'=>$t->universidad(),
            'carrera'=>$t->carrera(),
            'asignatura'=>$t->asignatura(),
            'tematica'=>$t->tematica(),
            'compromisos'=>$t->compromisos(),
            'es_grupal'=>$t->esGrupal(),
            'lugar'=>$t->lugar()
        ]);
    }

    public function list() {
        $q = $_GET;
        $limit = isset($q['limit']) ? (int)$q['limit'] : 100;
        $offset = isset($q['offset']) ? (int)$q['offset'] : 0;
        $rows = $this->repo->list($limit,$offset);
        $out = [];
        foreach ($rows as $t) {
            $out[] = [
                'id'=>$t->id()->value(),
                'fecha'=>$t->fecha()->value(),
                'hora_inicio'=>$t->horaInicio()->value(),
                'hora_fin'=>$t->horaFin()->value(),
                'docente_id'=>$t->docenteId(),
                'estudiante_id'=>$t->estudianteId(),
                'es_grupal'=>$t->esGrupal(),
                'lugar'=>$t->lugar()
            ];
        }
        echo json_encode($out);
    }

    public function update($id) {
        try {
            $t = $this->repo->findById($id);
            if (!$t) { http_response_code(404); echo json_encode(['error'=>'Tutoria no encontrada']); return; }
            $data = $this->getJsonBody();
            $t->updateDetails($data);
            $this->repo->update($t);
            echo json_encode(['ok'=>true]);
        } catch (\Throwable $e) {
            http_response_code(400); echo json_encode(['error'=>$e->getMessage()]);
        }
    }

    public function delete($id) {
        $this->repo->delete($id);
        echo json_encode(['ok'=>true]);
    }
}
