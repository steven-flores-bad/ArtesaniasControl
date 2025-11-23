<?php
// Verificar si el usuario es administrador  cambios
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<script>
    const userTipo = "<?= $_SESSION['user_tipo'] ?>";
    console.log("Usuario detectado en productos.js:", userTipo); // Para depurar los roles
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
    <title>Productos</title>
</head>
<body>
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
             <!-- Botón de regresar -->
             <div id="backButtonContainer" class="d-flex justify-content-start mb-3"> 
            <button type="button" class="btn btn-success float-end boton-animado" onclick="window.location.href='<?php echo URL; ?>tipolinproductos';">
            <i class="bi bi-arrow-left-circle"></i> Regresar
            </button>
            </div>
            <!-- Listado de productos -->
            <div id="contentList" class="mt-3">
                <h4>
                    <i class="bi bi-box-seam"></i>  
                    Productos
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar"><i class="bi bi-plus-circle"></i> Agregar Producto</button>
                </h4>
                <hr class="mt-4"> 
                <!-- Tabla -->
                <!-- Tabla con scroll horizontal -->
        <div style="overflow-x: auto; width: 100%;">
            <table id="contentTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>Correlativo</th>
                        <th>ID del producto</th>
                        <th>Nombre del producto</th>
                        <th>Material del producto</th>
                        <th>Proceso de fabricación</th>
                        <th>Existencia</th>
                        <th>Codigo de línea de producto</th>
                        <th>Línea de producto</th>
                        <th>Identificador del proveedor</th>
                        <th>Proveedor</th>
                        <th>Foto del Producto</th>
                        <th>Foto Trasera</th>
                        <th>Acciones</th>
                    </tr>
                        </thead>

                    <tbody>
                        <!-- Aquí se cargarán los datos dinámicamente -->
                        <tr>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm product-btn">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm product-btn">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                        </tr>
                    </tbody>
                </table>
            </div> 
                <!-- Fin de tabla -->
            </div>
            <!-- Fin de listado de productos -->
            
            <!-- Formulario para productos -->            
            <!-- ****PARTE MODIFICADA PARA EL NUEVO CAMPO DE LA IMAGEN****  -->
            <div id="contentForm" class="mt-3 d-none">
            <div id="form-container" class="container-fluid px-4">
            <div class="card p-5 mx-auto" style="max-width: 1350px; width: 100%;">
                <h4 class="text-center mb-4 display-6"><i class="bi bi-box-seam"></i> Registrar producto</h4>
                <hr>

                <!-- Aquí comienza el cambio clave: hacemos del form un row -->
                <form id="formProducto" class="row gx-5 justify-content-center" enctype="multipart/form-data">
                <!-- Columna izquierda: campos de texto -->
                <div class="col-lg-8">
                    <div class="mb-4">
                    <label for="nombre_producto" class="form-label fs-5">Nombre del producto:</label>
                    <input type="text" class="form-control form-control-lg" id="nombre_producto" name="nombre_producto" required>
                    <input type="hidden" id="id_producto" name="id_producto" value="0">
                    </div>

                    <div class="mb-4">
                    <label for="material_producto" class="form-label fs-5">Material del producto:</label>
                    <input type="text" class="form-control form-control-lg" id="material_producto" name="material_producto">
                    </div>

                    <div class="mb-4">
                    <label for="t_proveedor_id_proveedor" class="form-label fs-5">Proveedor:</label>
                    <select class="form-select form-select-lg" id="t_proveedor_id_proveedor" name="t_proveedor_id_proveedor" required>
                        <option value="">Seleccione un proveedor</option>
                    </select>
                    </div>

                    <div class="mb-4">
                    <label for="t_tipolinproducto_cod_tipolinproducto" class="form-label fs-5">Línea del producto:</label>
                    <select class="form-select form-select-lg" id="t_tipolinproducto_cod_tipolinproducto" name="t_tipolinproducto_cod_tipolinproducto" required>
                        <option value="">Seleccione una línea</option>
                    </select>
                    </div>

                    <div class="row mb-4">
                    <div class="col-md-6">
                        <label for="existencia_producto" class="form-label fs-5">Existencia del producto</label>
                        <input type="number" class="form-control form-control-lg" id="existencia_producto" name="existencia_producto" required min="1">
                    </div>
                    <div class="col-md-6">
                        <label for="proceso_de_fabricacion" class="form-label fs-5">Proceso de fabricación:</label>
                        <select name="proceso_de_fabricacion" id="proceso_de_fabricacion" class="form-select form-select-lg">
                        <option value="1">Hecho manualmente</option>
                        <option value="0">Hecho en fábrica</option>
                        </select>
                    </div>
                    </div>
                </div>

                <!-- Columna derecha: imágenes -->
                <div class="col-lg-4">
                    <h5 class="text-center mb-4" style="font-weight: bold;">Imágenes del producto</h5>

                    <!-- Imagen frontal -->
                    <div class="mb-4 text-center">
                        <label class="form-label fs-5">Imagen frontal:</label>
                        <div class="border p-2 bg-light rounded mx-auto" style="width: 200px; height: 200px;">
                        <img id="previewImagen" src="#" alt="Frontal" class="img-fluid d-none" style="max-height: 100%; max-width: 100%;">
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" onclick="document.getElementById('foto_producto_file').click()">Seleccionar imagen frontal</button>
                        <input type="file" id="foto_producto_file" name="foto_producto" accept="image/*" class="d-none">
                        <input type="hidden" id="foto_producto" name="foto_producto">
                        <!-- el botón para quitar -->
                         <button type="button" id="btnQuitarFrontal" class="btn btn-danger btn-sm mt-2 d-none" onclick="quitarImagenFrontal()">Quitar imagen frontal</button>
                    </div>

                    <!-- Imagen trasera -->
                    <div class="mb-4 text-center">
                        <label class="form-label fs-5">Imagen trasera:</label>
                        <div class="border p-2 bg-light rounded mx-auto" style="width: 200px; height: 200px;">
                        <img id="previewImagenTrasera" src="#" alt="Trasera" class="img-fluid d-none" style="max-height: 100%; max-width: 100%;">
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" onclick="document.getElementById('foto_producto_trasera_file').click()">Seleccionar imagen trasera</button>
                        <input type="file" id="foto_producto_trasera_file" name="foto_producto_trasera" accept="image/*" class="d-none">
                        <input type="hidden" id="foto_producto_trasera" name="foto_producto_trasera">
                        <!-- el botón para quitar -->
                        <button type="button" id="btnQuitarTrasera" class="btn btn-danger btn-sm mt-2 d-none" onclick="quitarImagenTrasera()">Quitar imagen trasera</button>

                    </div>
                </div>

                <!-- Botones -->
                <div class="col-12 text-center mt-5">
                        <button type="button" id="btnCancelar" class="btn btn-danger btn-lg me-3">
                        <i class="bi bi-x-octagon-fill"></i> Cancelar
                        </button>
                        <button type="submit" id="btnGuardar" class="btn btn-primary btn-lg">
                        <i class="bi bi-floppy-fill"></i> Guardar
                        </button>
                        <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                    </div>
                    </form>
                </div>
            </div>

            <!-- FIN DE LA PARTE MODIFICADA PARA EL NUEVO CAMPO DE LA IMAGEN  -->
            
            <script>
                function previewImage(event) {
                    const input = event.target;
                    const preview = document.getElementById('previewImagen');
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            preview.classList.remove('d-none');
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            </script>
    <!-- Fin del formulario -->
        </section>
    </div>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL;?>public_html/customjs/productos.js"></script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section>
</body>
</html>
