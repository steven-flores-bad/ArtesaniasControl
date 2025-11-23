<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php";?>
    <?php include_once "app/views/sections/logo.php";?>
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/style.css">
    <title>Reporte detalle venta</title>
</head>
<body>
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
            <h2><i class="bi bi-bar-chart-line"></i> Reporte de Detalles de Venta</h2>
            <!-- Filtros -->
            <form class="row gy-2 gx-3 align-items-center" id="formFiltrosDetalleVentas">
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="t_producto_id_producto">Producto: </label>
                    <select name="t_producto_id_producto" id="t_producto_id_producto" class="form-select" required>
                        <!-- Opciones dinámicas cargadas desde reportedetalleventa.js -->
                    </select>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="t_venta_id_venta">Venta: </label>
                    <select name="t_venta_id_venta" id="t_venta_id_venta" class="form-select" required>
                        <!-- Opciones dinámicas cargadas desde reportedetalleventa.js -->
                    </select>
                    <div class="col-auto d-flex">
                    <label class="col-form-label" for="mes">Mes: </label>
                    <select name="mes" id="mes" class="form-select" required>
                        <option value="0">Todos</option>
                        <option value="1">Enero</option>
                        <option value="2">Febrero</option>
                        <option value="3">Marzo</option>
                        <option value="4">Abril</option>
                        <option value="5">Mayo</option>
                        <option value="6">Junio</option>
                        <option value="7">Julio</option>
                        <option value="8">Agosto</option>
                        <option value="9">Septiembre</option>
                        <option value="10">Octubre</option>
                        <option value="11">Noviembre</option>
                        <option value="12">Diciembre</option>
                    </select>
                </div>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-primary boton-animado" id="btnViewReportDetalle">Ver Detalles</button>
                     <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                </div>
            </form>
            <!-- Cuerpo del reporte -->
            <div class="row">
                <iframe src="" frameborder="0" width="100%" height="400" id="frameReportDetalle"></iframe>
            </div>
        </section>

    </div>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL;?>public_html/customjs/reportedetalleventa.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section>
</body>
</html>
