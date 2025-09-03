<?php
//require_once BASE_PATH . '/app/config/bootstrap.php';

if (!defined('BASE_URL')) {
    define('BASE_URL', '/Estudante/Centro/public');
}
if (!defined('BASE_PATH')) {
    define('BASE_PATH', realpath(__DIR__ . '/..'));
}



require_once BASE_PATH . '/app/config/bootstrap.php';

// Ativar debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Criar o router uma vez
$router = new \App\Core\Router();


// Carregar rotas no mesmo objeto
require_once BASE_PATH . '/app/config/routes.php';

// Executar
$router->run();

// Debug temporário
echo "<pre>";
echo "BASE_URL: " . BASE_URL . "\n";
echo "BASE_PATH: " . BASE_PATH . "\n";
echo "REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "\n";
echo "Rotas registradas:\n";
print_r($router->getRoutes());
echo "Arquivos carregados:\n";
print_r(get_included_files());
echo "</pre>";
