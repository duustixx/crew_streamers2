<?php
session_start();
require_once 'config/Database.php';
require_once 'controllers/LoginController.php';
require_once 'controllers/DashboardController.php';

// Obtener el controlador y acción desde la URL
$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'login';
$action = isset($_GET['action']) ? $_GET['action'] : 'loginForm';

// Conectar a la base de datos
$db = Database::conectar();

// Determinar qué controlador instanciar BASADO EN EL NOMBRE
switch ($controllerName) {
    case 'login':
        $controller = new LoginController($db);
        break;
    case 'dashboard':
        $controller = new DashboardController($db);
        break;
    default:
        // Por defecto, usar LoginController
        $controller = new LoginController($db);
        // Si el controlador no es válido, mostrar el formulario de login
        if ($controllerName !== 'login') {
            $action = 'loginForm';
        }
}

// Verificar si el método existe en el controlador
if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    // Si la acción no existe, mostrar el formulario de login
    $controller->loginForm();
}