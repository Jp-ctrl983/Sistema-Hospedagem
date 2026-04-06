<?php

use Joaopedro\SistemaHospedagem\Model\Hospede;
use Nyholm\Psr7\Response;

$body = $request->getParsedBody();

$nome = $body['nome'];
$cpf = $body['cpf'];
$telefone = $body['telefone'];
$entrada = $body['entrada'];
$saida = $body['saida'];
$quarto = filter_var($body['quarto'], FILTER_VALIDATE_INT);
$pessoas = $body['pessoas'];
$valor = $body['valor'];

if (empty($nome) || empty($cpf) || empty($telefone) || empty($entrada) || empty($saida) || empty($quarto) || empty($pessoas) || empty($valor)) {
    return new Response(302, [
        'Location' => '/'
    ]);
}

$id = $_SESSION['id'];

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
        (int)$id,
        null
    );
} catch (\RuntimeException $err) {
    return new Response(302, [
        'Location' => '/'
    ]);
}
