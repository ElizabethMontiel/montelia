<?php

namespace Montelia\Models;

use Montelia\Core\Database;

class Testimonio
{
    /**
     * Obtiene únicamente los testimonios publicados.
     */
    public static function obtenerTodos(): array
    {
        $database = new Database();
        $db = $database->getConnection();

        $sql = "
            SELECT
                testimonios.id,
                testimonios.calificacion,
                testimonios.comentario,
                testimonios.creado_en,
                usuarios.nombre,
                usuarios.foto
            FROM testimonios
            INNER JOIN usuarios
                ON testimonios.usuario_id = usuarios.id
            WHERE testimonios.estado = 'publicado'
            ORDER BY testimonios.creado_en DESC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }


    /**
     * Obtiene todos los testimonios para administración.
     */
    public static function obtenerTodosAdmin(): array
    {
        $database = new Database();
        $db = $database->getConnection();

        $sql = "
            SELECT
                testimonios.id,
                testimonios.calificacion,
                testimonios.comentario,
                testimonios.estado,
                testimonios.creado_en,
                usuarios.nombre,
                usuarios.foto
            FROM testimonios
            INNER JOIN usuarios
                ON testimonios.usuario_id = usuarios.id
            ORDER BY testimonios.creado_en DESC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }


    /**
     * Cambia el estado de un testimonio.
     */
    public static function cambiarEstado(
        int $id,
        string $estado
    ): bool {

        if (!in_array($estado, ['publicado', 'oculto'], true)) {
            return false;
        }

        $database = new Database();
        $db = $database->getConnection();

        $sql = "
            UPDATE testimonios
            SET estado = :estado
            WHERE id = :id
        ";

        $stmt = $db->prepare($sql);

        return $stmt->execute([
            'estado' => $estado,
            'id' => $id
        ]);
    }


    /**
     * Guarda un nuevo testimonio.
     */
    public static function crear(
        int $usuarioId,
        int $calificacion,
        string $comentario
    ): int {

        $database = new Database();
        $db = $database->getConnection();

        $sql = "
            INSERT INTO testimonios (
                usuario_id,
                calificacion,
                comentario
            )
            VALUES (
                :usuario_id,
                :calificacion,
                :comentario
            )
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            'usuario_id' => $usuarioId,
            'calificacion' => $calificacion,
            'comentario' => $comentario
        ]);

        return (int) $db->lastInsertId();
    }
    
    
        /**
     * Elimina un testimonio de la base de datos.
     */
    public static function eliminar(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $database = new Database();
        $db = $database->getConnection();

        $sql = "
            DELETE FROM testimonios
            WHERE id = :id
        ";

        $stmt = $db->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);
    }
}
