<?php
namespace App\Controllers;
use App\Models\UserModel;
use App\Core\Controller;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class VisitanteController extends Controller {
    public function index() {
        $this->view('home');
    }

    public function sobre() {
        $this->view('sobre');
    }

public function contato() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $mensagem = $_POST['mensagem'] ?? '';

        if (empty($nome) || empty($email) || empty($mensagem)) {
            $error = "Todos os campos são obrigatórios.";
            $this->view('contato', ['error' => $error]);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Email inválido.";
            $this->view('contato', ['error' => $error]);
            return;
        }

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'levyfelix9@gmail.com';
            $mail->Password = 'ebbh ftyo dxws fcfm';
            $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom($email, $nome);
            $mail->addAddress('levyfelix9@gmail.com', 'Levy Felix');
            $mail->addReplyTo($email, $nome);

            $mail->isHTML(true);
            $mail->Subject = "Nova Mensagem de Contato - $nome";
            $mail->Body = "<p><strong>Nome:</strong> $nome</p><p><strong>Email:</strong> $email</p><p><strong>Mensagem:</strong> $mensagem</p>";
            $mail->AltBody = "Nome: $nome\nEmail: $email\nMensagem: $mensagem";

            $mail->send();
            $success = "Mensagem enviada com sucesso! Obrigado";
            //echo"<script> alert('Em breve receberá resposta no seu Email');</script>";
            $this->view('contato', ['success' => $success]);
        } catch (\Exception $e) {
            $error = "Erro ao enviar a mensagem: {$mail->ErrorInfo}";
            $this->view('contato', ['error' => $error]);
        }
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

            $userModel = new UserModel();
            $error = null;

            if (empty($nome) || empty($email) || empty($senha) || empty($contacto)) {
                $error = "Todos os campos são obrigatórios.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Email inválido.";
            } else {
                if ($userModel->emailExists($email)) {
                    $error = "Este email já está registrado.";
                } else {
                    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
                    $userData = [
                        'nome' => $nome,
                        'email' => $email,
                        'senha' => $senha_hash,
                        'contacto' => $contacto,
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
            $this->view('visitante/register', ['error' => $error]);
        } else {
            $this->view('visitante/register');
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