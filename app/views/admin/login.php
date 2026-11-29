<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/admin.css">

    <title>Acceso administrativo | Montelia</title>

</head>

<body>

    <main class="login">

        <h1>Montelia</h1>

        <p>Acceso al panel administrativo</p>

        <form method="POST" action="/admin/login">

            <label for="usuario">Usuario</label>

            <input
                type="text"
                id="usuario"
                name="usuario"
                autocomplete="username"
                required>

            <label for="contrasena">Contraseña</label>

            <input
                type="password"
                id="contrasena"
                name="contrasena"
                autocomplete="current-password"
                required>

            <button type="submit">
                Iniciar sesión
            </button>

        </form>

        <a href="/">Volver a la página principal</a>

    </main>

</body>

</html>