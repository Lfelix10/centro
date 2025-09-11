<?php

namespace App\config;

class Database {

    private $host = "localhost";
    private $userdb = "root";
    private $pass = "";
    private $dbname = "centro_db";
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $this->pdo = new \PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->userdb,
                $this->pass
            );
            $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        } catch (\PDOException $e) {
            die("Erro de conexão: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function prepare($query) {
        return $this->pdo->prepare($query);
    }
}
