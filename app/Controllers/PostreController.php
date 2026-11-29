<?php

namespace Montelia\Controllers;

use Montelia\Models\Postre;

class PostreController
{
    public function index()
    {
        $postre = new Postre();

        $postres = $postre->getAll();

        require __DIR__ . '/../views/postres/index.php';
    }
    
    
   public function compartir($slug)
   {
      $postreModelo = new Postre();

      // Comprobar si la URL contiene un ID numérico antiguo.
      if (ctype_digit((string) $slug)) {
          $postre = $postreModelo->getById((int) $slug);

          if (!$postre || (int) $postre['disponible'] !== 1) {
              http_response_code(404);
              echo 'Postre no encontrado';
              return;
          }

          // Redirigir a la URL nueva utilizando el slug.
          header('Location: /postre/' . $postre['slug'], true, 301);
          exit;
       }

       // Buscar el postre mediante su slug.
       $postre = $postreModelo->getBySlug($slug);

       if (!$postre || (int) $postre['disponible'] !== 1) {
           http_response_code(404);
           echo 'Postre no encontrado';
           return;
       }

        require __DIR__ . '/../views/postres/compartir.php';
    }
    

    public function admin()
    {
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        $postre = new Postre();

        $postres = $postre->getAllAdmin();

        require __DIR__ . '/../views/admin/postres/index.php';
    }

    public function crear()
    {
        // Comprobar que exista una sesión administrativa
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        // Mostrar el formulario
        require __DIR__ . '/../views/admin/postres/crear.php';
    }


    public function guardar()
    {
        // Comprobar que exista una sesión administrativa
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        // Comprobar que el formulario se haya enviado por POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/postres');
            exit;
        }

        // Recibir los datos del formulario
        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => $_POST['precio'] ?? '',
            'imagen' => $this->subirImagen($_FILES['imagen'] ?? []),
            'disponible' => $_POST['disponible'] ?? 1
        ];

        // Crear el modelo
        $postre = new Postre();

        // Guardar el postre
        $postre->create($datos);

        // Regresar a la lista de postres
        header('Location: /admin/postres');
        exit;
    }


    public function editar($id)
    {
        // Comprobar que exista una sesión administrativa
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        // Crear el modelo
        $postre = new Postre();

        // Buscar el postre por su ID
        $postreEncontrado = $postre->getById($id);

        // Comprobar si existe el postre
        if (!$postreEncontrado) {
            header('Location: /admin/postres');
            exit;
        }

        // Mostrar el formulario de edición
        require __DIR__ . '/../views/admin/postres/editar.php';
    }


    public function actualizar($id)
    {
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/postres');
            exit;
        }

        $postre = new Postre();

        // Buscar el postre actual.
        $postreActual = $postre->getById($id);

        if (!$postreActual) {
            header('Location: /admin/postres');
            exit;
        }

        // Guardar la fotografía anterior.
        $imagenAnterior = $postreActual['imagen'];

        // Por defecto, conservar la fotografía actual.
        $imagen = $imagenAnterior;

        // Comprobar si se seleccionó una fotografía nueva.
        if (
            isset($_FILES['imagen']) &&
            $_FILES['imagen']['error'] !== UPLOAD_ERR_NO_FILE
        ) {
            $nuevaImagen = $this->subirImagen($_FILES['imagen']);

            if ($nuevaImagen === null) {
                header('Location: /admin/postres/editar/' . (int) $id);
                exit;
            }

            $imagen = $nuevaImagen;
        }

        $datos = [
            'nombre' => trim($_POST['nombre'] ?? ''),
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'precio' => $_POST['precio'] ?? '',
            'imagen' => $imagen,
            'disponible' => $_POST['disponible'] ?? 1
        ];

        // Validar los datos.
        if (
            $datos['nombre'] === '' ||
            !is_numeric($datos['precio']) ||
            $datos['precio'] <= 0 ||
            !in_array((string) $datos['disponible'], ['0', '1'], true)
        ) {
            // Si ya se subió una imagen nueva, eliminarla.
            if ($imagen !== $imagenAnterior && !empty($imagen)) {
                $rutaNueva = dirname(__DIR__, 2) . '/public/' . $imagen;

                if (is_file($rutaNueva)) {
                    unlink($rutaNueva);
                }
            }

            header('Location: /admin/postres/editar/' . (int) $id);
            exit;
        }

        // Actualizar el postre en la base de datos.
        $actualizado = $postre->update($id, $datos);

        if (!$actualizado) {
            header('Location: /admin/postres/editar/' . (int) $id);
            exit;
        }

        // Si la actualización funcionó y hay una fotografía nueva, eliminar la fotografía anterior.
        if (
            $imagen !== $imagenAnterior &&
            !empty($imagenAnterior)
        ) {
            $rutaAnterior = dirname(__DIR__, 2) . '/public/' . $imagenAnterior;

            if (is_file($rutaAnterior)) {
                unlink($rutaAnterior);
            }
        }

        header('Location: /admin/postres');
        exit;
    }

    public function eliminar($id)
    {
        if (!isset($_SESSION['admin'])) {
            header('Location: /admin');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /admin/postres');
            exit;
        }

        $postre = new Postre();
        $postre->delete($id);

        header('Location: /admin/postres');
        exit;
    }


    private function subirImagen($archivo)
    {
        if (
            !isset($archivo['error']) ||
            $archivo['error'] !== UPLOAD_ERR_OK
        ) {
            return null;
        }

        // Comprobar el tamaño máximo: 5 MB.
        if ($archivo['size'] > 5 * 1024 * 1024) {
            return null;
        }

        // Comprobar que realmente sea una imagen permitida.
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $tipo = $finfo->file($archivo['tmp_name']);

        $tiposPermitidos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($tiposPermitidos[$tipo])) {
            return null;
        }

        // Crear un nombre único para la fotografía.
        $nombreArchivo = bin2hex(random_bytes(16))
            . '.' . $tiposPermitidos[$tipo];

        // Ubicación de la carpeta public/images.
        $directorio = dirname(__DIR__, 2) . '/public/images/';

        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $destino = $directorio . $nombreArchivo;

        if (!move_uploaded_file($archivo['tmp_name'], $destino)) {
            return null;
        }

        return 'images/' . $nombreArchivo;
    }

}