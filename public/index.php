<?php
// Mostrar errores solo si estás en desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Encabezado JSON
header('Content-Type: application/json');

// Bootstrap y contenedores
$container = require __DIR__ . '/../bootstrap.php';

// Providers
$usersProvider = new App\Infrastructure\Providers\UsersServiceProvider($container);
$usersServices = $usersProvider->register();

$tutoriasProvider = new App\Infrastructure\Providers\TutoriasServiceProvider($container);
$tutoriasServices = $tutoriasProvider->register();

// Controllers
$usersController = $usersServices['users_controller'];
$tutoriaController = $tutoriasServices['tutoria_controller'];

// URI y método
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// --- RUTAS (prefijo /api para servidor embebido) ---

// Users
if ($uri === '/api/users' && $method === 'POST') { $usersController->create(); exit; }
if ($uri === '/api/users' && $method === 'GET') { $usersController->list(); exit; }
if (preg_match('#^/api/users/([0-9a-fA-F]+)$#', $uri, $m) && $method === 'GET') { $usersController->get($m[1]); exit; }
if (preg_match('#^/api/users/([0-9a-fA-F]+)$#', $uri, $m) && $method === 'PUT') { $usersController->update($m[1]); exit; }
if (preg_match('#^/api/users/([0-9a-fA-F]+)$#', $uri, $m) && $method === 'DELETE') { $usersController->delete($m[1]); exit; }

if ($uri === '/api/login' && $method === 'POST') { $usersController->login(); exit; }
if ($uri === '/api/logout' && $method === 'POST') { $usersController->logout(); exit; }
if ($uri === '/api/password-reset' && $method === 'POST') { $usersController->requestPasswordReset(); exit; }
if ($uri === '/api/password-reset/confirm' && $method === 'POST') { $usersController->resetPassword(); exit; }

// Tutorias
if ($uri === '/api/tutorias' && $method === 'POST') { $tutoriaController->create(); exit; }
if ($uri === '/api/tutorias' && $method === 'GET') { $tutoriaController->list(); exit; }
if (preg_match('#^/api/tutorias/([0-9a-fA-F]+)$#', $uri, $m) && $method === 'GET') { $tutoriaController->get($m[1]); exit; }
if (preg_match('#^/api/tutorias/([0-9a-fA-F]+)$#', $uri, $m) && $method === 'PUT') { $tutoriaController->update($m[1]); exit; }
if (preg_match('#^/api/tutorias/([0-9a-fA-F]+)$#', $uri, $m) && $method === 'DELETE') { $tutoriaController->delete($m[1]); exit; }

// Ruta no encontrada
http_response_code(404);
echo json_encode(['error' => 'Route not found']);
