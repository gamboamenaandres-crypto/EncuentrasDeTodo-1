<?php
// controllers/AuthController.php

class AuthController {
    public static function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            // Registro de intento (no incluir la contraseña en claro)
            $logFile = __DIR__ . '/../logs/auth_debug.log';
            $time = date('Y-m-d H:i:s');
            @file_put_contents($logFile, "[{$time}] AuthController: login POST for username='{$username}' from " . ($_SERVER['REMOTE_ADDR'] ?? 'cli') . PHP_EOL, FILE_APPEND | LOCK_EX);

            $userModel = new UserModel();
            $usuario = $userModel->findUserByCredentials($username, $password);

            @file_put_contents($logFile, "[{$time}] AuthController: findUserByCredentials returned " . ($usuario ? 'USER' : 'FALSE') . PHP_EOL, FILE_APPEND | LOCK_EX);

            if ($usuario) {
                // Éxito: Iniciar sesión y redirigir
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['rol'] = $usuario['id_tipo_usuario']; 
                // Guardar nombre para mostrar en la UI
                $_SESSION['username'] = $usuario['nombre_usuario'] ?? $usuario['username'] ?? '';
                header('Location: index.php?action=home');
                exit();
            } else {
                // Fallo: Mostrar error en la vista de login
                $error = "Usuario o contraseña incorrectos.";
                require 'views/login.php';
            }
        } else {
            // Mostrar la vista de login si la petición es GET
            require 'views/login.php';
        }
    }

    public static function logout() {
        session_destroy();
        header('Location: index.php?action=login');
        exit();
    }
}
?>