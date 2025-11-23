<?php
//Verifica si el usuario es Administrador en PHP
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<script>
    const userTipo = "<?= $_SESSION['user_tipo'] ?>"; // Pasar el rol del usuario al JavaScript
    console.log("Usuario detectado en proveedores.js:", userTipo); // Depuración
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/logo.php";?>
    <?php include_once "app/views/sections/css.php";?>
    <link rel="stylesheet" href="public_html/css/style.css">
    <link rel="stylesheet" href="public_html/css/formularios.css">
    <title>Proveedores</title>
</head>
<body>
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
             <!-- Listado de proveedores -->
             <div id="contentList" class="mt-3">
                    <h4>
                        <i class="bi bi-truck"></i>  
                        Proveedores
                        <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar"><i class="bi bi-plus-circle"></i> Agregar Proveedor</button>
                    </h4>
                    <hr class="mt-4">
                    <!-- Tabla -->
                        <table id="contentTable" class="table-bordered">
                            <thead>
                                <tr>
                                    <th>Correlativo</th>
                                    <th>ID_Unico</th>
                                    <th>Nombre del Proveedor</th>
                                    <th>Dirección</th>
                                    <th>Teléfono</th>
                                    <th>&nbsp;</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Aquí podrías cargar dinámicamente los datos de la base de datos -->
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
            <!-- Fin de listado de proveedores -->
            <!-- Formulario de proveedores -->
             <div id="contentForm" class="mt-3 d-none">
                <!-- Cuerpo del formulario -->
                <div id="form-container">
                    <form id="formProveedor" class="form" enctype="multipart/form-data">
                    <h2><i class="bi bi-truck"></i> Proveedores</h2>
                    <hr> 
                    <div class="mb-3">
                            <label for="nombre_proveedor" class="form-label">Nombre y apellido del Proveedor:</label>
                            <div>
                                <input type="text" class="form-control" id="nombre_proveedor" name="nombre_proveedor" required maxlength="30" placeholder="Ej: Carlos Pérez"
                                required pattern="^[A-Za-záéíóúÁÉÍÓÚ]+(\s[A-Za-záéíóúÁÉÍÓÚ]{1,48})$" title="Nombre o apellido no valido">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="direccion_proveedor" class="form-label">Dirección:</label>
                            <div>
                                <textarea type="text" class="form-control" id="direccion_proveedor" name="direccion_proveedor" required></textarea>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="telefono_proveedor" class="form-label">Teléfono:</label>
                            <div class="col-sm-4">
                                <input type="text" class="form-control" id="telefono_proveedor" name="telefono_proveedor" 
                                required maxlength="9" placeholder="Ej: 1234-5678" required pattern="[0-9]{4}-[0-9]{4}" title="El teléfono ingresado debe ser en formato: 0000-0000">
                                <input type="hidden" id="id_proveedor" name="id_proveedor" value="0">
                            </div>
                        </div>
                        <button type="button" id="btnCancelar" class="btn btn-dark"><i class="bi bi-x-octagon-fill"></i> Cancelar</button>
                        <button type="submit" id="btnGuardar" class="btn btn-dark"><i class="bi bi-floppy-fill"></i> Guardar</button>
                        <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                    </form>
                <!--Fin del cuerpo del formulario-->
             </div>
            <!--Fin de formulario de proveedores -->
        </section>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo URL;?>public_html/customjs/proveedores.js"></script>
    </div>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section> 
</body>
</html>  
