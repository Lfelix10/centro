<?php
namespace App\Models;

use App\Config\Database;
use App\Models\UserModel;

class AdminModel extends UserModel {
    private $db;

    public function __construct() {
        parent::__construct(); // Chama o construtor do UserModel para inicializar $db
    }

    /**
     * Obtém um relatório de usuários ativos
     * @return array Relatório com contagem e lista de usuários ativos
     */
    public function getActiveUsersReport() {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) as total, tipo FROM usuarios WHERE status = 'ativo' GROUP BY tipo");
            $stmt->execute();
            $counts = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $stmt = $this->db->prepare("SELECT id, nome, email, tipo FROM usuarios WHERE status = 'ativo'");
            $stmt->execute();
            $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            return [
                'counts' => $counts,
                'users' => $users
            ];
        } catch (\PDOException $e) {
            error_log("Erro ao gerar relatório de usuários ativos: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Atualiza o status de múltiplos usuários
     * @param array $ids IDs dos usuários a atualizar
     * @param string $status Novo status ('ativo' ou 'inativo')
     * @return bool Sucesso ou falha
     */
    public function bulkUpdateStatus(array $ids, string $status) {
        try {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $this->db->prepare("UPDATE usuarios SET status = ? WHERE id IN ($placeholders)");
            $params = array_merge([$status], $ids);
            return $stmt->execute($params);
        } catch (\PDOException $e) {
            error_log("Erro ao atualizar status em massa: " . $e->getMessage());
            return false;
        }
    }
}