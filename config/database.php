<?php

declare(strict_types=1);

class Database
{
    private string $host;
    private string $dbname;
    private string $user;
    private string $password;
    private string $charset;
    private ?PDO $pdo = null;

    public function __construct(
        string $host = 'sql307.infinityfree.com',
        string $dbname = 'if0_43624689_dblibreria',
        string $user = 'if0_43624689',
        string $password = 'Fb2mafXsIoXfUC7',
        string $charset = 'utf8mb4'
    ) {
        $this->host = $host;
        $this->dbname = $dbname;
        $this->user = $user;
        $this->password = $password;
        $this->charset = $charset;
    }

    public function getConnection(): PDO
    {
        if ($this->pdo instanceof PDO) {
            return $this->pdo;
        }

        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $this->pdo = new PDO($dsn, $this->user, $this->password, $options);

        return $this->pdo;
    }
}