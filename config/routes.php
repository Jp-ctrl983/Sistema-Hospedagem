<?php

use Joaopedro\SistemaHospedagem\Controller\ControllerFormLogin;
use Joaopedro\SistemaHospedagem\Controller\ControllerFormUpdate;
use Joaopedro\SistemaHospedagem\Controller\ControllerLogin;
use Joaopedro\SistemaHospedagem\Controller\ControllerLogout;
use Joaopedro\SistemaHospedagem\Controller\ControllerMeioCatastro;
use Joaopedro\SistemaHospedagem\Controller\ControllerRecibo;
use Joaopedro\SistemaHospedagem\Controller\ControllerReciboCliente;
use Joaopedro\SistemaHospedagem\Controller\ControllerRemove;
use Joaopedro\SistemaHospedagem\Controller\ControllerTabela;
use Joaopedro\SistemaHospedagem\Controller\ControllerUpdate;

return [
    'GET|/' => Joaopedro\SistemaHospedagem\Controller\ControllerMeio::class,
    'POST|/' => ControllerMeioCatastro::class,

    'GET|/login' => ControllerLogin::class,
    'POST|/login' => ControllerFormLogin::class,

    'GET|/logout' => ControllerLogout::class,

    'GET|/update' => ControllerFormUpdate::class,
    'POST|/update' => ControllerUpdate::class,

    'GET|/tabela' => ControllerTabela::class,

    'GET|/excluir' => ControllerRemove::class,
    
    'GET|/recibo' => ControllerRecibo::class,
    'GET|/recibo_cliente' => ControllerRecibo::class
];