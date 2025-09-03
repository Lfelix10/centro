<?php
namespace App\Controllers;

use App\Core\Controller;

class AlunoController extends Controller {
    /**
     * Exibe a lista de disciplinas disponíveis para alunos
     */
    public function listarDisciplinas() {
        // Obtém a instância do banco de dados
        $db = \App\config\Database::getInstance();
        
        // Prepara e executa a consulta SQL
        $stmt = $db->prepare("SELECT id, nome, descricao FROM disciplinas");
        $stmt->execute();
        
        // Recupera todas as disciplinas
        $disciplinas = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Passa os dados para a view
        $this->view('aluno/disciplinas', ['disciplinas' => $disciplinas]);
    }

    /**
     * Exibe os detalhes de uma disciplina específica
     * @param int $id O ID da disciplina
     */
    public function verDisciplina($id) {
        // Obtém a instância do banco de dados
        $db = \App\config\Database::getInstance();
        
        // Prepara e executa a consulta SQL para buscar a disciplina pelo ID
$stmt = $db->prepare("SELECT id, nome, descricao, professor_nome, dias_aulas FROM disciplinas WHERE id = ?");
        $stmt->execute([$id]);
        
        // Recupera a disciplina (apenas uma linha)
        $disciplina = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        // Verifica se a disciplina foi encontrada
        if ($disciplina) {
            $this->view('aluno/disciplina', ['disciplina' => $disciplina]);
        } else {
            $this->view('error404');
        }
    }
}