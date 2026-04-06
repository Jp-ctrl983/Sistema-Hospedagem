<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Service;

use RuntimeException;

class FormatterService
{
    public static function fortmatterDate(string $data_entrada, string $data_saida): void
    {
        $data_entradaCorrigir = explode('-', $data_entrada);
        $ano = $data_entradaCorrigir[0];
        $mes = $data_entradaCorrigir[1];
        $dia = $data_entradaCorrigir[2];
        $checkDataEntrada = checkdate((int)$mes, (int)$dia, (int)$ano);

        $data_sairCorrigir = explode('-', $data_saida);
        $ano = $data_sairCorrigir[0];
        $mes = $data_sairCorrigir[1];
        $dia = $data_sairCorrigir[2];
        $checkDataSaida = checkdate((int)$mes, (int)$dia, (int)$ano);

        if (!$checkDataEntrada || !$checkDataSaida) {
            throw new RuntimeException("Datas [ERRO] saida");
        }
    }

    public static function formatarTelefone(string $telefone): string
    {
        $telefone = preg_replace('/\D/', '', $telefone);

        if (strlen($telefone) === 11) {
            return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $telefone);
        }

        if (strlen($telefone) === 10) {
            return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $telefone);
        }

        return $telefone;
    }

    public static function cpfFormate(string $cpf): string
    {
        $cpf = preg_replace('/\D/', '', $cpf);

        if (strlen($cpf) !== 11) {
            return $cpf;
        }

        return preg_replace(
            '/(\d{3})(\d{3})(\d{3})(\d{2})/',
            '$1.$2.$3-$4',
            $cpf
        );
    }
}