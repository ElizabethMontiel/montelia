<?php

namespace Montelia\Models;

use Montelia\Core\Database;
use PDO;

class Postre
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM postres WHERE disponible = 1 ORDER BY id ASC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFavorites()
    {
        $sql = "SELECT * FROM postres
            WHERE disponible = 1
            AND nombre IN (
                'Flan napolitano',
                'Carlota de limón',
                'Pan de naranja',
                'Chocoflan'
            )
            ORDER BY FIELD(
                nombre,
                'Flan napolitano',
                'Carlota de limón',
                'Pan de naranja',
                'Chocoflan'
            )";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllAdmin()
    {
        $sql = "SELECT * FROM postres ORDER BY id ASC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($datos)
   {
       // Generar el slug a partir del nombre del postre.
       $slug = $this->generarSlug($datos['nombre']);

       $sql = "INSERT INTO postres (
                nombre,
                slug,
                descripcion,
                precio,
                imagen,
                disponible
            )
            VALUES (
                :nombre,
                :slug,
                :descripcion,
                :precio,
                :imagen,
                :disponible
            )";

       $stmt = $this->db->prepare($sql);

       return $stmt->execute([
           ':nombre' => $datos['nombre'],
           ':slug' => $slug,
           ':descripcion' => $datos['descripcion'],
           ':precio' => $datos['precio'],
           ':imagen' => $datos['imagen'],
           ':disponible' => $datos['disponible']
       ]);
    }
    
    
    private function generarSlug($nombre)
   {
       // Convertir el nombre a minúsculas.
       $nombre = mb_strtolower($nombre, 'UTF-8');

       // Convertir caracteres con acentos a caracteres ASCII.
       $nombre = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nombre);

       // Reemplazar caracteres que no sean letras o números por guiones.
       $slug = preg_replace('/[^a-z0-9]+/', '-', $nombre);

       // Eliminar guiones al principio y al final.
       $slug = trim($slug, '-');
        
        
      // Si el nombre no genera un slug válido, usar "postre".
      if ($slug === '') {
      $slug = 'postre';
      }

       // Evitar slugs duplicados.
       $slugBase = $slug;
       $contador = 2;

       while (true) {
           $sql = "SELECT id FROM postres WHERE slug = :slug";

           $stmt = $this->db->prepare($sql);

           $stmt->execute([
               ':slug' => $slug
           ]);

       if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
            break;
        }

        $slug = $slugBase . '-' . $contador;
        $contador++;
       }

       return $slug;
      }
    


    public function getById($id)
    {
        $sql = "SELECT * FROM postres WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    
    public function getBySlug($slug)
    {
        $sql = "SELECT * FROM postres WHERE slug = :slug";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':slug' => $slug
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    

    public function update($id, $datos)
    {
        $sql = "UPDATE postres
            SET nombre = :nombre,
                descripcion = :descripcion,
                precio = :precio,
                imagen = :imagen,
                disponible = :disponible
            WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':precio' => $datos['precio'],
            ':imagen' => $datos['imagen'],
            ':disponible' => $datos['disponible'],
            ':id' => $id
        ]);
    }


    public function delete($id)
    {
        // Buscar el postre antes de eliminarlo
        $postre = $this->getById($id);

        if (!$postre) {
            return false;
        }

        // Guardar la ruta de la fotografía
        $imagen = $postre['imagen'];

        // Eliminar el registro de la base de datos
        $sql = "DELETE FROM postres WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        $eliminado = $stmt->execute([
            ':id' => $id
        ]);

        // Si se eliminó correctamente, borrar su fotografía
        if ($eliminado && !empty($imagen)) {
            $rutaImagen = dirname(__DIR__, 2) . '/public/' . $imagen;

            if (is_file($rutaImagen)) {
                unlink($rutaImagen);
            }
        }

        return $eliminado;
    }
}