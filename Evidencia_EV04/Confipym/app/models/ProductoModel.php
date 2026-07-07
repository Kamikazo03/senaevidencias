<?php

require_once __DIR__ . '/../../config/database.php';

class ProductoModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }
    /** Obtener todos los productos*/
    public function obtenerTodos(): array
    {
        $sql = "
            SELECT
                id_producto,
                nombre,
                descripcion,
                precio_unitario,
                stock_disponible,
                CASE
                WHEN stock_disponible = 0 THEN 'Agotado'
                WHEN stock_disponible <= 5 THEN 'Stock Bajo'
                ELSE 'Disponible'
                END AS estado,
                id_usuario,
                fecha_creacion
            FROM producto
            WHERE activo = 1
            ORDER BY id_producto DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Contar productos*/
    public function contarProductos(): int
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM producto
            WHERE activo = 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int)$stmt->fetch()['total'];
    }

    /**
 * Obtener los últimos productos registrados
 */
    public function obtenerUltimos(int $limite = 5): array
    {
        $sql = "
            SELECT
                id_producto,
                nombre,
                precio_unitario,
                stock_disponible,
                fecha_creacion
            FROM producto
            WHERE activo = 1
            ORDER BY fecha_creacion DESC
            LIMIT :limite
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /** Contar productos con stock bajo*/
    public function contarStockBajo(): int
    {
        $sql = "
            SELECT COUNT(*) AS total
            FROM producto
            WHERE activo = 1
            AND stock_disponible <= 5
            AND stock_disponible > 0
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return (int)$stmt->fetch()['total'];
    }
    

/** Registrar un nuevo producto*/
    public function crear(array $datos): bool
    {
        $sql = "
            INSERT INTO producto
            (
                nombre,
                descripcion,
                precio_unitario,
                stock_disponible,
                id_usuario
            )
            VALUES
            (
                :nombre,
                :descripcion,
                :precio,
                :stock,
                :usuario
            )
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':precio' => $datos['precio_unitario'],
            ':stock' => $datos['stock_disponible'],
            ':usuario' => 1
        ]);
    }

    /** Desactivar un producto (Soft Delete)*/
    public function desactivar(int $id): bool
    {
        $sql = "
            UPDATE producto
            SET activo = 0
            WHERE id_producto = :id
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $id
        ]);
    }

    /** Actualizar un producto*/
    public function actualizar(array $datos): bool
    {
        $sql = "
            UPDATE producto
            SET
                nombre = :nombre,
                descripcion = :descripcion,
                precio_unitario = :precio,
                stock_disponible = :stock
            WHERE id_producto = :id
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $datos['nombre'],
            ':descripcion' => $datos['descripcion'],
            ':precio' => $datos['precio_unitario'],
            ':stock' => $datos['stock_disponible'],
            ':id' => $datos['id_producto']
        ]);
    }

    /** Obtener un producto por su ID*/
    public function obtenerPorId(int $id): ?array
    {
        $sql = "
            SELECT
                id_producto,
                nombre,
                descripcion,
                precio_unitario,
                stock_disponible,
                estado
            FROM producto
            WHERE id_producto = :id
            AND activo = 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);
        $producto = $stmt->fetch();
        return $producto ?: null;
    }

}