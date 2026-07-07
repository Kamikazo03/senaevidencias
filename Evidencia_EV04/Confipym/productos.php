<?php
require_once 'config/app.php';

$paginaActual = "productos";

$jsPagina = "assets/js/productos.js";
?>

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

        <div class="crud-layout">

            <!-- =========================
                COLUMNA IZQUIERDA
            ========================== -->
            <aside class="crud-sidebar">
                <section class="form-card sticky-card">
                    <div class="card-title">
                        <h2 id="tituloFormulario">🧁 Registrar producto</h2>
                        <p id="descripcionFormulario">
                           Complete la información del producto para agregarlo al inventario.
                        </p>
                    </div>
                    <form id="formProducto">
                        <input type="hidden" id="idProducto" value="">

                    <!-- Nombre -->
                        <div class="form-group">
                            <label for="nombre">Nombre del producto</label>
                            <input
                                id="nombre"
                                name="nombre"
                                type="text"
                                placeholder="Ej: Cheesecake de Fresa"
                                required>
                        </div>

                    <!-- Descripción -->
                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <textarea
                                id="descripcion"
                                name="descripcion"
                                rows="4"
                                placeholder="Describe brevemente el producto..."></textarea>
                        </div>

                    <!-- Precio y Stock -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="precio">Precio</label>
                                <input
                                    id="precio"
                                    name="precio"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    placeholder="$"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="stock">Stock</label>
                                <input
                                    id="stock"
                                    name="stock"
                                    type="number"
                                    min="0"
                                    placeholder="0"
                                    required>
                            </div>
                        </div>

                    <!-- BOTONES -->
                        <div class="buttons">
                            <button
                                id="btnGuardar"
                                type="submit"
                                class="btn-primary">
                                Guardar Producto
                            </button>
                            <button
                                id="btnCancelar"
                                type="button"
                                class="btn-secondary">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </section>
            </aside>

            <!-- =========================
                COLUMNA DERECHA
            ========================== -->

            <section class="crud-content">

                <section class="table-card">
                    <div class="card-title">
                        <h2>📦 Productos registrados</h2>
                        <p>
                            Consulta los productos almacenados en el sistema.
                        </p>
                    </div>

                    <div id="tablaProductos">
                        <p style="padding:30px;text-align:center;color:#888;">
                            Cargando productos...
                        </p>
                    </div>
                </section>
            </section>
        </div>
    </main>

        <!-- FOOTER -->
        <?php include 'includes/footer.php'; ?>

    </div>

</div>

</body>
</html>