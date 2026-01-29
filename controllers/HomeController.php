<?php
require_once '../models/Database.php';
require_once '../models/Streamer.php';

class HomeController {
    public function mostrarHome() {
        //Verificar si hay sesión
        if(!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit();
        }

        $user = $_SESSION['user'];
        $streamerModel = new Streamer();

        //Obtener todos los streamers
        $streamers = $streamerModel->getAll();
        $destacado = $streamerModel->getFeatured();

        require_once '../views/index.php';
    }
}
?>