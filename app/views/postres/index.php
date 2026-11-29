<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Postres | Montelia</title>

    <link rel="stylesheet" href="/css/style.css">
</head>

<body>

    <header class="catalogo-header">
        <a href="/" class="catalogo-logo">
            <img src="/images/logo-montelia.png" alt="Montelia">
        </a>

        <a href="/" class="catalogo-volver">Volver al inicio</a>
    </header>

    <main class="catalogo">

        <section class="catalogo-intro">
            <h1>Nuestros postres</h1>
            <p>Pequeños antojos, grandes momentos de felicidad.</p>
        </section>

        <section class="catalogo-grid">

            <?php foreach ($postres as $postre): ?>

                <article class="catalogo-card">

                    <?php if (!empty($postre['imagen'])): ?>

                        <img
                            class="catalogo-card__imagen"
                            src="/<?= htmlspecialchars($postre['imagen']) ?>"
                            alt="<?= htmlspecialchars($postre['nombre']) ?>">

                    <?php else: ?>

                        <div class="catalogo-card__sin-imagen">
                            Sin fotografía
                        </div>

                    <?php endif; ?>

                    <div class="catalogo-card__contenido">

                        <h2>
                            <?= htmlspecialchars($postre['nombre']) ?>
                        </h2>

                        <p>
                            <?= htmlspecialchars($postre['descripcion']) ?>
                        </p>

                        <span class="catalogo-card__precio">
                            $<?= number_format($postre['precio'], 2) ?>
                        </span>



                       <?php

                       $emojiSonrisa = pack('H*', 'f09f988a');
                       $emojiEstrella = pack('H*', 'f09f8c9f');

                      // Crear el enlace individual del postre.
                      $urlPostre = 'https://montelia.42web.io/postre/'
                     . $postre['slug'];

                     
                   $mensaje = '_¡Hola!_ ' . $emojiSonrisa
                       . ' Quisiera información sobre *'
                       . $postre['nombre']
                       . '* de Montelia.'
                       . "\n\n"
                       . 'Vi este postre en su catálogo y me gustaría conocer más detalles. '
                       . $emojiEstrella;

                            
                            
                    // Agregar el enlace individual del postre.
                    $mensaje .= "\n\n" . $urlPostre;

                   // Codificar el mensaje para WhatsApp.
                   $mensajeCodificado = urlencode($mensaje);

                    ?>
                        

                        <a
                            class="catalogo-card__boton"
                            href="https://api.whatsapp.com/send?phone=522292904079&text=<?= $mensajeCodificado ?>"
                            target="_blank"
                            rel="noopener noreferrer">

                           <img src="/images/icono-what2.png" alt="">
                            Más información por WhatsApp

                        </a>



                    </div>

                </article>

            <?php endforeach; ?>

        </section>

    </main>

</body>

</html>