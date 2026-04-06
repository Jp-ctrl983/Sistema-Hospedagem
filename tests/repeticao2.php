<?php

use Joaopedro\SistemaHospedagem\Model\Hospede;
use Nyholm\Psr7\Response;

$query = $request->getQueryParams();
$body = $request->getParsedBody();

$id = filter_var($query['id'], FILTER_VALIDATE_INT);

$nome = $body['nome'];
$cpf = $body['cpf'];
$telefone = $body['telefone'];
$entrada = $body['entrada'];
$saida = $body['saida'];
$quarto = $body['quarto'];
$pessoas = $body['pessoas'];
$valor = $body['valor'];

if (empty($nome) || empty($cpf) || empty($telefone) || empty($entrada) || empty($saida) || empty($quarto) || empty($pessoas) || empty($valor)) {
    return new Response(302, [
        'Location' => '/'
    ]);
}

$id_session = $_SESSION['id'];

try {
    $hospedes = new Hospede(
        $nome,
        $cpf,
        $telefone,
        (string)$quarto,
        $entrada,
        $saida,
        $pessoas,
        $valor,
        (int)$id_session,
        (int)$id
    );
} catch (\RuntimeException $err) {
    return new Response(302, [
        'Location' => '/'
    ]);
}
