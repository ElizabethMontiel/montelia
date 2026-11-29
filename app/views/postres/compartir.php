<?php

$nombreOriginal = $postre['nombre'];

$nombre = htmlspecialchars(
    $nombreOriginal,
    ENT_QUOTES,
    'UTF-8'
);

$descripcionOriginal = $postre['descripcion'] ?? '';

$descripcion = htmlspecialchars(
    $descripcionOriginal,
    ENT_QUOTES,
    'UTF-8'
);

$precio = number_format((float) $postre['precio'], 2);

$protocolo = 'https';

$dominio = $_SERVER['HTTP_HOST'];

$urlBase = $protocolo . '://' . $dominio;

$urlPostre = $urlBase . '/postre/' . $postre['slug'];

$urlImagen = '';

if (!empty($postre['imagen'])) {
    $urlImagen = $urlBase . '/' . ltrim($postre['imagen'], '/');
}

$titulo = $nombre . ' | Montelia';

$descripcionTarjeta = $descripcionOriginal !== ''
    ? $descripcionOriginal . ' Precio: $' . $precio
    : 'Conoce nuestro ' . $nombreOriginal . '. Precio: $' . $precio;

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $titulo ?></title>

    <meta name="description"
          content="<?= htmlspecialchars($descripcionTarjeta, ENT_QUOTES, 'UTF-8') ?>">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $titulo ?>">
    <meta property="og:description"
          content="<?= htmlspecialchars($descripcionTarjeta, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url"
          content="<?= htmlspecialchars($urlPostre, ENT_QUOTES, 'UTF-8') ?>">

    <?php if ($urlImagen !== ''): ?>

        <meta property="og:image"
              content="<?= htmlspecialchars($urlImagen, ENT_QUOTES, 'UTF-8') ?>">

        <meta property="og:image:alt" content="<?= $nombre ?>">

    <?php endif; ?>

    <meta property="og:site_name" content="Montelia">

    <meta name="theme-color" content="#f3e8df">

    
    <link rel="stylesheet" href="/css/compartir.css?v=2">

</head>

<body>

    <header class="encabezado">

        <div class="encabezado-contenido">

            <a href="/postres" class="logo-enlace">

                <img
                    src="/images/logo-montelia.png"
                    alt="Montelia"
                    class="logo">

            </a>

            <a href="/postres" class="enlace-catalogo">
                ← Ver catálogo
            </a>

        </div>

    </header>

    <main class="contenedor">

        <section class="producto">

            <?php if ($urlImagen !== ''): ?>

                <div class="producto-imagen">

                    <img
                        src="<?= htmlspecialchars($urlImagen, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= $nombre ?>">

                </div>

            <?php endif; ?>

            <div class="producto-info">


                <h1><?= $nombre ?></h1>

                <?php if ($descripcionOriginal !== ''): ?>

                    <p class="descripcion">
                        <?= $descripcion ?>
                    </p>

                <?php endif; ?>

                <div class="precio-etiqueta">
                    Precio
                </div>

                <div class="precio">
                    $<?= $precio ?>
                </div>

            </div>

        </section>

    </main>

    <footer class="pie">

        <p>Montelia · Hecho con cariño ♡</p>

    </footer>

</body>

</html>
