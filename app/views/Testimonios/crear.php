<?php

$usuario = $_SESSION['usuario'];

$nombre = $usuario['nombre'];
$foto = $usuario['foto'];


?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Deja tu opinión | Montelia</title>

    <link
        rel="stylesheet"
        href="/css/style.css">

</head>


<body>

    <main class="testimonial-form">

        <div class="testimonial-form__container">

            <h1>
                Deja tu opinión 🌿
            </h1>


            <!-- USUARIO -->

            <div class="testimonial-form__user">

                <img
                    src="<?= htmlspecialchars($foto) ?>"
                    alt="Foto de <?= htmlspecialchars($nombre) ?>"
                    class="testimonial-form__avatar">

                <h2>
                    <?= htmlspecialchars($nombre) ?>
                </h2>

            </div>


            <form
                action="/testimonios/guardar"
                method="POST"
                class="testimonial-form__form">

                <!-- CALIFICACION -->

                <div class="testimonial-form__rating">

                    <p>
                        ¿Qué te pareció Montelia?
                    </p>


                    <div class="rating">

                        <input
                            type="radio"
                            id="star5"
                            name="calificacion"
                            value="5"
                            required>

                        <label for="star5">
                            ★
                        </label>


                        <input
                            type="radio"
                            id="star4"
                            name="calificacion"
                            value="4">

                        <label for="star4">
                            ★
                        </label>


                        <input
                            type="radio"
                            id="star3"
                            name="calificacion"
                            value="3">

                        <label for="star3">
                            ★
                        </label>


                        <input
                            type="radio"
                            id="star2"
                            name="calificacion"
                            value="2">

                        <label for="star2">
                            ★
                        </label>


                        <input
                            type="radio"
                            id="star1"
                            name="calificacion"
                            value="1">

                        <label for="star1">
                            ★
                        </label>

                    </div>

                </div>


                <!-- COMENTARIO -->

                <div class="testimonial-form__comment">

                    <label for="comentario">
                        Cuéntanos tu experiencia
                    </label>


                    <textarea
                        id="comentario"
                        name="comentario"
                        rows="6"
                        maxlength="1000"
                        placeholder="Escribe tu opinión sobre Montelia..."
                        required></textarea>

                </div>


                <!-- BOTON -->

                <button
                    type="submit"
                    class="testimonials__button">
                    PUBLICAR OPINIÓN
                </button>

            </form>


            <!-- REGRESAR -->

            <a
                href="/"
                class="testimonial-form__back">
                ← Volver a Montelia
            </a>

        </div>

    </main>

</body>

</html>