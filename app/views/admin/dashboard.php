<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel administrativo | Montelia</title>

    <link rel="stylesheet" href="/css/admin.css">
</head>

<body>

    <main class="login">

        <h1>Montelia</h1>

        <p>Panel administrativo</p>

        <h2>¡Bienvenida, administradora!</h2>

        <p>Desde aquí podrás gestionar tu negocio.</p>

        <div>
            <a href="/admin/postres">Administrar postres</a>
        </div>

        <div>
            <a href="/admin/testimonios">Administrar testimonios</a>
        </div>

        <form method="POST" action="/admin/logout">
            <button type="submit">Cerrar sesión</button>
        </form>

    </main>



</body>

</html>