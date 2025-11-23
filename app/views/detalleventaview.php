<?php
//Verifica si el usuario es Administrador en PHP
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<script>
    const userTipo = "<?= $_SESSION['user_tipo'] ?>"; // Pasar el rol del usuario al JavaScript
    console.log("Usuario detectado en detalleventa.js:", userTipo); // Depuración
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php"; ?>
    <?php include_once "app/views/sections/logo.php"; ?>
    <link rel="stylesheet" href="public_html/css/style.css">
    <link rel="stylesheet" href="public_html/css/formularios.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <title>Detalle de Ventas</title>
</head>
<body>
    <div class="container mt-5">
        <!-- Sección del menú -->
        <section id="menu">
            <?php include_once "app/views/sections/menu.php"; ?>
        </section>

        <!-- Contenido principal -->
        <section id="contenido">
            <!-- Botón de regresar -->
            <div id="backButtonContainer" class="d-flex justify-content-start mb-3">
                <button type="button" class="btn btn-success float-end boton-animado" onclick="window.location.href='<?php echo URL; ?>venta';">
                    <i class="bi bi-arrow-left-circle"></i> Regresar
                </button>
            </div>

            <!-- Listado de detalles de ventas -->
            <div id="contentList" class="mt-3">
                <h4>
                    <i class="bi bi-cart-check"></i>  
                    Detalles de Ventas
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar">
                        <i class="bi bi-plus-circle-fill"></i> Agregar venta
                    </button>
                </h4>
                <hr class="mt-4">
                <!-- Tabla -->
                <table id="contentTable" class="table table-bordered">
                    <thead>
                 <tr>
                    <th>Correlativo</th>
                    <th>Código Detalle</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Descuento</th>
                    <th>Producto</th>
                    <th>ID Venta</th>
                    <th>Acciones</th>
                </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se cargarán los registros dinámicamente -->
                    </tbody>
                </table>
            </div>
            <!-- Fin del listado de detalles de ventas -->

            <!-- Formulario de detalles de ventas -->
            <div id="contentForm" class="mt-3 d-none">
                <div id="form-container">
                    <form id="formDetalleVenta" class="form" enctype="multipart/form-data">
                        <h2><i class="bi bi-cart-check"></i> Detalle ventas</h2>
                        <hr>
                        <!-- Contenedor de productos dinámicos -->
                        <div id="productos-container">
                            <!-- Producto base que será clonado dinámicamente -->
                            <div class="producto-item row mb-3 border p-3">
                                <div class="col-md-4">
                                    <label for="t_producto_id_producto" class="form-label">Producto:</label>
                                    <select class="form-select" name="t_producto_id_producto[]" required>
                                        <option value="">Seleccione un producto</option>
                                        <!-- Se cargarán los productos dinámicamente -->
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label for="cantidad_det_venta" class="form-label">Cantidad:</label>
                                    <input type="number" class="form-control" name="cantidad_det_venta[]" required min="1">
                                    <input type="hidden" id="cod_det_venta" name="cod_det_venta" value="0">
                                </div>
                                <div class="col-md-2">
                                    <label for="precio_det_venta" class="form-label">Precio:</label>
                                    <input type="number" class="form-control" name="precio_det_venta[]" required min="0.01" step="0.01">
                                </div>
                                <div class="col-md-2">
                                    <label for="descuento_aplicado" class="form-label">Descuento (%):</label>
                                    <input type="number" class="form-control" name="descuento_aplicado[]" min="0" max="100" step="0.01">
                                </div>
                                <div class="col-md-1 d-flex align-items-end">
                                    <button type="button" class="btn btn-danger btn-sm remove-producto" style="margin-left: 30px;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <?php include_once "app/views/sections/form_venta.php"; ?>

                        <div class="d-flex justify-content-center my-4">
                                <button type="button" class="btn btn-info" id="btnAyuda">
                                    <i class="bi bi-info-circle-fill"></i> Ayuda
                                </button>
                        </div>
                        
                        <!-- probando el error de guardar
                       <input type="hidden" name="t_venta_id_venta" id="t_venta_id_venta" value="">-->
</form>
                    </form>
                </div>
            </div>
            <!-- Fin del formulario de detalles de ventas -->
        </section>
    </div>

    <!-- Scripts -->
    <?php include_once "app/views/sections/scripts.php"; ?>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <script src="<?php echo URL;?>public_html/customjs/detalleventa.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>const URL = '<?php echo URL; ?>';</script>
    <section id="pie">
        <?php include_once "app/views/sections/footer.php"; ?>
    </section>
</body>
</html>
