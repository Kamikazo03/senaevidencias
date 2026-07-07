<?php
require_once 'config/app.php';

require_once 'app/Controllers/ProductoController.php';
$productoController = new ProductoController();
$totalProductos = $productoController->contarProductos();
$ultimosProductos = $productoController->listarUltimosProductos();
$totalStockBajo = $productoController->contarStockBajo();

$paginaActual = "dashboard";?>

<!DOCTYPE html>
<html lang="es">

<head>
    <?php include 'includes/head.php'; ?>
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <?php include 'includes/sidebar.php'; ?>

    <!-- CONTENIDO -->
    <div class="content">

        <!-- TOPBAR -->
        <?php include 'includes/topbar.php'; ?>

        <!-- MAIN -->
        <main class="main">

            <!-- CARDS -->
            <section class="cards">

                <div class="card">
                    <h3>Productos</h3>
                    <p><?= $totalProductos ?></p>
                </div>

                <div class="card">
                    <h3>Ventas</h3>
                    <p>8</p>
                </div>

                <div class="card">
                    <h3>Ingresos</h3>
                    <p>$430.000</p>
                </div>

                <div class="card">
                    <h3>Stock Bajo</h3>
                    <p><?= $totalStockBajo ?></p>
                </div>

            </section>

            <!-- TABLA -->
            <section class="table-section">

                <h2>Últimos Productos</h2>

                <table>

                    <thead>

                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Disponibilidad</th>
                        </tr>

                    </thead>

                    <tbody>
                    <?php foreach ($ultimosProductos as $producto): ?>                  
                    <tr>
                        <td><?= htmlspecialchars($producto['nombre']) ?></td>
                        <td>$<?= number_format($producto['precio_unitario'], 0, ',', '.') ?></td>
                        <td><?= $producto['stock_disponible'] ?></td>
                        <td>
                            <span class="badge <?= strtolower(str_replace(' ', '-', $producto['estado'])) ?>">
                                <?= $producto['estado'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>

                </table>

            </section>

        </main>

        <!-- FOOTER -->
        <?php include 'includes/footer.php'; ?>

    </div>

</div>

</body>
</html>