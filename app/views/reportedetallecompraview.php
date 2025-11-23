<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <?php include_once "app/views/sections/css.php"; ?>
    <?php include_once "app/views/sections/logo.php"; ?>
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/style.css">
    <title>Reporte detalle compra</title>
</head>
<body>
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php"; ?>
        </section>

        <section id="contenido">
            <h2><i class="bi bi-bar-chart-line"></i> Reporte de Detalles de Compra</h2>

            <form class="row gy-2 gx-3 align-items-center">
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="t_producto_id_producto">Producto:</label>
                    <select id="t_producto_id_producto" class="form-select"></select>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="t_compra_id_compra">Compra:</label>
                    <select id="t_compra_id_compra" class="form-select"></select>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="mes">Mes:</label>
                    <select id="mes" class="form-select">
                        <option value="0">Todos</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i ?>"><?= date("F", mktime(0, 0, 0, $i, 10)) ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="fecha_inicio">Desde:</label>
                    <input type="date" id="fecha_inicio" class="form-control">
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="fecha_fin">Hasta:</label>
                    <input type="date" id="fecha_fin" class="form-control">
                </div>
                <div class="col-auto">
                    <button type="button" id="btnViewReportDetalle" class="btn btn-primary boton-animado">Ver Detalles</button>
                     <button type="button" class="btn btn-info" id="btnAyuda"> <i class="bi bi-info-circle-fill"></i> Ayuda</button> 
                </div>

            </form>

            <div class="row">
                <iframe id="frameReportDetalle" src="" width="100%" height="400" frameborder="0"></iframe>
            </div>
        </section>
    </div>

    <?php include_once "app/views/sections/scripts.php"; ?>
    <script src="<?php echo URL; ?>public_html/customjs/reportedetallecompra.js"></script>

    <section id="pie">
        <?php include_once "app/views/sections/footer.php"; ?>
    </section>
</body>
</html>
