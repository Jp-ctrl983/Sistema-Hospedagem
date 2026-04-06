<?php

use Joaopedro\SistemaHospedagem\db\ConectionBanco;
use Joaopedro\SistemaHospedagem\Model\Hospede;
use Joaopedro\SistemaHospedagem\Repository\HospedesRepository;

require __DIR__ . '/../vendor/autoload.php';

$pdo = ConectionBanco::db_conection();

$hospedes = new Hospede(
    "",
    "351.480.500-80",
    "(79) 2739-8177",
    "1",
    "2025-10-12",
    "2025-10-20",
    "3",
    "1568.54",
    2,
    11
);


// var_dump($hospedes);

$hospedesRepository = new HospedesRepository($pdo);
$arr = $hospedesRepository->procuraHospede(4);

echo $arr->getDataEntrada() . PHP_EOL;


