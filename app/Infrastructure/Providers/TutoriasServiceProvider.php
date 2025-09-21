<?php
namespace App\Infrastructure\Providers;

use App\Infrastructure\Adapters\Database\Repository\PDOTutoriaRepositoryAdapter;
use App\Application\Tutorias\Service\CreateTutoriaService;
use App\Infrastructure\Entrypoint\Rest\Controller\TutoriaController;

class TutoriasServiceProvider {
    private array $container;
    public function __construct(array $container) { $this->container = $container; }

    public function register(): array {
        $pdo = $this->container['pdo'];

        $tutoriaRepo = new PDOTutoriaRepositoryAdapter($pdo);
        $createService = new CreateTutoriaService($tutoriaRepo);

        $controller = new TutoriaController([
            'create_tutoria_service' => $createService,
            'tutoria_repository' => $tutoriaRepo
        ]);

        return [
            'create_tutoria_service' => $createService,
            'tutoria_repository' => $tutoriaRepo,
            'tutoria_controller' => $controller
        ];
    }
}
