<?php

namespace Montelia\Core;

class Router
{
    private array $routes = [];

    public function get($path, $action)
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post($path, $action)
    {
        $this->routes['POST'][$path] = $action;
    }

    public function dispatch($uri, $method)
    {
        foreach ($this->routes[$method] ?? [] as $path => $action) {

            // Convertir los parámetros dinámicos en expresiones regulares
            $pattern = preg_replace(
                '/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/',
                '([^/]+)',
                $path
            );

            // Comprobar si la URL coincide con la ruta
            if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {

                // Obtener el controlador y su método
                [$controller, $methodName] = explode('@', $action);

                // Construir el nombre completo del controlador
                $controllerClass = 'Montelia\\Controllers\\' . $controller;

                // Crear el objeto
                $controllerObject = new $controllerClass();

                // Eliminar la coincidencia completa
                array_shift($matches);

                // Ejecutar el método y enviar los parámetros
                return $controllerObject->$methodName(...$matches);
            }
        }

        return '404 - Página no encontrada';
    }
}