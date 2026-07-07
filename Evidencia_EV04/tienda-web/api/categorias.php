<?php
require 'conexion.php';

// GET — Obtener todas las categorias
$sql = "SELECT id, nombre FROM categorias ORDER BY nombre";
$resultado = $conexion->query($sql);
$categorias = [];
while($fila = $resultado->fetch_assoc()){
    $categorias[] = $fila;
}
echo json_encode($categorias);