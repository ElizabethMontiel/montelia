<?php

namespace Montelia\Controllers;

class AdminAuthController
{
    public function login()
    {
        require __DIR__ . '/../views/admin/login.php';
    }

    public function authenticate()
    {
        // Recibir los datos del formulario
        $usuario = $_POST['usuario'] ?? '';
        $contrasena = $_POST['contrasena'] ?? '';

        // Obtener las credenciales del archivo .env
        $usuarioAdmin = $_ENV['ADMIN_USERNAME'] ?? '';
        $hashAdmin = $_ENV['ADMIN_PASSWORD_HASH'] ?? '';

        // Verificar que las credenciales estén configuradas
        if ($usuarioAdmin === '' || $hashAdmin === '') {
            exit('Error: las credenciales administrativas no están configuradas.');
        }

        if (
            $usuario === $usuarioAdmin &&
            password_verify($contrasena, $hashAdmin)
        ) {
            // Regenerar el identificador de sesión
            session_regenerate_id(true);

            // Crear la sesión administrativa
            $_SESSION['admin'] = [
                'usuario' => $usuarioAdmin
            ];

            // Redirigir al panel
            header('Location: /admin/dashboard');
            exit;
        } else {
            echo 'Usuario o contraseña incorrectos.';
        }
    }

    public function dashboard()
    {
        // Comprobar que exista una sesión administrativa
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        // Mostrar el panel administrativo
        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function logout()
    {
        // Eliminar la sesión administrativa
        unset($_SESSION['admin']);

        // Destruir la sesión
        session_destroy();

        // Regresar al inicio de sesión
        header('Location: /admin');
        exit;
    }
}
