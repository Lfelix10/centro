<?php
namespace App\Core;

class Middleware {
    public static function isAluno() {
      //  session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'aluno') {
            $redirect = urlencode($_SERVER['REQUEST_URI']); // Codifica a URI atual para passar como parâmetro
            header("Location: " . BASE_URL . "/login?redirect=" . $redirect);
            exit;
        }
    }

    public static function isAdmin() {
      //  session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
            $redirect = urlencode($_SERVER['REQUEST_URI']);
            header("Location: " . BASE_URL . "/login?redirect=" . $redirect);
            exit;
        }
    }

    public static function isProfessor() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'professor') {
            $redirect = urlencode($_SERVER['REQUEST_URI']);
            header("Location: " . BASE_URL . "/login?redirect=" . $redirect);
            exit;
        }
    }

    public static function isGerente() {
        session_start();
        if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'gerente') {
            $redirect = urlencode($_SERVER['REQUEST_URI']);
            header("Location: " . BASE_URL . "/login?redirect=" . $redirect);
            exit;
        }
    }
}