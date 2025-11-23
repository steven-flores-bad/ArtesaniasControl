<?php
//Verifica si el usuario es Administrador en PHP
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<script>
    const userTipo = "<?= $_SESSION['user_tipo'] ?>"; // Pasar el rol del usuario al JavaScript
    console.log("Usuario detectado en venta.js:", userTipo); // Depuración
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
    <title>Ventas</title>
</head>
<body> 
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
            <!-- Listado de ventas -->
            <div id="contentList" class="mt-3"> 
                <h4>
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar"
                    onclick="window.location.href='<?php echo URL; ?>detalleventa?modo=agregar';">
                    <i class="bi bi-plus-circle-fill"></i> Agregar venta
                    </button>
                    <i class="bi bi-cart-check"></i> Ventas
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnDetalle"
                    onclick="window.location.href='<?php echo URL; ?>detalleventa';" style="margin-right: 1cm;">
                    <i class="bi bi-calendar-plus-fill"></i> Detalle de ventas
                    </button>
                </h4>
                <hr class="mt-4">
                <!-- Tabla -->
                <table id="contentTable" class="table-bordered">
                    <thead>
                        <tr>
                        <th>ID Venta</th>
                            <th>Fecha de Venta</th>
                            <th>Total Venta</th>
                            <th>Cliente (ID - Nombre)</th>
                            <th>Empleado (ID - Nombre)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
 
            <!-- Formulario de ventas -->
            <div id="contentForm" class="mt-3 d-none">
            <div id="form-container">
                <form id="formVenta" class="form" enctype="multipart/form-data">
                <h2><i class="bi bi-cart-check"></i> Registrar venta</h2>
                <hr>
                <div class="row mb-3">
                <div class="col-sm-5">
                    <label for="fecha_venta" class="form-label">Fecha de Venta</label>
                    <input type="date" class="form-control" id="fecha_venta" name="fecha_venta" required>
                    <input type="hidden" id="id_venta" name="id_venta" value="0">
                </div>
                <div class="col-sm-3">
                    <label for="total_venta" class="form-label">Total Venta</label>
                    <input type="number" class="form-control" id="total_venta" name="total_venta" required step="0.01" max="999" min="0" readonly>
                </div>
                    </div>
                    <div class="mb-3">
                        <label for="t_cliente_id_cliente" class="form-label">Cliente(opcional)</label>
                        <div class="col-sm-8">
                            <select class="form-select" id="t_cliente_id_cliente" name="t_cliente_id_cliente">
                                <option value="">Seleccione un cliente</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="t_empleado_id_empleado" class="form-label">Empleado</label>
                        <div class="col-sm-8">
                            <select class="form-select" id="t_empleado_id_empleado" name="t_empleado_id_empleado" required>
                                <option value="">Seleccione un empleado</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" id="btnCancelar" class="btn btn-dark"><i class="bi bi-x-octagon-fill"></i> Cancelar</button>
                    <button type="submit" id="btnGuardar" class="btn btn-dark"><i class="bi bi-floppy-fill"></i> Guardar</button>
                </form>
            </div>
        </section>
    </div>

    <section id="pie">
        <?php include_once "app/views/sections/footer.php";?>
    </section>

    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL;?>public_html/customjs/venta.js"></script>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
</body>
</html>
