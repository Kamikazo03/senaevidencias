<?php
// Datos de conexión con XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // usuario por defecto de XAMPP
define('DB_PASS', '');       // contraseña vacía en XAMPP local
define('DB_NAME', 'tienda_db');

// Crear conexión
$conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conexion->set_charset('utf8');

// Verificar conexión
if ($conexion->connect_error) {
  http_response_code(500);
  die(json_encode(['error' => $conexion->connect_error]));
}

// Cabeceras CORS para que JavaScript pueda hacer fetch
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
?>
