<?php

namespace Montelia\Controllers;

use Montelia\Models\Testimonio;

class TestimonioController
{
    
    // Muestra el formulario para dejar una opinión.
    
    public function crear()
    {
        // Comprobar que el usuario inició sesión.
        if (!isset($_SESSION['usuario'])) {
            header('Location: /auth/google');
            exit;
        }

        // Mostrar el formulario.
        require __DIR__ . '/../views/Testimonios/crear.php';
    }


    
    // Guarda un nuevo testimonio.
     
    public function guardar()
    {
        // Comprobar que el usuario inició sesión.
        if (!isset($_SESSION['usuario'])) {
            header('Location: /auth/google');
            exit;
        }

        // Comprobar que la petición sea POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /');
            exit;
        }

        // Obtener la calificación.
        $calificacion = isset($_POST['calificacion'])
            ? (int) $_POST['calificacion']
            : 0;

        // Obtener el comentario.
        $comentario = isset($_POST['comentario'])
            ? trim($_POST['comentario'])
            : '';

        // Validar las estrellas.
        if ($calificacion < 1 || $calificacion > 5) {
            return 'Error: la calificación debe ser de 1 a 5 estrellas.';
        }

        // Validar el comentario.
        if ($comentario === '') {
            return 'Error: escribe una opinión antes de publicar.';
        }

        // Limitar el tamaño del comentario.
        if (mb_strlen($comentario) > 1000) {
            return 'Error: la opinión es demasiado larga.';
        }

        // Obtener el ID del usuario.
        $usuarioId = (int) $_SESSION['usuario']['id'];

        // Guardar el testimonio.
        Testimonio::crear(
            $usuarioId,
            $calificacion,
            $comentario
        );

        // Guardar mensaje de éxito.
        $_SESSION['mensaje_testimonio'] =
            '¡Tu comentario fue publicado con éxito!';

        // Regresar al inicio.
        header('Location: /');

        exit;
    }



    
    // Muestra todos los testimonios en el panel administrativo.
     
    public function admin()
    {
        // Comprobar que el administrador inició sesión.
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        // Obtener todos los testimonios, publicados y ocultos.
        $testimonios = Testimonio::obtenerTodosAdmin();

        // Mostrar la vista administrativa.
        require __DIR__ . '/../views/admin/testimonios/index.php';
    }


    
    // Cambia el estado de un testimonio.
     
    public function cambiarEstado($id)
    {
        // Comprobar que el administrador inició sesión.
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        // Aceptar únicamente solicitudes POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/testimonios');
            exit;
        }

        // Obtener el estado solicitado.
        $estado = $_POST['estado'] ?? '';

        // Permitir únicamente estos dos estados.
        if (!in_array($estado, ['publicado', 'oculto'], true)) {
            header('Location: /admin/testimonios');
            exit;
        }

        // Actualizar el estado en la base de datos.
        Testimonio::cambiarEstado((int) $id, $estado);

        // Regresar a la lista de testimonios.
        header('Location: /admin/testimonios');
        exit;
    }
    
    
        
    // Elimina un testimonio.
     
    public function eliminar($id)
    {
        // Comprobar que el administrador inició sesión.
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        // Aceptar únicamente solicitudes POST.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/testimonios');
            exit;
        }

        // Eliminar el testimonio de la base de datos.
        Testimonio::eliminar((int) $id);

        // Guardar mensaje de confirmación.
        $_SESSION['mensaje_admin'] =
            'El testimonio fue eliminado correctamente.';

        // Regresar al panel de testimonios.
        header('Location: /admin/testimonios');
        exit;
    }
}
