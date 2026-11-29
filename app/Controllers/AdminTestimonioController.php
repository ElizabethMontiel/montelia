<?php

namespace Montelia\Controllers;

use Montelia\Models\Testimonio;

class AdminTestimonioController
{
    
    // Muestra todos los testimonios.
     
    public function index()
    {
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        $testimonios = Testimonio::obtenerTodosAdmin();

        require __DIR__ . '/../views/admin/testimonios/index.php';
    }


    
     // Oculta o vuelve a publicar un testimonio.
     
    public function cambiarEstado($id)
    {
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/testimonios');
            exit;
        }

        $estado = $_POST['estado'] ?? '';

        if (!in_array($estado, ['publicado', 'oculto'], true)) {
            header('Location: /admin/testimonios');
            exit;
        }

        Testimonio::cambiarEstado((int) $id, $estado);

        $_SESSION['mensaje_admin'] = 'El testimonio se actualizó correctamente.';

        header('Location: /admin/testimonios');
        exit;
    }
}
