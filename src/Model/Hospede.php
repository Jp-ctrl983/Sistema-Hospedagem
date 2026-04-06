<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Model;

use Joaopedro\SistemaHospedagem\Service\FormatterService;
use RuntimeException;

class Hospede
{
    private string $cpf;
    private string $telefone;
    private string $data_entrada;
    private string $data_saida;

    public function __construct(
        private string $nome,
        string $cpf,
        string $telefone,
        private string $num_quarto,
        string $data_entrada,
        string $data_saida,
        private string $qdt_pessoas,
        private string $valor_pago,
        private int $primeryKey,
        private ?int $id = null,
    ) {
        $this->setCpf($cpf);
        $this->setTelefone($telefone);
        $this->setDatas($data_entrada, $data_saida);
    }

    private function setCpf(string $cpf): void
    {
        if (!preg_match("/^\d{11}$/", $cpf)) {
            throw new RuntimeException("CPF [ERRO]");
        }

        $this->cpf = $cpf;
    }

    private function setTelefone(string $telefone): void
    {
        if (!preg_match("/^\d{10,11}$/", $telefone)) {
            throw new RuntimeException("Telefone [ERRO]");
        }

        $this->telefone = $telefone;
    }

    private function setDatas(string $data_entrada, string $data_saida): void
    {
        if (!preg_match("/^[0-9]{4}\-[0-9]{2}\-[0-9]{2}$/", $data_entrada) || !preg_match("/^[0-9]{4}\-[0-9]{2}\-[0-9]{2}$/", $data_saida)) {
            throw new RuntimeException("Datas [ERRO] Formatacao");
        }

        FormatterService::fortmatterDate($data_entrada, $data_saida);

        $this->data_entrada = $data_entrada;
        $this->data_saida = $data_saida;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function cpfFormat(): string
    {
        return FormatterService::cpfFormate($this->cpf);
    }

    public function getCpf(): string
    {
        return $this->cpf;
    }

    public function telefoneFormat(): string
    {
        return FormatterService::formatarTelefone($this->telefone);
    }

    public function getTelefone(): string
    {
        return $this->telefone;
    }

    public function getNumQuarto(): string
    {
        return $this->num_quarto;
    }

    public function getDataEntrada(): string
    {
        return $this->data_entrada;
    }

    public function getDataSaida(): string
    {
        return $this->data_saida;
    }

    public function getQdtPessoas(): string
    {
        return $this->qdt_pessoas;
    }

    public function getValorPago(): string
    {
        return $this->valor_pago;
    }

    public function getValorFormat(): string
    {
        $valor = (float)$this->valor_pago;

        return "R$ " . number_format($valor, 2, ',', '.');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPrimaryKey(): int
    {
        return $this->primeryKey;
    }
}
