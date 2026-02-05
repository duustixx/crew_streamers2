<?php
require_once 'models/Streamer.php';
require_once 'models/User.php';
require_once 'views/DashboardView.php';

class StreamerController {
    private DashboardView $view;
    private Streamer $streamerModel;
    private User $userModel;

    public function __construct($db) {
        $this->view = new DashboardView();
        $this->streamerModel = new Streamer($db);
        $this->userModel = new User($db);
    }

    /**
     * Procesa las acciones relacionadas con streamers
     */
    public function processRequest($action) {
        switch ($action) {
            case 'showDashboard':
                $this->showDashboard();
                break;
            case 'feature':
                $this->feature();
                break;
            case 'list':
                $this->listStreamers();
                break;
            default:
                $this->showDashboard();
        }
    }

    // Mostrar dashboard
    public function showDashboard() {
        // Verificar sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=user&action=showLogin');
            exit();
        }

        // Obtener datos del usuario
        $username = $_SESSION['user']['username'];
        $userData = $this->userModel->getCurrentUserData($username);

        // Obtener streamers
        $streamers = $this->streamerModel->getAll();
        $featuredStreamer = $this->streamerModel->getFeatured();

        // Pasar datos a la vista
        $data = [
            'username' => $username,
            'userData' => $userData,
            'streamers' => $streamers,
            'featuredStreamer' => $featuredStreamer
        ];

        $this->view->display('views/dashboard.php', $data);
    }

    // Destacar un streamer
    public function feature() {
        // Verificar sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=user&action=showLogin');
            exit();
        }

        // Solo procesar si es POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['streamer_id'])) {
            $streamerId = intval($_POST['streamer_id']);
            $this->streamerModel->setFeatured($streamerId);
        }

        // Redirigir al dashboard
        header('Location: index.php?controller=streamer&action=showDashboard');
        exit();
    }

    // Listar streamers (para API o futuro uso)
    public function listStreamers() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            return ['error' => 'No autorizado'];
        }

        $streamers = $this->streamerModel->getAll();
        return $streamers;
    }
}
?>