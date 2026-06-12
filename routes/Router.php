<?php
// routes/Router.php

class Router {
    private static $routes = [];

    // Método para registrar rutas
    public static function add($method, $pattern, $controller, $action) {
        self::$routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'controller' => $controller,
            'action' => $action
        ];
    }

    // Método para evaluar la URL entrante
    public static function dispatch($method, $uri) {
        // Limpiamos la URL base para que funcione perfecto en Laragon
        $basePath = '/TodoCamisetas';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        if ($uri === '' || $uri === '/') $uri = '/';

        foreach (self::$routes as $route) {
            // Aquí usamos las Expresiones Regulares que exige la rúbrica
            if ($route['method'] === $method && preg_match($route['pattern'], $uri, $matches)) {
                array_shift($matches); // Eliminamos la coincidencia global
                
                $controller = $route['controller'];
                $action = $route['action'];
                
                // Incluimos el controlador dinámicamente
                require_once "controllers/{$controller}.php";
                
                // Llamamos al método estático (ej: CamisetaController::show($id))
                call_user_func_array([$controller, $action], $matches);
                return;
            }
        }

        // Si la ruta no existe, devolvemos el error 404
        http_response_code(404);
        echo json_encode(["error" => "Ruta no encontrada"], JSON_UNESCAPED_UNICODE);
    }
    
}