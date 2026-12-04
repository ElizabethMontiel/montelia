<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();


use Montelia\Core\Router;
use Montelia\Controllers\HomeController;
use Montelia\Controllers\PostreController;
use Montelia\Controllers\AuthController;
use Montelia\Controllers\TestimonioController;
use Montelia\Controllers\AdminTestimonioController;


$router = new Router();


/*
|--------------------------------------------------------------------------
| PANEL ADMINISTRATIVO
|--------------------------------------------------------------------------
*/

$router->get(
    '/admin',
    'AdminAuthController@login'
);

$router->post(
    '/admin/login',
    'AdminAuthController@authenticate'
);

$router->get(
    '/admin/dashboard',
    'AdminAuthController@dashboard'
);


$router->post(
    '/admin/logout',
    'AdminAuthController@logout'
);

$router->get(
    '/admin/postres',
    'PostreController@admin'
);

$router->get(
    '/admin/postres/crear',
    'PostreController@crear'
);

$router->post(
    '/admin/postres/guardar',
    'PostreController@guardar'
);

$router->get(
    '/admin/postres/editar/{id}',
    'PostreController@editar'
);

$router->post(
    '/admin/postres/actualizar/{id}', 
    'PostreController@actualizar'
);

$router->post(
    '/admin/postres/eliminar/{id}', 
    'PostreController@eliminar'
);


// Administración de testimonios.
$router->get(
    '/admin/testimonios', 
    'TestimonioController@admin'
);

$router->post(
    '/admin/testimonios/estado/{id}', 
    'TestimonioController@cambiarEstado'
);


/*
|--------------------------------------------------------------------------
| RUTAS DE LA PÁGINA
|--------------------------------------------------------------------------
*/

$router->get(
    '/',
    'HomeController@index'
);

$router->get(
    '/conocenos',
    'HomeController@conocenos'
);

$router->get(
    '/postres',
    'PostreController@index'
);

$router->get(
    '/postre/{slug}',
    'PostreController@compartir'
);


$router->get(
    '/admin/testimonios',
    'AdminTestimonioController@index'
);

$router->post(
    '/admin/testimonios/estado/{id}',
    'AdminTestimonioController@cambiarEstado'
);


$router->post(
    '/admin/testimonios/eliminar/{id}',
    'TestimonioController@eliminar'
);

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN CON GOOGLE
|--------------------------------------------------------------------------
*/

$router->get(
    '/auth/google',
    'AuthController@google'
);

$router->get(
    '/auth/google/callback',
    'AuthController@callback'
);


/*
|--------------------------------------------------------------------------
| TESTIMONIOS
|--------------------------------------------------------------------------
*/

$router->post(
    '/testimonios/guardar',
    'TestimonioController@guardar'
);

$router->get(
    '/testimonios/crear',
    'TestimonioController@crear'
);

/*
|--------------------------------------------------------------------------
| OBTENER URL Y MÉTODO
|--------------------------------------------------------------------------
*/

$uri = parse_url(
    $_SERVER['REQUEST_URI'],
    PHP_URL_PATH
);

$method = $_SERVER['REQUEST_METHOD'];


/*
|--------------------------------------------------------------------------
| EJECUTAR RUTA
|--------------------------------------------------------------------------
*/

echo $router->dispatch(
    $uri,
    $method
);
