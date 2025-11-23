
<?php
// Verificar si el usuario no es "Administrador"
if (!isset($_SESSION['user_tipo']) || $_SESSION['user_tipo'] !== 'Administrador') {
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Acceso Denegado',
                text: 'No tienes permisos para acceder a esta sección.',
            }).then(() => {
                window.location.href = '" . URL . "dashboard';
            });
        });
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php"; ?>
    <?php include_once "app/views/sections/logo.php"; ?>
    <link rel="stylesheet" href="public_html/css/style.css">
    <link rel="stylesheet" href="public_html/css/formularios.css">
    <title>Artesanía - Usuarios</title>
</head>
<body> 
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
             <!-- Listado de usuarios -->
             <div id="contentList" class="mt-3">
                <h4>
                    <i class="bi bi-people-fill"></i>  
                    Usuarios
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar"><i class="bi bi-person-plus-fill"></i> Agregar Usuario</button>
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnDetalle" onclick="window.location.href='<?php echo URL; ?>tipousuario';" style="margin-right: 1cm;">
                        <i class="bi bi-people-fill"></i> Tipo Usuarios
                    </button>
                </h4>
                <hr class="mt-4">
                <!-- Tabla -->
                <table id="contentTable" class="table-bordered">
                    <thead> 
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Fecha de Creación</th>
                            <th>Tipo de Usuario</th>
                            <th>Nombre del Empleado</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se cargarán dinámicamente los datos de la base de datos -->
                    </tbody>
                </table>
            </div>
            <!-- Fin de listado de usuarios -->

            <!-- Formulario de usuarios -->
            <div id="contentForm" class="mt-3 d-none">
    <div id="form-container">
        <form id="formUsuario" class="form">
            <input type="hidden" id="id_usuario" name="id_usuario" value="0">
            <h2><i class="bi bi-people-fill"></i> <span id="formTitle">Editar Usuario</span></h2>
            <div class="row mb-3">
                <label for="nombre_usuario" class="col-sm-2 col-form-label fw-bold">Usuario</label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" required>
                </div>
            </div>

            <!-- Campo de contraseña siempre habilitado -->
            <div class="form-group row mb-3">
                <label for="contraseña_usuario" class="col-sm-2 col-form-label fw-bold">Contraseña</label>
                <div class="col-sm-8">
                    <div class="input-group">
                        <!-- Se modifico -->
                        <input type="password" id="contraseña_usuario" name="contraseña_usuario" class="form-control" maxlength="30">
                        <div class="input-group-append">
                            <button type="button" id="togglePassword" class="btn btn-outline-secondary">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <!-- Se modifico -->
                      <small id="contadorPrincipal" class="form-text text-muted text-end d-block">0 / 30 caracteres</small>
                </div>
            </div>

            <div class="row mb-3">
                <label for="fechacreacion_usuario" class="form-label">Fecha de Creación</label>
                <div class="col-sm-4">
                    <input type="date" class="form-control" id="fechacreacion_usuario" name="fechacreacion_usuario">
                </div>
            </div>
            
            <div class="row mb-3">
                <label for="tipo_usuario" class="form-label">Tipo de Usuarios</label>
                <div class="col-sm-7">
                    <select name="t_tipousuario_id_tipousuario" id="tipo_usuario" class="form-select" required>
                        <option value="" selected disabled>Seleccione un tipo de usuario</option>
                        <!-- Opciones se llenarán dinámicamente desde usuarios.js -->
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <label for="empleado_id" class="form-label">Nombre del Empleado</label>
                <div class="col-sm-7">
                    <select name="t_empleado_id_empleado" id="empleado_id" class="form-select" required>
                        <option value="" selected disabled>Seleccione un empleado</option>
                        <!-- Opciones se llenarán dinámicamente desde usuarios.js -->
                    </select>
                </div>
            </div>
            
            <!-- Botones de Cancelar, Guardar y Cambiar Contraseña al final del formulario -->
            <div class="d-flex justify-content-end">
                <button type="button" id="btnCancelar" class="btn btn-dark me-2"><i class="bi bi-x-octagon-fill"></i> Cancelar</button>
                <button type="submit" id="btnGuardar" class="btn btn-dark me-2"><i class="bi bi-floppy-fill"></i> Guardar</button>
                <button type="button" class="btn btn-info" id="btnAyudaUsuarios"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                <!-- Botón para cambiar contraseña solo visible en modo de edición -->
                <button type="button" class="btn btn-warning d-none" id="botonCambiarContraseña" data-bs-toggle="modal" data-bs-target="#modalCambiarContraseña">
                    Cambiar Contraseña
                </button>
            </div>
        </form>
    </div>
</div>

            <!-- Fin de formulario de usuarios -->
        </section>

        <!-- Modal para cambiar contraseña -->
        <div class="modal fade" id="modalCambiarContraseña" tabindex="-1" aria-labelledby="modalCambiarContraseñaLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCambiarContraseñaLabel">Cambiar Contraseña</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>La contraseña debe tener al menos 6 caracteres.</p>
                <form id="formCambioContraseña">
            
                 <!-- Campo oculto para el ID del usuario -->
                 <input type="hidden" id="id_usuario_modal" name="id_usuario">


                    <!-- Nueva Contraseña -->
                    <div class="mb-3">
                        <label for="nueva_contraseña" class="form-label">Nueva Contraseña</label>
                        <div class="input-group">
                             <!-- Se modifico -->
                            <input type="password" class="form-control" id="nueva_contraseña" name="nueva_contraseña" required maxlength="30">
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#nueva_contraseña">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                         <!-- Se modifico -->
                        <small id="contadorModal" class="form-text text-muted text-end d-block">0 / 30 caracteres</small>
                    </div>
                    <button type="button" class="btn btn-primary" onclick="guardarCambioContraseña()">Guardar Cambio</button>
                    <button type="button" class="btn btn-info" id="btnAyudaContra"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Fin del modal para cambiar contraseña -->
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL;?>public_html/customjs/usuarios.js"></script>
    </div> 
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section>
</body>
</html>

