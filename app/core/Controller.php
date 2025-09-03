<?php

namespace App\Core; 
class Controller {
   /* protected function view($view, $data = []) {
        // Extrai variáveis do array $data para o escopo local
        extract($data);
        
        // Inclui o template base e a view específica
        require_once __DIR__ . '/../views/layout.php';
    }*/

protected function view($view, $data = []) {
        extract($data);

        // Constrói o caminho completo da view com subpastas
        $viewPath = __DIR__ . '/../views/' . str_replace('/', DIRECTORY_SEPARATOR, $view) . '.php';
        if (file_exists($viewPath)) {
            // Define a variável $view para o layout
            $viewFile = $view; // Passa o nome completo para o layout
            require_once __DIR__ . '/../views/layout.php';
        } else {
            die("View '$view' não encontrada em $viewPath");
        }
    }

    protected function model($model) {
        require_once __DIR__ . '/../models/' . $model . '.php';
        return new $model();
    }


    protected function redirect($url) {
        header("Location: $url");
        exit();
    }
}