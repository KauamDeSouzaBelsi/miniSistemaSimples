<?php
// Exemplo ultra-simples de roteamento básico
$controllerName = isset($_GET['controller']) ? ucfirst($_GET['controller']) . 'Controller' : 'UsuarioController';
$methodName = isset($_GET['action']) ? $_GET['action'] : 'index';

// Caminho do arquivo do controller
$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    
    if (method_exists($controller, $methodName)) {
        $controller->$methodName();
    } else {
        echo "Ação não encontrada!";
    }
} else {
    echo "Controller não encontrado!";
}
