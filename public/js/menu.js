// Obtener los elementos del menú.
const menuButton = document.getElementById('menuButton');
const navbarMenu = document.getElementById('navbarMenu');

// Abrir y cerrar el menú al presionar el botón.
menuButton.addEventListener('click', function () {

    navbarMenu.classList.toggle('active');

    const estaAbierto = navbarMenu.classList.contains('active');

    menuButton.setAttribute('aria-expanded', estaAbierto);

});

// Cerrar el menú al seleccionar una opción.
navbarMenu.querySelectorAll('a').forEach(function (enlace) {

    enlace.addEventListener('click', function () {

        navbarMenu.classList.remove('active');

        menuButton.setAttribute('aria-expanded', 'false');

    });

});

// Cerrar el menú al hacer clic fuera de él.
document.addEventListener('click', function (evento) {

    if (
        !navbarMenu.contains(evento.target) &&
        !menuButton.contains(evento.target)
    ) {

        navbarMenu.classList.remove('active');

        menuButton.setAttribute('aria-expanded', 'false');

    }

});