<?php
// Verificar si el usuario es administrador  cambios
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<script>
    const userTipo = "<?= $_SESSION['user_tipo'] ?>";
    console.log("Usuario detectado en tipolinproductos.js:", userTipo); // Para depurar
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
    <title>Tipo productos</title>
</head>
<body>
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
            <!-- Listado de tipos de línea de productos -->
            <div id="contentList" class="mt-3">
                <h4>
                    <i class="bi bi-tags"></i>  
                    Tipos de Línea de Productos
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar"><i class="bi bi-plus-circle"></i> Agregar Tipo de Producto</button>
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnDetalle" onclick="window.location.href='<?php echo URL; ?>productos';" style="margin-right: 1cm;">
                        <i class="bi bi-box-seam"></i> Productos
                    </button>
                </h4>
                <hr class="mt-4">
                <!-- Tabla -->
                <table id="contentTable" class="table-bordered">
                    <thead>
                        <tr>
                            <th>Correlativo</th>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se cargarán los datos dinámicamente -->
                        <tr>
                            <td>
                                <button type="button" class="btn btn-primary"><i class="bi bi-pencil-square"></i></button>
                                <button type="button" class="btn btn-danger"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <!-- Fin de tabla -->
            </div>
            <!-- Fin de listado de tipos de línea de productos -->
            
            <!-- Formulario para tipos de línea de productos -->
            <div id="contentForm" class="mt-3 d-none">
            <div id="form-container">
                <!-- Cuerpo del formulario -->
                <form id="formTipolinProducto" class="form" enctype="multipart/form-data">
                <h2><i class="bi bi-box-seam"></i>  Tipo de Línea de Producto</h2>
                <hr>   
                <!-- Campo de nombre de línea de producto -->
                    <div class="row mb-3">
                        <label for="nombre_linproducto" class="col-sm-2 col-form-label">Nombre:</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nombre_linproducto" name="nombre_linproducto" required maxlength="35">
                            <input type="hidden" id="cod_tipolinproducto" name="cod_tipolinproducto" value="0">
                        </div>
                    </div>
                    <!-- Campo de descripción de línea de producto -->
                    <div class="row mb-3">
                        <label for="descripcion_linproducto" class="col-sm-2 col-form-label">Descripción:</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" id="descripcion_linproducto" name="descripcion_linproducto" required maxlength="55"></textarea>
                        </div>
                    </div>
                    <!-- Botones del formulario -->
                    <button type="button" id="btnCancelar" class="btn btn"><i class="bi bi-x-octagon-fill"></i> Cancelar</button>
                    <button type="submit" id="btnGuardar" class="btn btn-primary"><i class="bi bi-floppy-fill"></i> Guardar</button>
                    <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                </form>
                <!-- Fin del cuerpo del formulario -->
            </div>
            <!-- Fin de formulario de tipos de línea de productos -->
        </section>
    </div>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL;?>public_html/customjs/tipolinproductos.js"></script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section>
</body>
</html>


