<?php
require_once 'config/app.php';

$tituloPagina = ""; $paginaActual = "";
$descripcionPagina = "";

// $jsPagina = "js/archivo.js";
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

        </main>

        <!-- FOOTER -->
        <?php include 'includes/footer.php'; ?>

    </div>

</div>

</body>
</html>