<?php
require 'conexion.php';
$metodo = $_SERVER['REQUEST_METHOD'];

// GET — Obtener todos los productos
if ($metodo === 'GET' && !isset($_GET['id'])) {
  $sql = "SELECT p.id, p.nombre, c.nombre AS categoria,
           p.precio, p.stock, p.estado
           FROM productos p
           LEFT JOIN categorias c ON p.categoria_id = c.id
           ORDER BY p.id DESC";
  $result = $conexion->query($sql);
  $productos = [];
  while ($fila = $result->fetch_assoc()) { $productos[] = $fila; }
  echo json_encode($productos);
}

// GET — Obtener un producto por ID
if ($metodo === 'GET' && isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $res = $conexion->query("SELECT * FROM productos WHERE id=$id");
  echo json_encode($res->fetch_assoc());
}

// POST — Crear nuevo producto
if ($metodo === 'POST') {
  $datos = json_decode(file_get_contents('php://input'), true);
  $stmt  = $conexion->prepare(
    "INSERT INTO productos (nombre,categoria_id,precio,stock,estado)
     VALUES (?,?,?,?,?)");
  $stmt->bind_param('siids',
    $datos['nombre'], $datos['categoria_id'],
    $datos['precio'], $datos['stock'], $datos['estado']);
  $stmt->execute();
  echo json_encode(['ok'=>true,'id'=>$conexion->insert_id,'mensaje'=>'Producto creado']);
}

// PUT — Actualizar producto
if ($metodo === 'PUT') {
  $datos = json_decode(file_get_contents('php://input'), true);
  $id    = intval($datos['id']);
  $stmt  = $conexion->prepare(
    "UPDATE productos SET nombre=?,categoria_id=?,precio=?,stock=?,estado=? WHERE id=?");
  $stmt->bind_param('siidsi',
    $datos['nombre'],$datos['categoria_id'],
    $datos['precio'],$datos['stock'],$datos['estado'],$id);
  $stmt->execute();
  echo json_encode(['ok'=>true,'mensaje'=>'Producto actualizado']);
}

// DELETE — Eliminar producto
if ($metodo === 'DELETE') {
  $id = intval($_GET['id']);
  $conexion->query("DELETE FROM productos WHERE id=$id");
  echo json_encode(['ok'=>true,'mensaje'=>'Producto eliminado']);
}
?>
