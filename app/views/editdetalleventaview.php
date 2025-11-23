<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php";?>
    <?php include_once "app/views/sections/logo.php";?>
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/style.css">
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/formularios.css">
    <title>Actualizar Detalle de Venta</title>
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
                <button type="button" class="btn btn-secondary btn-hover-primary" onclick="window.location.href='<?php echo URL; ?>detalleventa';">
                    <i class="bi bi-arrow-left-circle"></i> Regresar
                </button>
            </div>

            <!-- Formulario para actualizar detalle de venta -->
            <div id="contentForm" class="mt-3">
                <div id="form-container">
                    <form id="formEditDetalleVenta" class="form" enctype="multipart/form-data">
                        <h2><i class="bi bi-pencil-square"></i> Actualizar Detalle de Venta</h2>
                        <hr>

                        <!-- Venta relacionada -->
                        <div class="mb-3">
                            <label for="t_venta_id_venta" class="form-label">Venta relacionada:</label>
                            <select class="form-select" id="t_venta_id_venta" name="t_venta_id_venta" required>
                                <option value="">Seleccione una venta</option>
                                <!-- Datos cargados dinámicamente -->
                            </select>
                            <input type="hidden" id="hidden_venta_id" name="hidden_venta_id">
                        </div>

                        <!-- Producto relacionado -->
                        <div class="mb-3">
                            <label for="t_producto_id_producto" class="form-label">Producto:</label>
                            <select class="form-select" id="t_producto_id_producto" name="t_producto_id_producto" required>
                                <option value="">Seleccione un producto</option>
                                <!-- Datos cargados dinámicamente -->
                            </select>
                        </div>

                        <!-- Cantidad, Precio, Descuento y Precio Final -->
                        <div class="row g-5 mb-3">
                            <div class="col-sm-3">
                                <label for="cantidad_det_venta" class="form-label">Cantidad:</label>
                                <input type="number" class="form-control" id="cantidad_det_venta" name="cantidad_det_venta" required min="1">
                            </div>

                            <div class="col-sm-3">
                                <label for="precio_det_venta" class="form-label">Precio por Unidad:</label>
                                <input type="number" class="form-control" id="precio_det_venta" name="precio_det_venta" required min="0.01" step="0.01">
                            </div>

                            <div class="col-sm-3">
                                <label for="descuento_aplicado" class="form-label">Descuento (%):</label>
                                <input type="number" class="form-control" id="descuento_aplicado" name="descuento_aplicado" min="0" max="100" step="0.01">
                            </div>

                            <div class="col-sm-3">
                                <label for="precio_final" class="form-label">Precio Final:</label>
                                <input type="number" class="form-control" id="precio_final" name="precio_final" readonly>
                            </div>
                        </div>

                        <!-- Campo oculto para ID -->
                        <input type="hidden" id="cod_det_venta" name="cod_det_venta">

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
    <script src="<?php echo URL; ?>public_html/customjs/editdetalleventa.js"></script> <!-- JS específico -->
    
    <!-- Footer -->
    <section id="pie">
        <?php include_once "app/views/sections/footer.php";?>
    </section>
</body>
</html>
