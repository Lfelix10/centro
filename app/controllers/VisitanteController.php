<?php
namespace App\Controllers;
use App\Models\UserModel;
use App\Core\Controller;

class VisitanteController extends Controller {
    public function index() {
        $this->view('home');
    }

    public function sobre() {
        $this->view('sobre');
    }

public function contato() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lógica para processar o formulário (exemplo básico)
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $mensagem = $_POST['mensagem'] ?? '';
            // Aqui você pode adicionar código para enviar email ou salvar no banco
            $this->view('contato', ['success' => 'Mensagem enviada com sucesso!']);
        } else {
            $this->view('contato');
        }
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $contacto = $_POST['contacto'] ?? '';
            $tipo = $_POST['tipo'] ?? 'aluno';

            $userModel = new UserModel();
            $error = null;

            if (empty($nome) || empty($email) || empty($senha) || empty($contacto)) {
                $error = "Todos os campos são obrigatórios.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Email inválido.";
            } else {
                // Verifica se o email já existe
                if ($userModel->emailExists($email)) {
                    $error = "Este email já está registrado.";
                } else {
                    // Hash da senha
                    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                    // Cria o usuário
                    $userData = [
                        'nome' => $nome,
                        'email' => $email,
                        'senha' => $senha_hash,
                        'contacto' => $contacto,
                        'tipo' => $tipo,
                        'status' => 'ativo'
                    ];
                    if ($userModel->create($userData)) {
                        header("Location: " . BASE_URL . "/login");
                        exit;
                    } else {
                        $error = "Erro ao registrar o usuário.";
                    }
                }
            }
            $this->view('register', ['error' => $error]);
        } else {
            $this->view('register');
        }
    }

public function disciplinas() {
    // Obtém a instância do banco de dados
    $db = \App\config\Database::getInstance();

    // Prepara e executa a consulta SQL
    $stmt = $db->prepare("SELECT id, nome, descricao FROM disciplinas");
    $stmt->execute();

    // Recupera todas as disciplinas
    $disciplinas = $stmt->fetchAll(\PDO::FETCH_ASSOC);

    // Passa os dados para a view
    $this->view('disciplinas', ['disciplinas' => $disciplinas]);
}

public function error404() {
        $this->view('error404');
    }

}