<?php
namespace App\Infrastructure\Entrypoint\Rest\Controller;

use App\Application\Users\Command\CreateUserCommand;
use App\Application\Users\Service\CreateUserService;
use App\Application\Users\Service\LoginService;
use App\Application\Users\Service\ResetPasswordService;
use App\Application\Users\Port\Out\UserRepositoryPort;
use App\Infrastructure\Adapters\Security\Password\PasswordHasherAdapter;

class UsersController {
    private CreateUserService $createUserService;
    private LoginService $loginService;
    private ResetPasswordService $resetPasswordService;
    private UserRepositoryPort $userRepo;
    private $container;

    public function __construct(array $services) {
        
        $this->createUserService = $services['create_user_service'];
        $this->loginService = $services['login_service'];
        $this->resetPasswordService = $services['reset_service'];
        $this->userRepo = $services['user_repository'];
        $this->container = $services;
    }

    private function getJsonBody(): array {
        $b = file_get_contents('php://input');
        $data = json_decode($b, true);
        return is_array($data) ? $data : [];
    }

    public function create() {
        try {
            $d = $this->getJsonBody();
            $cmd = new CreateUserCommand($d['name'] ?? '', $d['email'] ?? '', $d['password'] ?? '');
            $id = $this->createUserService->handle($cmd);
            http_response_code(201);
            echo json_encode(['id'=>$id]);
        } catch (\Throwable $e) {
            http_response_code(400); echo json_encode(['error'=>$e->getMessage()]);
        }
    }

    public function get(string $id) {
        $user = $this->userRepo->findById($id);
        if (!$user) { http_response_code(404); echo json_encode(['error'=>'Usuario no encontrado']); return; }
        echo json_encode(['id'=>$user->id()->value(),'name'=>$user->name(),'email'=>$user->email()->value()]);
    }

    public function list() {
        $users = $this->userRepo->list(100,0);
        $out = array_map(function($u){ return ['id'=>$u->id()->value(),'name'=>$u->name(),'email'=>$u->email()->value()]; }, $users);
        echo json_encode($out);
    }

    public function update(string $id) {
        $d = $this->getJsonBody();
        $user = $this->userRepo->findById($id);
        if (!$user) { http_response_code(404); echo json_encode(['error'=>'Usuario no encontrado']); return; }
        if (!empty($d['name'])) $user->changeName($d['name']);
        if (!empty($d['password'])) $user->changePassword(new \App\Domain\Users\ValueObject\PasswordHash((new PasswordHasherAdapter())->hash($d['password'])));
        $this->userRepo->update($user);
        echo json_encode(['ok'=>true]);
    }

    public function delete(string $id) {
        $this->userRepo->delete($id);
        echo json_encode(['ok'=>true]);
    }

    public function login() {
        $d = $this->getJsonBody();
        $token = $this->loginService->authenticate($d['email'] ?? '', $d['password'] ?? '');
        if (!$token) { http_response_code(401); echo json_encode(['error'=>'Credenciales inválidas']); return; }
        echo json_encode(['token'=>$token]);
    }

    public function logout() {
        
        echo json_encode(['ok'=>true]);
    }

    public function requestPasswordReset() {
        $d = $this->getJsonBody();
        try {
            $token = $this->resetPasswordService->requestReset($d['email'] ?? '');
            echo json_encode(['token'=>$token]);
        } catch (\Throwable $e) {
            http_response_code(400); echo json_encode(['error'=>$e->getMessage()]);
        }
    }

    public function resetPassword() {
        $d = $this->getJsonBody();
        $ok = $this->resetPasswordService->reset($d['token'] ?? '', $d['password'] ?? '');
        if (!$ok) { http_response_code(400); echo json_encode(['error'=>'Token inválido o expirado']); return; }
        echo json_encode(['ok'=>true]);
    }
}
