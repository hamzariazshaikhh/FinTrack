<?php

declare(strict_types=1);

namespace FinTrack\Core;

use PDO;

final class Database
{
    private static ?self $instance = null;

    private PDO $pdo;

    private function __construct(
        private string $dsn,
        private string $username,
        private string $password,
    ) {
        $this->pdo = new PDO(
            $dsn,
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }

    public static function getInstance(string $dsn, string $username, string $password): self
    {
        if (self::$instance === null) {
            self::$instance = new self($dsn, $username, $password);
        }

        return self::$instance;
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }
}