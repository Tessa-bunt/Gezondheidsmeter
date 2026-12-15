<?php
session_start();

// Require composer autoloader
require __DIR__ . '/vendor/autoload.php';
use App\Repository\UserRepository;
use App\Service\UserService;
use App\Controller\UserController;

require_once __DIR__ . '/db/db.php';

$userRepository = new UserRepository($pdo);
$userService = new UserService($userRepository);
$userController = new UserController($userService);

$body = $_POST;

if (str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) {
    $jsonBody = json_decode(file_get_contents('php://input'), true);
    $body = is_array($jsonBody) ? $jsonBody : [];
}
// Create Router instance
$router = new \Bramus\Router\Router();

// $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
// $basePath = str_ends_with($scriptName, 'index.php') ? rtrim(dirname($scriptName), '/\\') : '';

// // Tijdelijk: ga vanaf / naar de loginpagina
// $router->get('/', function () use ($basePath) {
//     header('Location: ' . $basePath . '/pages/login.php');
//     exit;
// });

// Define routes
$router->get('/me', fn() => $userController->me());
$router->post('/login', fn() => $userController->login($body));
$router->get('/logout', fn() => $userController->logout($body));
$router->post('/logout', fn() => $userController->logout($body));
// Run it!
$router->run();