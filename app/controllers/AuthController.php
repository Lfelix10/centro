<?php
namespace App\Controllers;
use App\config\Database;
use App\Core\Controller;
use App\Models\UserModel;

class AuthController extends Controller {
    public function showLogin() {
        $this->view('auth/login');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';

            if (empty($email) || empty($senha)) {
                $error = "Email e senha são obrigatórios.";
                $this->view('auth/login', ['error' => $error]);
                return;
            }

            $userModel = new UserModel();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($senha, $user['senha'])) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = $user['tipo'];

                // Verifica se há um redirect
                $redirect = $_GET['redirect'] ?? '';
                $redirect = filter_var(urldecode($redirect), FILTER_SANITIZE_URL);

                if ($redirect && strpos($redirect, BASE_URL) === 0) {
                    header("Location: " . $redirect);
                    exit;
                } else {
                    // Redireciona para dashboard com base no tipo de usuário
                    switch ($_SESSION['user_type']) {
                        case 'admin':
                            header("Location: " . BASE_URL . "/admin");
                            break;
                        case 'gerente':
                            header("Location: " . BASE_URL . "/gerente"); // Crie essa rota se necessário
                            break;
                        case 'professor':
                            header("Location: " . BASE_URL . "/professor/materiais");
                            break;
                        case 'aluno':
                            header("Location: " . BASE_URL . "/aluno/disciplinas");
                            break;
                        default:
                            header("Location: " . BASE_URL . "/");
                    }
                    exit;
                }
            } else {
                $error = "Email ou senha inválidos.";
                $this->view('auth/login', ['error' => $error]);
            }
        } else {
            $this->view('auth/login');
        }
    }

public function logout() {
        session_start();
        session_destroy();
        header("Location: " . BASE_URL . "/login");
        exit;
    }
}

/*


    */