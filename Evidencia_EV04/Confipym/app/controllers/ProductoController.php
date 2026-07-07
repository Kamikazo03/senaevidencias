<?php

require_once __DIR__ . '/../Models/ProductoModel.php';

class ProductoController
{
    private ProductoModel $productoModel;

    public function __construct()
    {
        $this->productoModel = new ProductoModel();
    }

    /** Obtener listado completo de productos*/
    public function listarProductos(): array
    {
        return $this->productoModel->obtenerTodos();
    }

    /** Obtener cantidad total de productos*/
    public function contarProductos(): int
    {
        return $this->productoModel->contarProductos();
    }

    /** Obtener los últimos productos*/
    public function listarUltimosProductos(int $limite = 5): array
    {
        $productos = $this->productoModel->obtenerUltimos($limite);

        foreach ($productos as &$producto) {
            if ($producto['stock_disponible'] == 0) {
                $producto['estado'] = "Agotado";
            } elseif ($producto['stock_disponible'] <= 5) {
                $producto['estado'] = "Stock Bajo";
            } else {
                $producto['estado'] = "Disponible";
            }
        }
        return $productos;
    }

    /** Obtener cantidad de productos con stock bajo*/
    public function contarStockBajo(): int
    {
        return $this->productoModel->contarStockBajo();
    }


    /** Registrar un producto*/
    public function crearProducto(array $datos): array
    {

        $resultado = $this->productoModel->crear($datos);
        if ($resultado) {
            return [
                'success' => true,
                'message' => 'Producto registrado correctamente.'
            ];
        }
        return [
            'success' => false,
            'message' => 'No fue posible registrar el producto.'
        ];
    }

    public function obtenerProductos(): array
    {
        return $this->productoModel->obtenerTodos();
    }

    /** Desactivar un producto*/
    public function desactivarProducto(int $id): array
    {
        $resultado = $this->productoModel->desactivar($id);
        if ($resultado) {
            return [
                'success' => true,
                'message' => 'Producto desactivado correctamente.'
            ];
        }
        return [
            'success' => false,
            'message' => 'No fue posible desactivar el producto.'
        ];
    }

    public function actualizarProducto(array $datos): array
    {
        $resultado = $this->productoModel->actualizar($datos);
        if($resultado){
            return[
                "success"=>true,
                "message"=>"Producto actualizado correctamente."
            ];
        }
        return[
            "success"=>false,
            "message"=>"No fue posible actualizar el producto."
        ];
    }

    /** Obtener un producto por ID*/
    public function obtenerProducto(int $id): array
    {
        $producto = $this->productoModel->obtenerPorId($id);
        if ($producto) {
            return [
                "success" => true,
                "data" => $producto
            ];
        }
        return [
            "success" => false,
            "message" => "Producto no encontrado."
        ];
    }

}