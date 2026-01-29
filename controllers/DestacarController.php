<?php
require_once '../models/Database.php';
require_once '../models/Streamer.php';

class DestacarController {
    public function cambiarDestacado() {
        if(!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit();
        }

        //Verificar método POST
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=home');
            exit();
        }

        //Obtener y validar ID
        $id = $_POST['id'] ?? 0;
        $id = intval($id);

        //Cambiar el destacado
        if($id > 0) {
            $streamerModel = new Streamer();
            $streamerModel->setFeatured($id);
        }

        //Redirigir
        header('Location: index.php?action=home');
        exit();
    }
}

?>