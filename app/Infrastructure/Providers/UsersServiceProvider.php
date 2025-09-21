<?php
namespace App\Infrastructure\Providers;

use App\Infrastructure\Adapters\Database\Repository\PDOUserRepositoryAdapter;
use App\Infrastructure\Adapters\UnitOfWork\PDOUnitOfWorkAdapter;
use App\Infrastructure\Adapters\Security\Password\PasswordHasherAdapter;
use App\Application\Users\Service\CreateUserService;
use App\Application\Users\Service\LoginService;
use App\Application\Users\Service\ResetPasswordService;
use App\Infrastructure\Security\Jwt\JwtTokenGenerator;
use App\Infrastructure\Entrypoint\Rest\Controller\UsersController;
use PDO;

class UsersServiceProvider {
    private array $container;
    public function __construct(array $container) { $this->container = $container; }

    public function register(): array {
        $pdo = $this->container['pdo'];
        $config = $this->container['config'];

        $userRepo = new PDOUserRepositoryAdapter($pdo);
        $uow = new PDOUnitOfWorkAdapter($pdo);
        $hasher = new PasswordHasherAdapter();
        $tokenGen = new JwtTokenGenerator($config['app']['jwt_secret']);

        $createService = new CreateUserService($userRepo, $uow, $hasher);
        $loginService = new LoginService($userRepo, $hasher, $tokenGen);
        $resetService = new ResetPasswordService($pdo, $userRepo, $hasher);

        $usersController = new UsersController([
            'create_user_service' => $createService,
            'login_service' => $loginService,
            'reset_service' => $resetService,
            'user_repository' => $userRepo
        ]);

        return [
            'create_user_service' => $createService,
            'login_service' => $loginService,
            'reset_service' => $resetService,
            'user_repository' => $userRepo,
            'users_controller' => $usersController
        ];
    }
}
