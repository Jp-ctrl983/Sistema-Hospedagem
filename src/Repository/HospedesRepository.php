<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Repository;

use Joaopedro\SistemaHospedagem\Model\Hospede;
use PDO;
use PDOException;

class HospedesRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    public function saveHospedes(Hospede $hospede): bool
    {
        if ($hospede->getId() === null) {
            return $this->insert($hospede);
        }

        return $this->update($hospede);
    }

    private function update(Hospede $hospede): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE hospedes SET nome = :nome, cpf = :cpf, telefone = :telefone, num_quarto = :num_quarto, data_entrada = :data_entrada, data_saida = :data_saida, qdt_pessoas = :qdt_pessoas, valor_pago = :valor_pago WHERE id = :id"
        );

        $stmt->bindValue(":id", $hospede->getId(), PDO::PARAM_INT);
        $stmt->bindValue(":nome", $hospede->getNome());
        $stmt->bindValue(":cpf", $hospede->getCpf());
        $stmt->bindValue(":telefone", $hospede->getTelefone());
        $stmt->bindValue(":num_quarto", $hospede->getNumQuarto());
        $stmt->bindValue(":data_entrada", $hospede->getDataEntrada());
        $stmt->bindValue(":data_saida", $hospede->getDataSaida());
        $stmt->bindValue(":qdt_pessoas", $hospede->getQdtPessoas());
        $stmt->bindValue(":valor_pago", $hospede->getValorPago());

        $suces = $stmt->execute();

        if (!$suces) {
            throw new PDOException();
        }

        return $suces;
    }

    private function hydrateHospedes(array $arrHospedes): Hospede
    {
        $hospedes =  new Hospede(
            $arrHospedes['nome'],
            $arrHospedes['cpf'],
            $arrHospedes['telefone'],
            $arrHospedes['num_quarto'],
            $arrHospedes['data_entrada'],
            $arrHospedes['data_saida'],
            $arrHospedes['qdt_pessoas'],
            $arrHospedes['valor_pago'],
            $arrHospedes['id_user'],
            $arrHospedes['id']
        );
        return $hospedes;
    }

    public function allHospedes(): array
    {
        return array_map(
            function (array $hospedes): Hospede {
                return $this->hydrateHospedes($hospedes);
            },
            $this->pdo
                ->query("SELECT * FROM hospedes")->fetchAll()
        );
    }

    private function insert(Hospede $hospede): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO hospedes (nome, cpf, telefone, num_quarto, data_entrada, data_saida, qdt_pessoas, valor_pago, id_user) VALUES (:nome, :cpf, :telefone, :num_quarto, :data_entrada, :data_saida, :qdt_pessoas, :valor_pago, :id_user)");

        $stmt->bindValue(":nome", $hospede->getNome(), PDO::PARAM_STR);
        $stmt->bindValue(":cpf", $hospede->getCpf(), PDO::PARAM_STR);
        $stmt->bindValue(":telefone", $hospede->getTelefone(), PDO::PARAM_STR);
        $stmt->bindValue(":num_quarto", $hospede->getNumQuarto());
        $stmt->bindValue(":data_entrada", $hospede->getDataEntrada(), PDO::PARAM_STR);
        $stmt->bindValue(":data_saida", $hospede->getDataSaida(), PDO::PARAM_STR);
        $stmt->bindValue(":qdt_pessoas", $hospede->getQdtPessoas(), PDO::PARAM_STR);
        $stmt->bindValue(":valor_pago", $hospede->getValorPago(), PDO::PARAM_STR);
        $stmt->bindValue(":id_user", $hospede->getPrimaryKey(), PDO::PARAM_INT);

        $suces = $stmt->execute();

        if (!$suces) {
            throw new PDOException();
        }

        return $suces;
    }

    public function procuraHospede(int $id): Hospede
    {
        $stmt = $this->pdo
            ->prepare("SELECT * FROM hospedes WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $susess = $stmt->execute();
        $dadosHospedes = $stmt
            ->fetch();

        if (!$susess) {
            throw new PDOException();
        }

        return $this->hydrateHospedes($dadosHospedes);
    }

    public function remove(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM hospedes WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $verify = $stmt->execute();

        if (!$verify) {
            throw new PDOException();
        }

        return $verify;
    }
}