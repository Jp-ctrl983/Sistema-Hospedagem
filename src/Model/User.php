<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Model;

use RuntimeException;

class User
{
    private ?int $id;
    private string $password;
    private string $email;
    private string $telefone;

    public function __construct() {}

    public function setTelefone(string $telefone): void
    {
        if (!preg_match("/^\d{11}$/", $telefone)) {
            throw new RuntimeException("Telefone [ERRO]");
        }

        $this->telefone = $telefone;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setPass(string $pass): void
    {
        $this->password = $pass;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPass(): string
    {
        return $this->password;
    }

    public function getTelefone(): string
    {
        return $this->telefone;
    }
}