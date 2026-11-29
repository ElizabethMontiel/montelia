<?php

namespace Montelia\Models;

use Montelia\Core\Database;

class Usuario
{
    public static function buscarPorGoogleId(string $googleId): ?array
    {
        $database = new Database();

        $db = $database->getConnection();

        $sql = "
            SELECT *
            FROM usuarios
            WHERE google_id = :google_id
            LIMIT 1
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            'google_id' => $googleId
        ]);

        $usuario = $stmt->fetch();

        return $usuario ?: null;
    }


    public static function crear(
        string $googleId,
        string $nombre,
        string $email,
        ?string $foto
    ): int {
        $database = new Database();

        $db = $database->getConnection();

        $sql = "
            INSERT INTO usuarios (
                google_id,
                nombre,
                email,
                foto
            )
            VALUES (
                :google_id,
                :nombre,
                :email,
                :foto
            )
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            'google_id' => $googleId,
            'nombre' => $nombre,
            'email' => $email,
            'foto' => $foto
        ]);

        return (int) $db->lastInsertId();
    }


    public static function actualizar(
        int $id,
        string $nombre,
        string $email,
        ?string $foto
    ): void {
        $database = new Database();

        $db = $database->getConnection();

        $sql = "
            UPDATE usuarios
            SET
                nombre = :nombre,
                email = :email,
                foto = :foto
            WHERE id = :id
        ";

        $stmt = $db->prepare($sql);

        $stmt->execute([
            'id' => $id,
            'nombre' => $nombre,
            'email' => $email,
            'foto' => $foto
        ]);
    }
}
