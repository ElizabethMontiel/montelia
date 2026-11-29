<?php

/** @var array $testimonios */
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar testimonios | Montelia</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>

<body class="admin-body">

    <main class="admin-testimonios">

        <header class="testimonios-encabezado">
            <div>
                <h1>Montelia</h1>
                <p>Panel de administración</p>
            </div>

            <a href="/admin/dashboard" class="testimonios-volver">
                ← Volver al panel
            </a>
        </header>

        <section class="testimonios-contenido">

            <div class="testimonios-titulo">
                <span class="testimonios-etiqueta">COMUNIDAD MONTELIA</span>
                <h2>Opiniones de nuestros clientes</h2>
                <p>Administra los comentarios y experiencias que comparten tus clientes.</p>
            </div>

            <?php if (!empty($_SESSION['mensaje_admin'])): ?>
                <p class="testimonios-mensaje">
                    <?= htmlspecialchars($_SESSION['mensaje_admin']) ?>
                </p>
                <?php unset($_SESSION['mensaje_admin']); ?>
            <?php endif; ?>

            <?php if (empty($testimonios)): ?>

                <div class="testimonios-vacio">
                    <h3>Aún no hay testimonios</h3>
                    <p>Cuando tus clientes compartan sus opiniones, aparecerán aquí.</p>
                </div>

            <?php else: ?>

                <div class="testimonios-grid">

                    <?php foreach ($testimonios as $testimonio): ?>

                        <article class="testimonio-admin-card">

                            <div class="testimonio-admin-cliente">

                                <?php if (!empty($testimonio['foto'])): ?>
                                    <img
                                        src="<?= htmlspecialchars($testimonio['foto']) ?>"
                                        alt="Foto de <?= htmlspecialchars($testimonio['nombre']) ?>"
                                        class="testimonio-admin-foto">
                                <?php else: ?>
                                    <div class="testimonio-admin-avatar">
                                        <?= htmlspecialchars(mb_strtoupper(mb_substr($testimonio['nombre'], 0, 1))) ?>
                                    </div>
                                <?php endif; ?>

                                <div class="testimonio-admin-datos">
                                    <h3><?= htmlspecialchars($testimonio['nombre']) ?></h3>
                                    <span>
                                        <?= date('d/m/Y', strtotime($testimonio['creado_en'])) ?>
                                    </span>
                                </div>

                            </div>

                            <div class="testimonio-admin-estrellas">
                                <?= str_repeat('★', (int) $testimonio['calificacion']) ?><?= str_repeat('☆', 5 - (int) $testimonio['calificacion']) ?>
                            </div>

                            <p class="testimonio-admin-comentario">
                                “<?= nl2br(htmlspecialchars($testimonio['comentario'])) ?>”
                            </p>

                            <div class="testimonio-admin-pie">

                                <?php if ($testimonio['estado'] === 'publicado'): ?>
                                    <span class="testimonio-estado publicado">
                                        ● Publicado
                                    </span>
                                <?php else: ?>
                                    <span class="testimonio-estado oculto">
                                        ● Oculto
                                    </span>
                                <?php endif; ?>

                                <form
                                    action="/admin/testimonios/estado/<?= (int) $testimonio['id'] ?>"
                                    method="POST">

                                    <?php if ($testimonio['estado'] === 'publicado'): ?>

                                        <input type="hidden" name="estado" value="oculto">

                                        <button type="submit" class="testimonio-boton ocultar">
                                            Ocultar opinión
                                        </button>

                                    <?php else: ?>

                                        <input type="hidden" name="estado" value="publicado">

                                        <button type="submit" class="testimonio-boton publicar">
                                            Volver a publicar
                                        </button>

                                    <?php endif; ?>

                                </form>
                                
                              
                                <form
                                    action="/admin/testimonios/eliminar/<?= (int) $testimonio['id'] ?>"
                                    method="POST"
                                    onsubmit="return confirm('¿Estás segura de que deseas eliminar definitivamente esta opinión? Esta acción no se puede deshacer.');">

                                    <button type="submit" class="testimonio-boton eliminar">
                                        Eliminar opinión
                                    </button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

</body>

</html>