<?php

namespace Montelia\Controllers;

use Montelia\Models\Usuario;

class AuthController
{

    // Crea y configura el cliente de Google.

    private function googleClient()
    {
        $client = new \Google\Client();

        $client->setClientId($_ENV['GOOGLE_CLIENT_ID']);

        $client->setClientSecret($_ENV['GOOGLE_CLIENT_SECRET']);

        $client->setRedirectUri($_ENV['GOOGLE_REDIRECT_URI']);

        $client->setScopes([
            'openid',
            'email',
            'profile'
        ]);

        return $client;
    }



    // Envía al usuario a Google para iniciar sesión.

    public function google()
    {
        $client = $this->googleClient();


        // Creamos un valor aleatorio para proteger el proceso OAuth.

        $state = bin2hex(random_bytes(32));


        // Guardamos el state en la sesión.

        $_SESSION['oauth2_state'] = $state;

        $_SESSION['oauth2_state_time'] = time();


        // También enviamos el state a Google.

        $client->setState($state);


        // Creamos la URL de Google.

        $authUrl = $client->createAuthUrl();


        // Mandamos al usuario a Google.

        header('Location: ' . $authUrl);

        exit;
    }



    // Google regresa aquí después de que el usuario inicia sesión.

    public function callback()
    {

        // Comprobar que Google devolvió un código.

        if (!isset($_GET['code'])) {

            return 'Error: Google no devolvió un código de autorización.';
        }



        // Comprobar que Google devolvió state.

        if (!isset($_GET['state'])) {

            return 'Error: Google no devolvió el estado de autenticación.';
        }



        // Comprobar que nuestro state sigue existiendo en la sesión.

        if (!isset($_SESSION['oauth2_state'])) {

            return 'Error: no existe el estado de autenticación en la sesión.';
        }



        // Comprobar que el state recibido por Google coincide con el que nosotros generamos.

        if (
            !hash_equals(
                $_SESSION['oauth2_state'],
                $_GET['state']
            )
        ) {

            return 'Error de seguridad: el estado de autenticación no coincide.';
        }



        // El state ya cumplió su función.
        // Lo eliminamos.

        unset($_SESSION['oauth2_state']);

        unset($_SESSION['oauth2_state_time']);



        // Crear nuevamente el cliente de Google.

        $client = $this->googleClient();



        // Intercambiar el código recibido por Google por un token.

        $token = $client->fetchAccessTokenWithAuthCode(
            $_GET['code']
        );



        // Comprobar si Google devolvió algún error.

        if (isset($token['error'])) {

            return 'Error al obtener el token de Google.';
        }



        // Guardamos el token en el cliente.

        $client->setAccessToken($token);



        // Creamos el servicio OAuth2 para obtener los datos del usuario.

        $oauth2 = new \Google\Service\Oauth2($client);



        // Obtenemos información proporcionada por Google.

        $userInfo = $oauth2->userinfo->get();



        // Datos del usuario.

        $googleId = $userInfo->getId();

        $nombre = $userInfo->getName();

        $email = $userInfo->getEmail();

        $foto = $userInfo->getPicture();



        // Buscamos si el usuario ya existe en nuestra BD.

        $usuario = Usuario::buscarPorGoogleId(
            $googleId
        );



        // Si NO existe, lo creamos.

        if ($usuario === null) {

            Usuario::crear(
                $googleId,
                $nombre,
                $email,
                $foto
            );
        } else {


            // Si ya existe, actualizamos sus datos.

            Usuario::actualizar(
                $usuario['id'],
                $nombre,
                $email,
                $foto
            );
        }



        // Volvemos a obtener el usuario desde MySQL.
        // Así tenemos sus datos actualizados.

        $usuario = Usuario::buscarPorGoogleId(
            $googleId
        );



        // Guardamos al usuario en la sesión de Montelia.

        $_SESSION['usuario'] = [
            'id' => $usuario['id'],

            'google_id' => $usuario['google_id'],

            'nombre' => $usuario['nombre'],

            'email' => $usuario['email'],

            'foto' => $usuario['foto']
        ];



        // El login terminó correctamente.
        // Guardamos un mensaje para mostrarlo al regresar a la página principal.

        $_SESSION['mensaje_inicio_sesion'] =
            '¡Iniciaste sesión con éxito! Ahora dirígete a testimonios para publicar tu opinión.';

        header('Location: /');

        exit;
    }
}
