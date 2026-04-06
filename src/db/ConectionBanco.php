<?php

declare(strict_types=1);

namespace Joaopedro\SistemaHospedagem\db;

use PDO;

class ConectionBanco
{
    public static function db_conection(): PDO
    {
        $banco = __DIR__ . "/../../banco.sqlite";
        $pdo = new PDO("sqlite:$banco");

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec("PRAGMA foreign_keys = ON");

        return $pdo;
    }
}