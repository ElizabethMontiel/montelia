# Montelia | Repostería Artesanal

Sitio web de repostería artesanal desarrollado para presentar el catálogo de productos de Montelia y facilitar la comunicación con sus clientes.

## Demo

Visita el sitio web: https://montelia.42web.io

## Tecnologías utilizadas

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Composer
- Google OAuth 2.0

## Funcionalidades

El sitio web cuenta con las siguientes funcionalidades:

- Catálogo dinámico de postres.
- Páginas individuales para consultar y compartir productos.
- Página informativa Conócenos.
- Visualización y publicación de testimonios.
- Autenticación con Google para publicar testimonios.
- Solicitudes de información y pedidos mediante WhatsApp.
- Diseño adaptable a computadoras y dispositivos móviles.

## Panel administrativo

Montelia incorpora un panel administrativo de acceso restringido, desarrollado para gestionar el contenido del sitio web y mantener actualizada la información presentada a los visitantes.

Entre sus principales funcionalidades se encuentran:

- **Autenticación administrativa:** acceso mediante credenciales y control de sesiones.
- **Gestión de postres:** registro, consulta, modificación y eliminación de productos.
- **Control de disponibilidad:** actualización de la disponibilidad de los postres del catálogo.
- **Gestión de testimonios:** consulta y moderación de las opiniones recibidas.
- **Control de publicación:** publicación, ocultamiento y eliminación de testimonios.

El panel administrativo está destinado exclusivamente a la administradora autorizada y se encuentra separado de la navegación pública del sitio web.

## Arquitectura

El proyecto utiliza el patrón Modelo-Vista-Controlador (MVC) para organizar sus componentes y separar las responsabilidades de la aplicación.

## Base de datos

La estructura de la base de datos se encuentra en:

`database/schema.sql`

## Seguridad

Las credenciales y variables de entorno no se incluyen en el repositorio público.

El archivo `.env.example` muestra las variables necesarias para configurar el proyecto.

---

Desarrollado por Elizabeth Montiel.
