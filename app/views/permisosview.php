<?php
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
if (!$esAdministrador) {
    header('Location: ' . URL . 'dashboard');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitudes de Permiso</title>
    <?php include_once "app/views/sections/logo.php"; ?>
    <?php include_once "app/views/sections/css.php"; ?>
    <link rel="stylesheet" href="public_html/css/style.css">
</head>
<body>
<div class="container mt-5">

    <!-- MENÚ SUPERIOR -->
    <section id="menu">
        <?php include_once "app/views/sections/menu.php"; ?>
    </section>

    <!-- CONTENIDO PRINCIPAL -->
    <section id="contenido">
        <h2><i class="bi bi-shield-lock"></i> Solicitudes de Permiso</h2>
        <hr>

        <!-- FILTROS -->
        <div class="mb-3 d-flex gap-3 flex-wrap">
            <select id="filtroModulo" class="form-select" style="max-width: 200px;">
                <option value="">Todos los módulos</option>
                <option value="productos">Productos</option>
                <option value="clientes">Clientes</option>
                <option value="proveedores">Proveedores</option>
                <option value="compras">Compras</option>
                <option value="ventas">Ventas</option>
                <option value="tipolinproductos">Tipos de Línea Productos</option>
                <option value="detallecompra">Detalle de Compras</option>
                <option value="detalleventa">Detalle de Ventas</option>
            </select>

            <select id="filtroEstado" class="form-select" style="max-width: 200px;">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="aceptado">Aceptado</option>
                <option value="rechazado">Rechazado</option>
            </select>

            <input type="text" id="filtroUsuario" class="form-control" placeholder="Buscar por ID o nombre usuario" style="max-width: 200px;">
            <button onclick="cargarPermisos()" class="btn btn-primary boton-animado">Filtrar</button>
             <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
        </div>

        <!-- TABLA -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle text-center" id="tablaPermisos" style="min-width: 1000px;">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Usuario</th>
                        <th>Módulo</th>
                        <th>Registro</th>
                        <th>Acción</th>
                        <th>Fecha solicitud</th>
                        <th>Fecha expiración</th>
                        <th>Estado</th>
                        <th>Opciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </section>

    <!-- SCRIPTS -->
    <?php include_once "app/views/sections/scripts.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= URL ?>public_html/customjs/permisos.js"></script>
    <script src="<?= URL ?>public_html/customjs/menu.js"></script>

    
</div>
    <!-- PIE DE PÁGINA -->
    <section id="pie">
        <?php include_once "app/views/sections/footer.php"; ?>
    </section>
</body>
</html>
