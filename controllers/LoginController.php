<?php

require_once 'models/User.php';
require_once 'views/LoginView.php';
require_once 'models/User.php';

class LoginController{
    private LoginView $view;
    private User $userModel;

    public function __construct($db){
        $this->view = new LoginView();
        $this->userModel = new User($db);
    }


    //Aqui mostramos el formulario de Login
    public function loginForm(){
        $this->view->display('views/loginForm.php');
    }

    //Aqui validamos el login
    public function check(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            //Limpiamos y Validamos
            $username = $_POST['username'] ?? '';

            //Validamos los caracteres del nombre de usuario
            if(empty($username) || strlen($username) <3 ||strlen($username)>20){
                $error = "El nombre de usuario debe tener entre 3 y 20 caracteres.";
                $this->view->display('views/loginForm.php', ['error' => $error]);
                return;
            }

            if(!preg_match('/^[a-zA-Z0-9_]+$/',$username)){
                $error = "Solo se permiten letras, números y guiones bajos en el nombre de usuario.";
                $this->view->display('views/loginForm.php', ['error' => $error]);
                return;
            }

            //Buscamos el usuario en la base de datos
            $existingUser = $this->userModel->find($username);
            if($existingUser){
                //Actualizar visita
                $this->userModel->updateVisit($existingUser['id']);
            }else{
                //Crear nuevo usuario
                $this->userModel->create($username);
            }

            //Guardamos en sesion
            session_start();
            $_SESSION['username'] = $username;

            //Redirigimos a la lista de tareas
            header('Location: index.php?controller=dashboard');
            exit;
        }
    }

    //Cerrar sesion
    public function logout(){
        session_destroy();
        header('Location: index.php');
        exit;
    }

}