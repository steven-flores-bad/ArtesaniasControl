<?php
//Verifica si el usuario es Administrador en PHP
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<script>
    const userTipo = "<?= $_SESSION['user_tipo'] ?>"; // Pasar el rol del usuario al JavaScript
    console.log("Usuario detectado en compras.js:", userTipo); // Depuración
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
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/botonesAnimados.css">

    <title>Compras</title>
</head>
<body>
    <div class="container mt-5">    
    <!-- Menú principal -->
    <section id="menu">
        <?php include_once "app/views/sections/menu.php"; ?>
    </section>
    
    <!-- Contenido principal --> 
        <section id="contenido">
            <!-- Listado de compras -->
            <div id="contentList" class="mt-3">
               <h4>
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar"
                    onclick="window.location.href='<?php echo URL; ?>detallecompras?modo=agregar';">
                    <i class="bi bi-plus-circle-fill"></i> Agregar compra
                    </button>
                    <i class="bi bi-bag"></i>Compras
                    <button type="button" class="btn btn-info float-end boton-animado" id="btnDetalle"
                        onclick="window.location.href='<?php echo URL; ?>detallecompras';" style="margin-right: 1cm;">
                        <i class="bi bi-calendar-plus-fill"></i> Detalle de compras
                    </button>
                </h4>
                <hr class="mt-4">
                <!-- Tabla -->
                <table id="contentTable" class="table-bordered">
                    <thead>
                        <tr>
                            <th>Correlativo</th>
                            <th>ID compra</th>
                            <th>Fecha de Compra</th>
                            <th>Total Compra</th>
                            <th>Proveedor</th>
                            <th>Empleado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se cargarán dinámicamente los datos desde compras.js -->
                        <tr>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i></button>
                                <button type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody> 
                </table>
                <!-- Fin de tabla -->
            </div>
            <!-- Formulario de compras -->
            <div id="contentForm" class="mt-3 d-none"> 
                <div id="form-container">
                    <form id="formCompra" class="form" enctype="multipart/form-data">
                        <h2><i class="bi bi-bag"></i> Registrar Compra</h2>
                        <hr>
                        <div class="row mb-3">
                        <div class="col-sm-5">
                            <label for="fecha_compra" class="form-label">Fecha de Compra:</label>
                            <input type="date" class="form-control" id="fecha_compra" name="fecha_compra" required>
                            <input type="hidden" id="id_compra" name="id_compra" value="0">
                        </div>
                        <div class="col-sm-3">
                            <label for="total_compra" class="form-label">Total Compra:</label>
                            <input type="number" class="form-control" id="total_compra" name="total_compra" required min="0.01" step="0.01" max="999.99" readonly>
                        </div>
                    </div>
                        <div class="mb-3">
                            <label for="t_proveedor_id_proveedor" class="form-label">Proveedor:</label>
                            <div class="col-sm-8">
                                <select class="form-select" id="t_proveedor_id_proveedor" name="t_proveedor_id_proveedor" required>
                                    <option value="">Seleccione un proveedor</option>
                                    <!-- Aquí se cargaran los datos dinamicamente desde compras.js para el proveedor que le vende al negocio-->
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="t_empleado_id_empleado" class="form-label">Empleado</label>
                            <div class="col-sm-8">
                                <select class="form-select" id="t_empleado_id_empleado" name="t_empleado_id_empleado" required>
                                    <option value="">Seleccione un empleado</option>
                                    <!-- Aquí se cargaran los datos dinamicamente desde compras.js para el empleado que registra la compra -->
                                </select>
                            </div>
                        </div>
                        <button type="button" id="btnCancelar" class="btn btn-dark"><i class="bi bi-x-octagon-fill"></i> Cancelar</button>
                        <button type="submit" id="btnGuardar" class="btn btn-dark"><i class="bi bi-floppy-fill"></i> Guardar</button>
                    </form>
                </div>
            </div>
            <!-- Fin de formulario de compras -->
        </section>
    </div>

    <!-- Pie de página -->
    <section id="pie">
        <?php include_once "app/views/sections/footer.php"; ?>
    </section>

    <!-- Scripts -->
    <?php include_once "app/views/sections/scripts.php"; ?>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <script src="<?php echo URL; ?>public_html/customjs/compras.js"></script>
</body>
</html>
