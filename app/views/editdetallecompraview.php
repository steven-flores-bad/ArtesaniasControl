<?php
//Verifica si el usuario es Administrador en PHP
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<script>
    const userTipo = "<?= $_SESSION['user_tipo'] ?>"; // Pasar el rol del usuario al JavaScript
    console.log("Usuario detectado en editdetallecompra.js:", userTipo); // Depuración
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php";?>
    <?php include_once "app/views/sections/logo.php";?>
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/style.css">
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/formularios.css">
    <title>Actualizar Detalle de Compra</title>
</head>
<body>
    <div class="container mt-5">
        <!-- Menú -->
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>

        <section id="contenido">
            <!-- Botón de regresar -->
            <div id="backButtonContainer" class="d-flex justify-content-start mb-3"> 
                <button type="button" class="btn btn-secondary btn-hover-primary" onclick="window.location.href='<?php echo URL; ?>detallecompras';">
                    <i class="bi bi-arrow-left-circle"></i> Regresar
                </button>
            </div>

            <!-- Formulario para actualizar detalle de compra -->
            <div id="contentForm" class="mt-3">
                <div id="form-container">
                    <form id="formEditDetalleCompra" class="form" enctype="multipart/form-data">
                        <h2><i class="bi bi-pencil-square"></i> Actualizar Detalle de Compra</h2>
                        <hr>

                        <!-- Producto relacionado -->
                        <div class="mb-3">
                            <label for="t_producto_id_producto" class="form-label">Producto:</label>
                            <select class="form-select" id="t_producto_id_producto" name="t_producto_id_producto" required>
                                <option value="">Seleccione un producto</option>
                                <!-- Datos cargados dinámicamente -->
                            </select>
                        </div>

                        <!-- Compra relacionada -->
                        <div class="mb-3">
                            <label for="t_compra_id_compra" class="form-label">Compra relacionada:</label>
                            <select class="form-select" id="t_compra_id_compra" name="t_compra_id_compra" required>
                                <option value="">Seleccione una compra</option>
                                <!-- Datos cargados dinámicamente -->
                            </select>
                            <input type="hidden" id="hidden_compra_id" name="hidden_compra_id">
                        </div>

                        <!-- Cantidad y Precio -->
                        <div class="row g-5 mb-3">
                            <div class="col-sm-4">
                                <label for="cantidad_det_compra" class="form-label">Cantidad de Unidades:</label>
                                <input type="number" class="form-control" id="cantidad_det_compra" name="cantidad_det_compra" required min="1">
                            </div>

                            <div class="col-sm-4">
                                <label for="precio_det_compra" class="form-label">Precio por Unidad:</label>
                                <input type="number" class="form-control" id="precio_det_compra" name="precio_det_compra" required min="0.01" step="0.01">
                            </div>
                        </div>

                        <!-- Campo oculto para ID -->
                        <input type="hidden" id="cod_det_compra" name="cod_det_compra">

                        <!-- Botones -->
                        <div class="mt-4">
                            <button type="submit" id="btnGuardar" class="btn btn-dark">
                                <i class="bi bi-floppy-fill"></i> Guardar Cambios
                            </button>
                            <button type="button" id="btnCancelar" class="btn btn-dark">
                                <i class="bi bi-x-octagon-fill"></i> Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>

    <!-- Scripts -->
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <script>const URL = '<?php echo URL; ?>';</script>
    <script src="<?php echo URL; ?>public_html/customjs/editdetallecompra.js"></script> <!-- JS específico -->
    <!-- Footer -->
    <section id="pie">
        <?php include_once "app/views/sections/footer.php";?>
    </section>
</body>
</html>
