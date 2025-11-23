<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php";?>
    <?php include_once "app/views/sections/logo.php";?>
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/style.css">
    <title>Reporte de venta</title>
</head>
<body>
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
            <h2><i class="bi bi-bar-chart-line"></i> Reporte de Ventas</h2>
            <!-- Filtros -->
            <form class="row gy-2 gx-3 align-items-center" id="formFiltrosVentas">
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="t_cliente_id_cliente">Cliente: </label>
                    <select name="t_cliente_id_cliente" id="t_cliente_id_cliente" class="form-select" required>
                        <!-- Opciones dinámicas cargadas desde reporteventa.js -->
                    </select>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="t_empleado_id_empleado">Empleado: </label>
                    <select name="t_empleado_id_empleado" id="t_empleado_id_empleado" class="form-select" required>
                        <!-- Opciones dinámicas cargadas desde reporteventa.js -->
                    </select>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="filtro_mes">Mes: </label>
                    <select name="filtro_mes" id="filtro_mes" class="form-select">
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
               
                    <div class="col-auto">
                        <button type="button" class="btn btn-info me-2" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                        <button type="button" class="btn btn-success float-end boton-animado" id="btnViewReport">Ver Ventas</button>
                    
                    </div>

            </form>
            <!-- Cuerpo del reporte -->
            <div class="row">
                <iframe src="" frameborder="0" width="100%" height="400" id="frameReport"></iframe>
            </div>
        </section>
    </div>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL;?>public_html/customjs/reporteventa.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section>
</body>
</html>

