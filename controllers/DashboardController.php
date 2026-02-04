<?php
require_once 'models/Streamer.php';
require_once 'models/User.php';
require_once 'views/DashboardView.php';



class DashboardController {
    private DashboardView $view;
    private Streamer $streamerModel;
    private User $userModel;

    public function __construct($db) {
        $this->view = new DashboardView();
        $this->streamerModel = new Streamer($db);
        $this->userModel = new User($db);
    }

    public function index() {
        // Verificar sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=login&action=loginForm');
            exit();
        }

        // Obtener datos del usuario
        $username = $_SESSION['user']['username'];
        $userData = $this->userModel->getCurrentUserData($username);

        // Obtener los streamers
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

    // Destacar un streamer - ⚠️ CORREGIDO: SIN PARÁMETRO
    public function feature() {
        // Verificar sesión
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=login&action=loginForm');
            exit();
        }

        // Solo procesar si es POST y tiene streamer_id
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['streamer_id'])) {
            $streamerId = intval($_POST['streamer_id']);
            
            // Actualizar destacado
            $this->streamerModel->setFeatured($streamerId);
        }

        // Redirigir al dashboard
        header('Location: index.php?controller=dashboard&action=index');
        exit();
    }
}
 ?>