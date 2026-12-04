<?php

namespace Montelia\Controllers;

use Montelia\Models\Postre;
use Montelia\Models\Testimonio;

class HomeController
{
    public function index()
    {
        // ========================================
        // OBTENER POSTRES FAVORITOS
        // ========================================

        $postre = new Postre();

        $postres = $postre->getFavorites();


        // ========================================
        // OBTENER TESTIMONIOS
        // ========================================

        $testimonios = Testimonio::obtenerTodos();

        $mensajeTestimonio = $_SESSION['mensaje_testimonio'] ?? null;

        unset($_SESSION['mensaje_testimonio']);

        $mensajeInicioSesion = $_SESSION['mensaje_inicio_sesion'] ?? null;

       unset($_SESSION['mensaje_inicio_sesion']);


        // ========================================
        // CARGAR LA VISTA PRINCIPAL
        // ========================================

        require __DIR__ . '/../views/home/index.php';
    }

     /**
     * Mostrar la página informativa "Conócenos".
     */
    public function conocenos()
    {
        require __DIR__ . '/../views/home/conocenos.php';
    }
}
