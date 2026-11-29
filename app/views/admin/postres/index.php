<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar postres | Montelia</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>

<body class="admin-body">

    <main class="admin-postres">

        <header class="admin-encabezado">

            <div class="admin-marca">
                <h1>Montelia</h1>
                <p>Administración de postres</p>
            </div>

            <a href="/admin/dashboard" class="admin-volver">
                Volver al panel
            </a>

        </header>

        <section>

            <div class="admin-titulo">
                <h2>Mis postres</h2>

                <a href="/admin/postres/crear" class="admin-agregar">
                    + Agregar postre
                </a>
            </div>

            <?php if (empty($postres)): ?>

                <div class="admin-vacio">
                    <h3>Aún no tienes postres registrados</h3>
                    <p>Agrega tu primer postre para comenzar.</p>
                </div>

            <?php else: ?>

                <div class="postres-grid">

                    <?php foreach ($postres as $postre): ?>

                        <article class="postre-card">

                            <?php if (!empty($postre['imagen'])): ?>

                                <img
                                    class="postre-imagen"
                                    src="/<?= htmlspecialchars($postre['imagen']) ?>"
                                    alt="<?= htmlspecialchars($postre['nombre']) ?>">

                            <?php else: ?>

                                <div class="postre-sin-imagen">
                                    Sin fotografía
                                </div>

                            <?php endif; ?>

                            <div class="postre-info">

                                <h3>
                                    <?= htmlspecialchars($postre['nombre']) ?>
                                </h3>

                                <p class="postre-descripcion">
                                    <?= htmlspecialchars($postre['descripcion'] ?? '') ?>
                                </p>

                                <p class="postre-precio">
                                    $<?= number_format($postre['precio'], 2) ?>
                                </p>

                                <?php if ($postre['disponible']): ?>

                                    <span class="postre-estado estado-disponible">
                                        Disponible
                                    </span>

                                <?php else: ?>

                                    <span class="postre-estado estado-agotado">
                                        No disponible
                                    </span>

                                <?php endif; ?>

                                <div class="postre-acciones">

                                    <a
                                        href="/admin/postres/editar/<?= (int) $postre['id'] ?>"
                                        class="postre-editar">
                                        Editar
                                    </a>

                                    <form
                                        action="/admin/postres/eliminar/<?= (int) $postre['id'] ?>"
                                        method="POST"
                                        onsubmit="return confirm('¿Estás segura de que deseas eliminar este postre?');">

                                        <button
                                            type="submit"
                                            class="postre-eliminar">
                                            Eliminar
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>