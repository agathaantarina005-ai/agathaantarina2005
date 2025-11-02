<?php
use src\Router;
use src\Controllers\UserController;

require __DIR__ . '/../src/Router.php';
require __DIR__ . '/../src/Controllers/UserController.php';

$router = new Router();
$userController = new UserController();

// Sesuaikan dengan REQUEST_URI debug kamu
$router->add('GET', '/api-php-native/public/api/v1/users', [$userController, 'index']);
$router->add('GET', '/api-php-native/public/api/v1/users/([\d]+)', [$userController, 'show']);

$router->run();
