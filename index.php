<?php
// index.php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 1. PRIMERO cargamos los archivos obligatorios
require_once 'config/Database.php';
require_once 'routes/Router.php';

// 2. SEGUNDO definimos TODAS las rutas con sus expresiones regulares
Router::add('GET', '/^\/camisetas$/', 'CamisetaController', 'index');
Router::add('GET', '/^\/camisetas\/([0-9]+)$/', 'CamisetaController', 'show');
Router::add('POST', '/^\/camisetas$/', 'CamisetaController', 'store');

// RUTAS: ACTUALIZAR Y ELIMINAR
Router::add('PUT', '/^\/camisetas\/([0-9]+)$/', 'CamisetaController', 'update');
Router::add('DELETE', '/^\/camisetas\/([0-9]+)$/', 'CamisetaController', 'destroy');

// RUTAS DE CLIENTES
Router::add('GET', '/^\/clientes$/', 'ClienteController', 'index');
Router::add('GET', '/^\/clientes\/([0-9]+)$/', 'ClienteController', 'show');
Router::add('POST', '/^\/clientes$/', 'ClienteController', 'store');
Router::add('PUT', '/^\/clientes\/([0-9]+)$/', 'ClienteController', 'update');
Router::add('DELETE', '/^\/clientes\/([0-9]+)$/', 'ClienteController', 'destroy');

// RUTAS PARA LA RELACIÓN MUCHOS A MUCHOS (TALLAS - CAMISETAS)
Router::add('GET', '/^\/camisetas\/([0-9]+)\/tallas$/', 'TallaController', 'index');
Router::add('POST', '/^\/camisetas\/([0-9]+)\/tallas$/', 'TallaController', 'store');
Router::add('DELETE', '/^\/camisetas\/([0-9]+)\/tallas\/([0-9]+)$/', 'TallaController', 'destroy');

// 3. TERCERO capturamos el método y la URL que pide Postman o el navegador
$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 4. CUARTO Y ÚLTIMO ¡Iniciamos el enrutador con los datos ya cargados!
Router::dispatch($method, $uri);