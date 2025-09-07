<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;
use App\Models\AdminModel;

class AdminController extends Controller {
    private $userModel;

public function __construct() {
    $this->userModel = new AdminModel();
}

    public function index() {
        $this->view('admin/index');
    }

    public function listarUsuarios() {
        $usuarios = $this->userModel->getAllUsers();
        $this->view('admin/usuarios/listar', ['usuarios' => $usuarios]);
    }

public function novoUsuario() {
        session_start();
        $userType = $_SESSION['user_type'] ?? 'visitante';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $contacto = $_POST['contacto'] ?? '';
            $tipo = $_POST['tipo'] ?? 'aluno';
            $status = $_POST['status'] ?? 'ativo';

            if (empty($nome) || empty($email) || empty($senha) || empty($contacto)) {
                $error = "Todos os campos são obrigatórios.";
                $this->view('admin/usuarios/novo', ['error' => $error, 'userType' => $userType]);
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Email inválido.";
                $this->view('admin/usuarios/novo', ['error' => $error, 'userType' => $userType]);
                return;
            }

            if ($this->userModel->emailExists($email)) {
                $error = "Este email já está registrado.";
                $this->view('admin/usuarios/novo', ['error' => $error, 'userType' => $userType]);
                return;
            }

            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $userData = [
                'nome' => $nome,
                'email' => $email,
                'senha' => $senha_hash,
                'contacto' => $contacto,
                'tipo' => $tipo,
                'status' => $status
            ];

            if ($this->userModel->create($userData)) {
                header("Location: " . BASE_URL . "/admin/usuarios");
                exit;
            } else {
                $error = "Erro ao criar usuário.";
                $this->view('admin/usuarios/novo', ['error' => $error, 'userType' => $userType]);
            }
        } else {
            $this->view('admin/usuarios/novo', ['userType' => $userType]);
        }
    }
public function editarUsuario($id) {
    $usuario = $this->userModel->findById($id);

    if (!$usuario) {
        $this->view('error404');
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = $_POST['nome'] ?? $usuario['nome'];
        $email = $_POST['email'] ?? $usuario['email'];
        $contacto = $_POST['contacto'] ?? $usuario['contacto'];
        $tipo = $_POST['tipo'] ?? $usuario['tipo'];
        $status = $_POST['status'] ?? $usuario['status'];
        $senha = $_POST['senha'] ?? '';

        if (empty($nome) || empty($email) || empty($contacto)) {
            $error = "Nome, email e contacto são obrigatórios.";
            $this->view('admin/usuarios/editar', ['usuario' => $usuario, 'error' => $error]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Email inválido.";
            $this->view('admin/usuarios/editar', ['usuario' => $usuario, 'error' => $error]);
            return;
        }

        $userData = [
            'id' => $id,
            'nome' => $nome,
            'email' => $email,
            'contacto' => $contacto,
            'tipo' => $tipo,
            'status' => $status
        ];

        if (!empty($senha)) {
            $userData['senha'] = password_hash($senha, PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $userData)) {
            header("Location: " . BASE_URL . "/admin/usuarios");
            exit;
        } else {
            $error = "Erro ao atualizar usuário.";
            $this->view('admin/usuarios/editar', ['usuario' => $usuario, 'error' => $error]);
        }
    } else {
        $this->view('admin/usuarios/editar', ['usuario' => $usuario]);
    }
}
    
public function atualizarUsuario($id) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $contacto = $_POST['contacto'] ?? '';
        $tipo = $_POST['tipo'] ?? 'aluno';
        $status = $_POST['status'] ?? 'ativo';
        $senha = $_POST['senha'] ?? '';

        if (empty($nome) || empty($email) || empty($contacto)) {
            $error = "Nome, email e contacto são obrigatórios.";
            $this->view('admin/usuarios/editar', ['usuario' => ['id' => $id], 'error' => $error]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Email inválido.";
            $this->view('admin/usuarios/editar', ['usuario' => ['id' => $id], 'error' => $error]);
            return;
        }

        $userData = [
            'id' => $id,
            'nome' => $nome,
            'email' => $email,
            'contacto' => $contacto,
            'tipo' => $tipo,
            'status' => $status
        ];

        if (!empty($senha)) {
            $userData['senha'] = password_hash($senha, PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $userData)) {
            header("Location: " . BASE_URL . "/admin/usuarios");
            exit;
        } else {
            $error = "Erro ao atualizar usuário.";
            $this->view('admin/usuarios/editar', ['usuario' => ['id' => $id], 'error' => $error]);
        }
    }
}

    public function excluirUsuario($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($this->userModel->delete($id)) {
                header("Location: " . BASE_URL . "/admin/usuarios");
                exit;
            } else {
                $error = "Erro ao excluir usuário.";
                $this->view('admin/usuarios/listar', ['error' => $error]);
            }
        }
    }
}