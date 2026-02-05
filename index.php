<?php
session_start();

require_once 'config/Database.php';
require_once 'controllers/MainController.php';

// Conectar a la base de datos
$db = Database::conectar();

// Crear el controlador principal
$mainController = new MainController($db);

// Determinar qué hacer
if (isset($_GET['controller']) && isset($_GET['action'])) {
    // Si hay parámetros específicos, usar processRequest
    $mainController->processRequest();
} else {
    // Si no hay parámetros, mostrar la página principal
    $mainController->index();
}
?>