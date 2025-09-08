<?php

namespace App\config;
class Database {

    private $host ="sql303.infinityfree.com";
    private $userdb ="if0_39859067";
    private $pass="stTl2SqSUoB";
    private $dbname="if0_39859067_centro_db";
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            $this->pdo = new \PDO("mysql:host=localhost;dbname=centro_db", "root", "");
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