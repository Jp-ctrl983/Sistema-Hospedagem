<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Joaopedro\SistemaHospedagem\db\ConectionBanco;
use Joaopedro\SistemaHospedagem\Model\User;
use Joaopedro\SistemaHospedagem\Repository\UsersRepository;

$user = new User();

$user->setId(null);
$user->setEmail("joao@gmail.com");
$user->setPass("123456");
$user->setTelefone("(64) 99280-4323");

// var_dump($user);

$pdo = ConectionBanco::db_conection();

$repository = new UsersRepository($pdo);
$arr = $repository->allUsers();

foreach($arr as $item) {
    echo $item->getId() . " ";
}
