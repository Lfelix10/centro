<?php
namespace App\Core;

use Exception;

class Router {
    private $routes = [];
    
    public function __construct() {
        $routesPath = __DIR__ . '/../config/routes.php';
        if (defined('DEBUG') && DEBUG) {
            echo "<pre>Carregando routes de: $routesPath\n";
            if (file_exists($routesPath)) {
                echo "Arquivo encontrado.\n";
                $routes = require $routesPath;
                if (is_array($routes)) {
                    $this->routes = $routes;
                    echo "Rotas carregadas com sucesso:\n";
                    print_r($this->routes);
                } else {
                    echo "routes.php não retornou uma array válida. Retorno: ";
                    var_dump($routes);
                }
            } else {
                echo "Arquivo routes.php não encontrado.\n";
            }
        } else {
            $this->routes = require $routesPath;
        }
    }
    
    public function add($method, $path, $handler, $middleware = null) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }
    
    public function run() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if (defined('DEBUG') && DEBUG) {
            echo "<pre>=== DEBUG ROUTER ===\n";
            echo "Método HTTP: {$requestMethod}\n";
            echo "REQUEST_URI original: {$requestUri}\n";
        }

        // Remove BASE_URL da URI
        $base = rtrim(parse_url(BASE_URL, PHP_URL_PATH), '/');
        if ($base && stripos($requestUri, $base) === 0) {
            $requestUri = '/' . ltrim(substr($requestUri, strlen($base)), '/');
            if (defined('DEBUG') && DEBUG) {
                echo "BASE_URL removido: {$base}\n";
                echo "REQUEST_URI após remoção: {$requestUri}\n";
            }
        }

        if ($requestUri === '//') {
            $requestUri = '/';
        }

        if (defined('DEBUG') && DEBUG) {
            echo "REQUEST_URI normalizada: {$requestUri}\n";
            echo "Rotas registradas:\n";
            print_r($this->routes);
            echo "====================\n</pre>";
        }

        foreach ($this->routes as $route) {
            $pattern = '#^' . preg_replace('/:(\w+)/', '(?<$1>[^/]+)', $route['path']) . '$#';
            if (defined('DEBUG') && DEBUG) {
                echo "<pre>Testando rota: {$route['path']} (Regex: {$pattern})\n</pre>";
            }

           if ($route['method'] === $requestMethod && preg_match($pattern, $requestUri, $matches)) {
                if (defined('DEBUG') && DEBUG) {
                    echo "<pre>=== ROTA ENCONTRADA ===\n";
                    echo "Controller@Método: {$route['handler']}\n";
                    echo "Parâmetros capturados:\n";
                    print_r($matches);
                    echo "=======================\n</pre>";
                }
                

                if ($route['middleware']) {
                    $middlewareClass = 'App\\Core\\Middleware';
                    if (class_exists($middlewareClass)) {
                        $middlewareMethod = $route['middleware'];
                        $middlewareClass::$middlewareMethod();
                    } else {
                        if (defined('DEBUG') && DEBUG) {
                            echo "Middleware class not found. Skipping middleware.\n";
                        }
                    }
                }
                
                $params = [];
                foreach ($matches as $key => $value) {
                    if (!is_int($key)) {
                        $params[] = $value; // Coleta os parâmetros nomeados (ex.: :id)
                    }
                }
                
                [$controller, $method] = explode('@', $route['handler']);
                $fullControllerName = 'App\\Controllers\\' . $controller;
                if (defined('DEBUG') && DEBUG) {
                    echo "Tentando carregar controller: $fullControllerName\n";
                }
                if (!class_exists($fullControllerName)) {
                    throw new Exception("Controller $fullControllerName não encontrado");
                }
                
                $controllerInstance = new $fullControllerName();
                if (!method_exists($controllerInstance, $method)) {
                    throw new Exception("Método $method não existe no controller $fullControllerName");
                }
                
                call_user_func_array([$controllerInstance, $method], $params); // Passa os parâmetros extraídos
                return;
            }
        }
        
        http_response_code(404);
        require_once BASE_PATH . '/app/views/errors/404.php';
    }
    
    public function getRoutes() {
        return $this->routes;
    }
}