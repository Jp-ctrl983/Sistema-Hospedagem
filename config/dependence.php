<?php

declare(strict_types=1);

use DI\ContainerBuilder;
use Joaopedro\SistemaHospedagem\Repository\HospedesRepository;
use Joaopedro\SistemaHospedagem\Repository\UsersRepository;
use League\Plates\Engine;

use function DI\create;

$pdo = \Joaopedro\SistemaHospedagem\db\ConectionBanco::db_conection();
$templatePath = __DIR__ . '/../views/';

$builder = new ContainerBuilder();
$builder->addDefinitions([PDO::class => $pdo]);
$builder->addDefinitions([HospedesRepository::class => create(HospedesRepository::class)->constructor($pdo)]);
$builder->addDefinitions([UsersRepository::class => create(UsersRepository::class)->constructor($pdo)]);
$builder->addDefinitions([Engine::class => create(Engine::class)->constructor($templatePath, 'php')]);
$container = $builder->build();

return $container;