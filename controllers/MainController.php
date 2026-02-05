<?php
require_once 'controllers/UserController.php';
require_once 'controllers/StreamerController.php';

class MainController {
    private UserController $userController;
    private StreamerController $streamerController;

    public function __construct($db) {
        $this->userController = new UserController($db);
        $this->streamerController = new StreamerController($db);
    }

    /**
     * Método principal que procesa todas las peticiones
     */
    public function processRequest() {
        // Determinar qué controlador usar según el parámetro 'controller'
        $controller = isset($_GET['controller']) ? $_GET['controller'] : 'user';
        $action = isset($_GET['action']) ? $_GET['action'] : 'showLogin';

        switch ($controller) {
            case 'user':
                $this->userController->processRequest($action);
                break;
            case 'streamer':
                $this->streamerController->processRequest($action);
                break;
            default:
                // Por defecto, mostrar login
                $this->userController->processRequest('showLogin');
        }
    }

    /**
     * Método simple para mostrar la página principal
     */
    public function index() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['user'])) {
            // Si hay sesión, redirigir al dashboard
            $this->streamerController->processRequest('showDashboard');
        } else {
            // Si no hay sesión, mostrar login
            $this->userController->processRequest('showLogin');
        }
    }
}
?>