<?php
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Logs del Sistema</title>
    <?php include_once "app/views/sections/css.php"; ?>
    <?php include_once "app/views/sections/logo.php"; ?>
    <link rel="stylesheet" href="public_html/css/style.css">
    <link rel="stylesheet" href="public_html/css/formularios.css">

    <!-- Estilos personalizados para los datos del log -->
    <style>
    .log-json {
        font-family: 'Verdana', sans-serif;
        font-size: 14px;
        white-space: pre-line;
        padding: 8px;
        border-radius: 4px;
        color:rgb(0, 0, 0);
        }
    </style>

</head>
<body>
<div class="container mt-5">
    <section id="menu">
        <?php include_once "app/views/sections/menu.php"; ?>
    </section>

    <section id="contenido">
         
        <h4><i class="bi bi-clipboard-data"></i> Bitácora de Cambios</h4>
        <hr>
            <div class="d-flex justify-content-end mb-2">
            <button type="button" class="btn btn-info btn-sm" id="btnAyuda">
                <i class="bi bi-info-circle-fill"></i> Ayuda
            </button>
        </div>
        
        <div class="table-responsive">
            <table id="tablaLogs" class="table table-bordered table-hover text-center">
                <thead style="background-color: #0b3d91; color: white;">
                    <tr>
                        <th>ID</th>
                        <th>Modulo Afectado</th>
                        <th>ID Registro</th>
                        <th>Operación</th>
                        <th>Datos Anteriores</th>
                        <th>Datos Nuevos</th>
                        <th>Fecha</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Datos se cargan desde JS -->
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php include_once "app/views/sections/scripts.php"; ?>
<script src="<?php echo URL; ?>public_html/customjs/logoperaciones.js"></script>

<section id="pie">
    <?php include_once "app/views/sections/footer.php"; ?>
</section>
</body>
</html>
