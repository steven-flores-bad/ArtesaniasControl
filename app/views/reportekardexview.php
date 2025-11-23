<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte KARDEX</title>
    <?php include_once "app/views/sections/css.php"; ?>
    <?php include_once "app/views/sections/logo.php"; ?>
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/style.css">
</head>
<body>
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php"; ?>
        </section>

        <section id="contenido">
            <h2><i class="bi bi-list-columns-reverse"></i> Reporte de Movimientos de KARDEX</h2>

            <!-- Filtros -->
            <form class="row gy-2 gx-3 align-items-center" id="formFiltrosKardex">
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="producto">ID producto a buscar:</label>
                    <input type="text" class="form-control" id="producto" name="producto" placeholder="Ej. 00001" required>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="fecha_inicio">Fecha inicio:</label>
                    <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
                </div>
                <div class="col-auto d-flex">
                    <label class="col-form-label" for="fecha_fin">Fecha fin:</label>
                    <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-primary boton-animado" id="btnViewReport">Ver Movimientos</button>
                     <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                </div>
            </form>

            <!-- Contenedor del reporte -->
            <div class="row mt-4">
                <iframe src="" frameborder="0" width="100%" height="450px" id="frameReport"></iframe>
            </div>
        </section>

        <section id="pie">
            <?php include_once "app/views/sections/footer.php"; ?>
        </section>
    </div>

    <?php include_once "app/views/sections/scripts.php"; ?>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <script src="<?php echo URL; ?>public_html/customjs/reportekardex.js"></script>
</body>
</html>
