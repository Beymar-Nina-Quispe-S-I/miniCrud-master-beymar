<?php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file))
        require $file;
});

define('BASE_URL', 'http://localhost/001_php-practica/miniCrud-master/miniCrud-master/Views/resource/');
use Controllers\UsuarioController;
use Controllers\QrController;

$controllerName = $_GET['controller'] ?? 'usuario';
$action = $_GET['action'] ?? 'index';

($controllerName === 'qr') ? $controller = new Controllers\QrController() : $controller = new Controllers\UsuarioController();

if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    echo "Acción no encontrada.";
}