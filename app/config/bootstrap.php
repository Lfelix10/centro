<?php
// Configurações básicas
session_start();
define('DEBUG', false); // Defina como false em produção
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Definições de caminhos
defined('BASE_PATH') || define('BASE_PATH', realpath(__DIR__ . '/../..'));
defined('BASE_URL') || define('BASE_URL', '/Estudante/Centro/public');

//nova adicao
require_once BASE_PATH . '/vendor/autoload.php';


// Configuração do autoloader
spl_autoload_register(function ($class) {
    $prefixes = [
        'App\\Controllers\\' => '/app/controllers/',
        'App\\Config\\' => '/app/config/',
        'App\\Core\\' => '/app/core/',
        'App\\Models\\' => '/app/models/',
    ];
    foreach ($prefixes as $prefix => $path) {
        if (strpos($class, $prefix) === 0) {
            $file = BASE_PATH . $path . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (file_exists($file)) {
                require $file;
                return true;
            } else {
                if (defined('DEBUG') && DEBUG) {
                    require_once BASE_PATH . '/app/views/errors/404.php';
                }
            }
        }
    }
    return false;
});

// Inclui arquivos essenciais
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Middleware.php';
require_once __DIR__ . '/../models/UserModel.php';

// Inicializa e executa o roteador
$router = new \App\Core\Router();
$router->run();