<?php

require_once '../app/Controllers/ProductoController.php';

header('Content-Type: application/json; charset=utf-8');
$controller = new ProductoController();
$metodo = $_SERVER['REQUEST_METHOD'];

switch ($metodo) {
    case 'GET':
    if (isset($_GET["id"])) {
        echo json_encode(
            $controller->obtenerProducto(
                (int)$_GET["id"]
            )
        );
    } else {
        echo json_encode(
            $controller->obtenerProductos()
        );
    }
    break;
    case 'POST':
        $datos = json_decode(
            file_get_contents("php://input"),
            true
        );
        echo json_encode(
            $controller->crearProducto($datos)
        );
    break;
    default:
        http_response_code(405);
        echo json_encode([
            "success" => false,
            "message" => "Método no permitido."
        ]);
    case 'DELETE':
    $id = $_GET['id'] ?? 0;
    echo json_encode(
        $controller->desactivarProducto((int)$id)
    );
    break;
    case 'PUT':
    $datos = json_decode(
        file_get_contents("php://input"),
        true
    );
    echo json_encode(
        $controller->actualizarProducto($datos)
    );
    break;

}