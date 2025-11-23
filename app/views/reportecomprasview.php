<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php"; ?>
    <?php include_once "app/views/sections/logo.php"; ?>
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/style.css">
    <title>Reporte de ventas</title>
</head>
<body>
    <div class="container mt-5"> 
        <section id="menu"> 
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
            <h2><i class="bi bi-bar-chart-line"></i> Reporte de Compras</h2>
            <!-- Inicio de filtros -->
            <form class="row gy-2 gx-3 align-items-center" id="formFiltrosCompras">
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="t_proveedor_id_proveedor">Proveedor: </label>
                    <select name="t_proveedor_id_proveedor" id="t_proveedor_id_proveedor" class="form-select" required>
                        <!-- Opciones dinámicas cargadas desde reportecompras.js -->
                    </select>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="t_empleado_id_empleado">Empleado: </label>
                    <select name="t_empleado_id_empleado" id="t_empleado_id_empleado" class="form-select" required>
                        <!-- Opciones dinámicas cargadas desde reportecompras.js -->
                    </select>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="fecha_inicio">Fecha de inicio: </label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" required>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="fecha_fin">Fecha de fin: </label>
                    <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" required>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-primary boton-animado" id="btnViewReport">Ver Compras</button>
                      <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button> 
                </div>
            </form>
            <!-- Fin de filtros -->
            <!--Inicio cuerpo del reporte -->
            <div class="row">
                <iframe src="" frameborder="0" width="100%" height="400" id="frameReport"></iframe>
            </div>
            <!--Fin cuerpo del reporte -->
        </section>
    </div>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <script src="<?php echo URL;?>public_html/customjs/reportecompras.js"></script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section>
</body>
</html>


