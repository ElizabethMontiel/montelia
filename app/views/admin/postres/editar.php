<?php

/** @var array $postreEncontrado */
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar postre | Montelia</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>

<body class="admin-body">

    <main class="admin-form-container">

        <h1>Montelia</h1>

        <p>Administración de postres</p>

        <h2>Editar postre</h2>

        <form
            class="admin-form"
            method="POST"
            action="/admin/postres/actualizar/<?= (int) $postreEncontrado['id'] ?>"
            enctype="multipart/form-data">

            <label for="nombre">Nombre del postre</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                maxlength="100"
                value="<?= htmlspecialchars($postreEncontrado['nombre']) ?>"
                required>

            <label for="descripcion">Descripción</label>
            <textarea
                id="descripcion"
                name="descripcion"><?= htmlspecialchars($postreEncontrado['descripcion'] ?? '') ?></textarea>

            <label for="imagen">Cambiar fotografía</label>

            <?php if (!empty($postreEncontrado['imagen'])): ?>

                <img
                    src="/<?= htmlspecialchars($postreEncontrado['imagen']) ?>"
                    alt="<?= htmlspecialchars($postreEncontrado['nombre']) ?>"
                    width="180">

            <?php else: ?>

                <p>Este postre todavía no tiene fotografía.</p>

            <?php endif; ?>

            <input
                type="file"
                id="imagen"
                name="imagen"
                accept="image/jpeg,image/png,image/webp">

            <label for="precio">Precio</label>
            <input
                type="number"
                id="precio"
                name="precio"
                min="0.01"
                step="0.01"
                value="<?= htmlspecialchars((string) $postreEncontrado['precio']) ?>"
                required>

            <label for="disponible">Disponibilidad</label>
            <select id="disponible" name="disponible">

                <option value="1" <?= $postreEncontrado['disponible'] ? 'selected' : '' ?>>
                    Disponible
                </option>

                <option value="0" <?= !$postreEncontrado['disponible'] ? 'selected' : '' ?>>
                    No disponible
                </option>

            </select>

            <button type="submit">Guardar cambios</button>

        </form>

        <a href="/admin/postres">Volver a mis postres</a>

    </main>

</body>

</html>