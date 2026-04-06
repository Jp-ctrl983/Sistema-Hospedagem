<?php

declare(strict_types=1);

session_start();
session_regenerate_id();

require __DIR__ . '/../vendor/autoload.php';

$routes = require_once __DIR__ . '/../config/routes.php';
$diContainer = require_once __DIR__ . '/../config/dependence.php';

$pathInfo = $_SERVER['PATH_INFO'] ?? "/";
$requestMethod = $_SERVER['REQUEST_METHOD'];

$isLogin = $pathInfo === "/login";

if (!array_key_exists('id', $_SESSION) && !$isLogin) {
    header("Location: /login");
    return;
}

if (array_key_exists("$requestMethod|$pathInfo", $routes)) {
    $controllerClass = $routes["$requestMethod|$pathInfo"];

    $controller = $diContainer->get($controllerClass);
} else {
    $controller = new Joaopedro\SistemaHospedagem\Controller\ControllerErro();
}

$psr17Factory = new \Nyholm\Psr7\Factory\Psr17Factory();

$creator = new \Nyholm\Psr7Server\ServerRequestCreator(
    $psr17Factory,
    $psr17Factory,
    $psr17Factory,
    $psr17Factory
);

$serverRequest = $creator->fromGlobals();
$response = $controller->handle($serverRequest);

http_response_code($response->getStatusCode());
foreach ($response->getHeaders() as $name => $values) {
    foreach ($values as $value) {
        header(sprintf('%s: %s', $name, $value), false);
    }
}
echo $response->getBody();
