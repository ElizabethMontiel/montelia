<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Montelia | Dulces momentos</title>

    <link rel="stylesheet" href="/css/style.css?v=2">
</head>

<body>



    <!-- NAVBAR -->
    <header class="navbar">

        <button
            class="navbar__icon navbar__menu-button"
            type="button"
            id="menuButton"
            aria-label="Abrir menú"
            aria-expanded="false">

            <img src="/images/icono-menú.png" alt="Menú">

        </button>

        <a href="/" class="navbar__brand">
            <img src="/images/logo-montelia.png" alt="Montelia">
        </a>

        

         <!-- MENU DESPLEGABLE -->
        <nav class="navbar__dropdown" id="navbarMenu">

            <a href="#inicio">Inicio</a>

            <a href="#postres">Nuestros postres</a>

            <a href="/conocenos">Nuestra historia</a>

            <a href="#testimonios">Testimonios</a>

            <a href="#contacto">Contacto</a>

        </nav>

    </header>




       <!-- HERO -->
    <main>

        <?php if (!empty($mensajeInicioSesion)): ?>

            <div class="login-success">

                <p>
                    <?= htmlspecialchars($mensajeInicioSesion) ?>
                </p>

                <a href="#testimonios">
                    ↓ Ir a dejar mi opinión
                </a>

            </div>

        <?php endif; ?>

        <!-- HERO -->
        <section class="hero" id="inicio">

            <div class="hero__content">

                <p class="hero__subtitle">
                    REPOSTERÍA ARTESANAL
                </p>

                <h1>
                    Dulces momentos
                    <br>
                    que <em>florecen.</em>
                </h1>

                <p class="hero__description">
                    Repostería artesanal hecha con ingredientes
                    de calidad y mucho amor.
                </p>

                <a href="/postres" class="hero__button">
                    VER MENÚ
                    <span>→</span>
                </a>

            </div>

            <!-- Espacio reservado para la imagen -->
            <div class="hero__image">

                <img
                    src="/images/inicio.jpg"
                    alt="Postres artesanales Montelia"
                    class="hero__photo">

            </div>


        </section>



        <!-- CARACTERÍSTICAS -->
        <section class="features">

            <div class="feature">

                <img
                    src="/images/caract-1.png"
                    alt="Ingredientes de calidad"
                    class="feature__icon">

                <h3>
                    Ingredientes
                    <br>
                    de calidad
                </h3>

            </div>


            <div class="feature">

                <img
                    src="/images/caract-2.png"
                    alt="Hecho con amor"
                    class="feature__icon">

                <h3>
                    Hecho
                    <br>
                    con amor
                </h3>

            </div>


            <div class="feature">

                <img
                    src="/images/caract-3.png"
                    alt="Recetas artesanales"
                    class="feature__icon">

                <h3>
                    Recetas
                    <br>
                    artesanales
                </h3>

            </div>


            <div class="feature">

                <img
                    src="/images/caract-4.png"
                    alt="Detalles que encantan"
                    class="feature__icon">

                <h3>
                    Detalles que
                    <br>
                    encantan
                </h3>

            </div>

        </section>


        <!-- WHATSAPP -->
        <section class="whatsapp-banner" id="contacto">

            <div class="whatsapp-banner__content">

                <img
                    src="/images/icono-what.png"
                    alt="WhatsApp"
                    class="whatsapp-banner__icon">

                <div class="whatsapp-banner__text">

                    <h3>
                        Pide por WhatsApp
                    </h3>

                    <p>
                        Fácil, rápido y personalizado
                    </p>

                </div>

            </div>


            <a
              href="https://api.whatsapp.com/send?phone=522292904079&amp;text=<?= urlencode('¡Hola! 😊 Me gustaría realizar un pedido en Montelia. ¿Me podrían ayudar?') ?>"
              class="whatsapp-banner__button"
              target="_blank"
              rel="noopener noreferrer">
              PEDIR AHORA
           </a>


            <img
                src="/images/icono-ramita.png"
                alt=""
                class="whatsapp-banner__branch">

        </section>


        <!-- FAVORITOS -->
        <section class="favorites" id="postres">

            <div class="favorites__header">

                <h2>
                    Nuestros favoritos
                </h2>

                <a href="/postres" class="favorites__link">
                    Ver todo
                    <span>→</span>
                </a>

            </div>


            <div class="favorites__grid">

                <?php
                /** @var array $postres */
                ?>

                <?php foreach ($postres as $postre): ?>

                    <article class="dessert-card">

                       <div class="dessert-card__image">

                            <?php if (!empty($postre['imagen'])): ?>

                       <img
                            class="dessert-card__photo"
                            src="/<?= htmlspecialchars($postre['imagen']) ?>"
                            alt="<?= htmlspecialchars($postre['nombre']) ?>">

                          <?php else: ?>

                       <div class="dessert-card__placeholder"></div>
 
                      <?php endif; ?>

                     </div>


                        <div class="dessert-card__content">

                            <div class="dessert-card__rating">
                                ★★★★★
                            </div>

                            <h3>
                                <?= htmlspecialchars($postre['nombre']) ?>
                            </h3>

                            <p>
                                $<?= number_format($postre['precio'], 0) ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </section>



         <!-- HISTORIA -->
        <section class="story" id="historia">

            <div class="story__content">

                <p class="story__subtitle">
                    CONOCE MONTELIA
                </p>

                <h2>
                    Montelia nace del amor
                    <br>
                    por lo artesanal
                </h2>

                <p class="story__description">
                    Cada receta cuenta una historia, cada ingrediente
                    es elegido con cuidado y cada detalle está hecho
                    para que disfrutes momentos únicos.
                </p>

                <a href="/conocenos" class="story__button">
                    CONÓCENOS
                </a>

            </div>


            <div class="story__image">

                <img
                    src="/images/historia.png"
                    alt="Repostería artesanal Montelia">

            </div>

        </section>



        <!-- TESTIMONIOS -->
        <section class="testimonials" id="testimonios">

            <?php if (!empty($mensajeTestimonio)): ?>

                <div class="testimonial-success">
                    <?= htmlspecialchars($mensajeTestimonio) ?>
                </div>

            <?php endif; ?>


            <div class="section-heading">

                <h2>
                    Lo que dicen nuestros clientes
                    <span class="testimonials__leaf">🌿</span>
                </h2>

            </div>


            <?php if (empty($testimonios)): ?>

                <!-- ========================================
             NO HAY TESTIMONIOS
             ======================================== -->

                <div class="testimonials__empty">

                    <p class="testimonials__empty-title">
                        Aún no hay opiniones
                    </p>

                    <p class="testimonials__empty-text">
                        Sé la primera persona en compartir
                        tu experiencia con Montelia.
                    </p>


                    <!-- ========================================
                 BOTÓN DEJA TU OPINIÓN
                 ======================================== -->

                    <?php if (isset($_SESSION['usuario'])): ?>

                        <!-- Usuario ya inició sesión -->

                        <a
                            href="/testimonios/crear"
                            class="testimonials__button">
                            DEJA TU OPINIÓN
                        </a>

                    <?php else: ?>

                        <!-- Usuario todavía no inicia sesión -->

                        <a
                            href="/auth/google"
                            class="testimonials__button">
                            DEJA TU OPINIÓN
                        </a>

                    <?php endif; ?>

                </div>


            <?php else: ?>

                <!-- ========================================
             TESTIMONIOS EXISTENTES
             ======================================== -->


                <div class="testimonials__grid">

                    <?php foreach ($testimonios as $testimonio): ?>

                        <article class="testimonial">

                            <div class="testimonial__client">

                                <?php if (!empty($testimonio['foto'])): ?>

                                    <img
                                        src="<?= htmlspecialchars($testimonio['foto']) ?>"
                                        alt="Foto de <?= htmlspecialchars($testimonio['nombre']) ?>"
                                        class="testimonial__avatar">

                                <?php else: ?>

                                    <div class="testimonial__avatar testimonial__avatar--placeholder">
                                        <?= htmlspecialchars(mb_strtoupper(mb_substr($testimonio['nombre'], 0, 1))) ?>
                                    </div>

                                <?php endif; ?>

                                <div class="testimonial__client-info">

                                    <h3>
                                        <?= htmlspecialchars($testimonio['nombre']) ?>
                                    </h3>

                                    <span class="testimonial__date">
                                        <?= date('d/m/Y', strtotime($testimonio['creado_en'])) ?>
                                    </span>

                                </div>

                            </div>

                            <div class="testimonial__stars">

                                <?php for ($i = 1; $i <= 5; $i++): ?>

                                    <?php if ($i <= $testimonio['calificacion']): ?>

                                        <span class="star star--active">★</span>

                                    <?php else: ?>

                                        <span class="star">☆</span>

                                    <?php endif; ?>

                                <?php endfor; ?>

                            </div>

                            <p class="testimonial__comment">
                                “<?= nl2br(htmlspecialchars($testimonio['comentario'])) ?>”
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>


                <div class="testimonials__cta">

                    <p class="testimonials__cta-title">
                        ¿Ya probaste Montelia?
                    </p>

                    <p class="testimonials__cta-text">
                        Cuéntanos qué te pareció. Tu opinión nos ayuda mucho. 🌿
                    </p>

                    <?php if (isset($_SESSION['usuario'])): ?>

                        <a
                            href="/testimonios/crear"
                            class="testimonials__button">
                            DEJA TU OPINIÓN
                        </a>

                    <?php else: ?>

                        <a
                            href="/auth/google"
                            class="testimonials__button">
                            DEJA TU OPINIÓN
                        </a>

                    <?php endif; ?>

                </div>

            <?php endif; ?>


        </section>

    </main>


    <!-- FOOTER -->
    <footer class="footer">

        <div class="footer__waves">

            <svg
                viewBox="0 0 1440 100"
                preserveAspectRatio="none"
                xmlns="http://www.w3.org/2000/svg">

                <path
                    d="M0,45
       C180,65 300,12 480,38
       C650,62 780,70 930,35
       C1080,5 1200,58 1440,30
       L1440,0
       L0,0
       Z" />

            </svg>

        </div>

        <div class="footer__content">

            <!-- LOGO -->
            <div class="footer__brand">

                <img
                    src="/images/logo-montelia2.png"
                    alt="Montelia">

            </div>
            
            
            
<!-- REDES SOCIALES -->
<div class="footer__social">

    <a
        href="https://www.instagram.com/montelia.postres/"
        class="footer__social-link"
        target="_blank"
        rel="noopener noreferrer">

        <img
            src="/images/icono-inst.png"
            alt="Instagram">

        <span>
            @montelia.postres
        </span>

    </a>


    <a
        href="https://www.facebook.com/profile.php?id=61597115574041"
        class="footer__social-link"
        target="_blank"
        rel="noopener noreferrer">

        <img
            src="/images/icono-face.png"
            alt="Facebook">

        <span>
            Montelia
        </span>

    </a>

</div>
            
            
            <!-- MENSAJE -->
<div class="footer__message">

    <span>
        Gracias por apoyar lo artesanal
    </span>

    <img
        src="/images/icono-corazon.png"
        alt="">

</div>




        </div>

    </footer>

    <script src="/js/menu.js"></script>

</body>

</html>