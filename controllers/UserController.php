<?php
require_once 'models/User.php';
require_once 'views/LoginView.php';

class UserController {
    private LoginView $view;
    private User $userModel;

    public function __construct($db) {
        $this->view = new LoginView();
        $this->userModel = new User($db);
    }

    /**
     * Procesa las acciones relacionadas con usuarios
     */
    public function processRequest($action) {
        switch ($action) {
            case 'showLogin':
                $this->showLogin();
                break;
            case 'processLogin':
                $this->processLogin();
                break;
            case 'logout':
                $this->logout();
                break;
            case 'profile':
                $this->showProfile();
                break;
            default:
                $this->showLogin();
        }
    }

    // Mostrar formulario de login
    public function showLogin() {
        $this->view->display('views/loginForm.php');
    }

    // Procesar login
    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');

            // Validación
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

            // Iniciar sesión
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            // Buscar usuario
            $existingUser = $this->userModel->find($username);
            
            if ($existingUser) {
                $this->userModel->updateVisit($existingUser['id']);
                $userData = $existingUser;
            } else {
                $this->userModel->create($username);
                $userData = $this->userModel->getCurrentUserData($username);
            }

            // Guardar en sesión
            $_SESSION['user'] = [
                'id' => $userData['id'],
                'username' => $username,
                'ultima_visita' => $userData['ultima_visita'],
                'total_visitas' => $userData['total_visitas']
            ];

            // Redirigir al dashboard
            header('Location: index.php?controller=streamer&action=showDashboard');
            exit();
        } else {
            $this->showLogin();
        }
    }

    // Cerrar sesión
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        header('Location: index.php');
        exit();
    }

    // Mostrar perfil (para futuras ampliaciones)
    public function showProfile() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=user&action=showLogin');
            exit();
        }

        $username = $_SESSION['user']['username'];
        $userData = $this->userModel->getCurrentUserData($username);
        
        // Aquí podrías mostrar una vista de perfil
        echo "<h1>Perfil de " . htmlspecialchars($username) . "</h1>";
        echo "<p>Visitas totales: " . $userData['total_visitas'] . "</p>";
        echo "<p>Última visita: " . $userData['ultima_visita'] . "</p>";
    }
}
?>