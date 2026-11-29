<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar postre | Montelia</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>

<body class="admin-body">

    <main class="admin-form-container">

        <h1>Montelia</h1>

        <p>Administración de postres</p>

        <h2>Agregar nuevo postre</h2>

        <form
            class="admin-form"
            action="/admin/postres/guardar"
            method="POST"
            enctype="multipart/form-data">

            <label for="nombre">Nombre del postre</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                maxlength="100"
                required>

            <label for="descripcion">Descripción</label>
            <textarea
                id="descripcion"
                name="descripcion"></textarea>

            <label for="imagen">Fotografía del postre</label>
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
                required>

            <label for="disponible">Disponibilidad</label>
            <select id="disponible" name="disponible">
                <option value="1">Disponible</option>
                <option value="0">No disponible</option>
            </select>

            <button type="submit">Guardar postre</button>

        </form>

        <a href="/admin/postres">Volver a mis postres</a>

    </main>

</body>

</html>