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
    <title>Artesania-Tipo usuarios</title>
</head>
<body>
    <div class="container mt-5" >
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
        <section id="contenido">
            <!-- Botón de regresar -->
            <div id="backButtonContainer" class="d-flex justify-content-start mb-3"> 
            <button type="button" class="btn btn-success float-end boton-animado" onclick="window.location.href='<?php echo URL; ?>usuarios';">
            <i class="bi bi-arrow-left-circle"></i> Regresar
            </div>

            </button>
            <!-- Listado de tipos de usuarios -->
            <div id="contentList" class="mt-3">
                <h4>
                    <i class="bi bi-people-fill"></i>  
                    Tipos de Usuarios
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar"><i class="bi bi-person-plus-fill"></i> Agregar Tipo de Usuario</button>
                </h4>
                <hr class="mt-4">
                <!-- Tabla -->
                <table id="contentTable" class="table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th class="text-center">Nombre</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí se cargarán los datos dinámicamente -->
                    </tbody>
                </table>
                <!-- Fin de tabla -->
            </div>
            <!-- Fin de listado de tipos de usuarios -->
            
            <!-- Formulario para tipos de usuarios -->
            <div id="contentForm" class="mt-3 d-none">
            <div id="form-container">
                <hr>
                <!-- Cuerpo del formulario -->
                <form id="formTipousuario" class="form" enctype="multipart/form-data">
                <h4><i class="bi bi-person-lines-fill"></i> Tipo de Usuario </h4>
                    <!-- Campo de ID (oculto) -->
                    <input type="hidden" id="id_tipousuario" name="id_tipousuario" value="0">
                    
                    <!-- Campo de nombre de tipo de usuario -->
                    <div class="row mb-3">
                        <label for="nombre_tipousuario" class="col-sm-2 col-form-label">Nombre</label>
                        <div class="col-sm-10">
                        <input
                        type="text"
                        class="form-control"
                        id="nombre_tipousuario"
                        name="nombre_tipousuario"
                        required
                        maxlength="45"
                        pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ]+"
                        title="Solo se permiten letras sin espacios al inicio."
                        />
                        </div>
                    </div>
                    
                    <!-- Botones del formulario -->
                    <button type="button" id="btnCancelar" class="btn btn-dark"><i class="bi bi-x-octagon-fill"></i> Cancelar</button>
                    <button type="submit" id="btnGuardar" class="btn btn-dark"><i class="bi bi-floppy-fill"></i> Guardar</button>
                    <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                </form>
                <!-- Fin del cuerpo del formulario -->
            </div>
            <!-- Fin de formulario de tipos de usuarios -->
        </section>
    </div>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL;?>public_html/customjs/tipousuario.js"></script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section>
</body>
</html>
