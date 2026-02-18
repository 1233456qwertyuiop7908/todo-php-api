<?php

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Task.php';
require_once __DIR__ . '/../src/TaskController.php';

$router = new Router();
$controller = new TaskController();

$router->addRoute('GET', '/tasks', [$controller, 'getAllTasks']);
$router->addRoute('GET', '/tasks/{id}', [$controller, 'getTask']);
$router->addRoute('POST', '/tasks', [$controller, 'createTask']);
$router->addRoute('PUT', '/tasks/{id}', [$controller, 'updateTask']);
$router->addRoute('DELETE', '/tasks/{id}', [$controller, 'deleteTask']);

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$router->dispatch($method, $uri);
