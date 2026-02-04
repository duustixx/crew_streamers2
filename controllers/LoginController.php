<?php

require_once 'models/User.php';
require_once 'views/LoginView.php';

class LoginController {
    private LoginView $view;
    private User $userModel;

    public function __construct($db) {
        $this->view = new LoginView();
        $this->userModel = new User($db);
    }

    // Aqui mostramos el formulario de Login
    public function loginForm() {
        $this->view->display('views/loginForm.php');
    }

    // Aqui validamos el login
    public function check() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Limpiamos y Validamos
            $username = trim($_POST['username'] ?? '');

            // Validamos los caracteres del nombre de usuario
            if (empty($username) || strlen($username) < 3 || strlen($username) > 20) {
                $error = "El nombre de usuario debe tener entre 3 y 20 caracteres.";
                $this->view->display('views/loginForm.php', ['error' => $error]);
                return;
            }

            if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
                $error = "Solo se permiten letras, números y guiones bajos en el nombre de usuario.";
                $this->view->display('views/loginForm.php', ['error' => $error]);
                return;
            }

            // Iniciar sesión si no está iniciada
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            // Buscamos el usuario en la base de datos
            $existingUser = $this->userModel->find($username);
            
            if ($existingUser) {
                // Actualizar visita
                $this->userModel->updateVisit($existingUser['id']);
                // Obtener datos completos del usuario
                $userData = $this->userModel->getCurrentUserData($username);
            } else {
                // Crear nuevo usuario
                $this->userModel->create($username);
                $userData = $this->userModel->getCurrentUserData($username);
            }

            // Guardamos en sesión datos importantes
            $_SESSION['user'] = [
                'id' => $userData['id'],
                'username' => $username,
                'ultima_visita' => $userData['ultima_visita'],
                'total_visitas' => $userData['total_visitas']
            ];

            // Redirigimos al dashboard
            header('Location: index.php?controller=dashboard&action=index');
            exit;
        }
    }

    // Cerrar sesion
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php');
        exit;
    }
}