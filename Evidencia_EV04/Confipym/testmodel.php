<?php

require_once 'app/Controllers/ProductoController.php';

$controller = new ProductoController();

echo "<pre>";
print_r(
    $controller->desactivarProducto(12)
);
echo "</pre>";