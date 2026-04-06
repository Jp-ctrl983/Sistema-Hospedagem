<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\Repository;

use Joaopedro\SistemaHospedagem\Model\User;
use PDO;
use PDOException;

class UsersRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    private function hydrateUsers(array $arr): User
    {
        $user = new User();

        $user->setId($arr['id']);
        $user->setEmail($arr['email']);
        $user->setPass($arr['password']);
        $user->setTelefone($arr['telefone']);

        return $user;
    }

    public function allUsers(): array
    {
        return array_map(
            function (array $tabelaUser): User {
                return $this->hydrateUsers($tabelaUser);
            },
            $this
                ->pdo
                ->query("SELECT * FROM users")->fetchAll()
        );
    }

    public function verifyUser(string $email): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindValue(":email", $email, PDO::PARAM_STR);
        $stmt->execute();

        $arr = $stmt->fetch();

        if (!$arr) {
            throw new PDOException();
        }

        return $arr;
    }
}