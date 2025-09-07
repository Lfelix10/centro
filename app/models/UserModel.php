<?php
namespace App\Models;

use App\Config\Database;
use PDOException;

class UserModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

public function create($data) {
        try {
            session_start();
            $userType = $_SESSION['user_type'] ?? 'visitante';

            // Determina os tipos permitidos com base no usuário logado
            $allowedTypes = [];
            if ($userType === 'admin') {
                $allowedTypes = ['aluno', 'professor', 'gerente', 'admin'];
            } elseif ($userType === 'gerente') {
                $allowedTypes = ['aluno', 'professor'];
            } elseif ($userType === 'visitante') {
                $allowedTypes = ['aluno'];
            }

            // Valida ou define o tipo com base nas permissões
            if (!isset($data['tipo']) || !in_array($data['tipo'], $allowedTypes)) {
                $data['tipo'] = $allowedTypes[0] ?? 'aluno'; // Usa o primeiro tipo permitido ou 'aluno' como fallback
            }

            //depuracao
            error_log("Tentando criar usuário com dados: " . print_r($data, true));

            $stmt = $this->db->prepare("INSERT INTO usuarios (nome, email, senha, contacto, tipo, status) VALUES (:nome, :email, :senha, :contacto, :tipo, :status)");
            $stmt->execute([
                ':nome' => $data['nome'],
                ':email' => $data['email'],
                ':senha' => $data['senha'],
                ':contacto' => $data['contacto'],
                ':tipo' => $data['tipo'],
                ':status' => $data['status']
            ]);
            return true;
        } catch (PDOException $e) {
            error_log("Erro ao criar usuário: " . $e->getMessage());
            return false;
        }
    }

    public function emailExists($email) {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM usuarios WHERE email = :email");
            $stmt->execute([':email' => $email]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Erro ao verificar email: " . $e->getMessage());
            return false;
        }
    }

    public function findByEmail($email) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário por email: " . $e->getMessage());
            return false;
        }
    }

    public function findById($id) {
        try {
            $stmt = $this->db->prepare("SELECT id, nome, email, contacto, tipo, status FROM usuarios WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário por ID: " . $e->getMessage());
            return false;
        }
    }

    public function getAllUsers() {
        try {
            $stmt = $this->db->prepare("SELECT id, nome, email, contacto, tipo, status FROM usuarios");
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao listar usuários: " . $e->getMessage());
            return [];
        }
    }

    public function update($id, $data) {
        try {
            $setClause = [];
            $params = [':id' => $id];
            if (isset($data['nome'])) { $setClause[] = "nome = :nome"; $params[':nome'] = $data['nome']; }
            if (isset($data['email'])) { $setClause[] = "email = :email"; $params[':email'] = $data['email']; }
            if (isset($data['senha'])) { $setClause[] = "senha = :senha"; $params[':senha'] = $data['senha']; }
            if (isset($data['contacto'])) { $setClause[] = "contacto = :contacto"; $params[':contacto'] = $data['contacto']; }
            if (isset($data['tipo'])) { $setClause[] = "tipo = :tipo"; $params[':tipo'] = $data['tipo']; }
            if (isset($data['status'])) { $setClause[] = "status = :status"; $params[':status'] = $data['status']; }

            if (empty($setClause)) return false;

            $sql = "UPDATE usuarios SET " . implode(", ", $setClause) . " WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Erro ao atualizar usuário: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Erro ao excluir usuário: " . $e->getMessage());
            return false;
        }
    }
}