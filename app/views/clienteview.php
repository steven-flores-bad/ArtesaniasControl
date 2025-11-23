<?php
// Verificar si el usuario es administrador  cambios
$esAdministrador = ($_SESSION['user_tipo'] === 'Administrador');
?>
<script>
    const userTipo = "<?= $_SESSION['user_tipo'] ?>";
    console.log("Usuario detectado en cliente.js:", userTipo); // Para depurar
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
    <title>Clientes</title>
</head>
<body>
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>

        <section id="contenido">
            <!-- Listado de clientes -->
            <div id="contentList" class="mt-3">
                <h4>
                    <i class="bi bi-people-fill"></i>  
                    Clientes
                    <button type="button" class="btn btn-success float-end boton-animado" id="btnAgregar"><i class="bi bi-person-plus-fill"></i> Agregar Cliente</button>
                   
                </h4>
                <hr class="mt-4"> 
                <!-- Tabla -->
                <table id="contentTable" class= "table-bordered"> 
                    <thead>
                        <tr>
                            <th>ID Cliente</th>
                            <th>DUI</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí el JavaScript cargará dinámicamente los datos de los clientes -->
                    </tbody>
                </table>
                <!-- Fin de tabla -->
            </div>
            <!-- Fin de listado de clientes -->
            
            <!-- Formulario de clientes -->
            <div id="contentForm" class="mt-3 d-none">
            <div id="form-container">
                <!-- Cuerpo del formulario -->
                <form id="formCliente" class="form" enctype="multipart/form-data">
                <h2><i class="bi bi-people-fill"></i>  Cliente</h2>
                <hr>    
                <div class="mb-3">
                        <label for="dui_cliente" class="form-label">DUI:</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" id="dui_cliente" name="dui_cliente" required maxlength="10" placeholder="Ej: 12345678-9">
                            <input type="hidden" id="id_cliente" name="id_cliente" value="0">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nombre_cliente" class="form-label">Nombre y Apellido:</label>
                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="nombre_cliente" name="nombre_cliente" required maxlength="30" placeholder="Ej: Carlos Pérez">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="telefono_cliente" class="form-label">Teléfono:</label>
                        <div class="col-sm-4">
                            <input type="text" class="form-control" id="telefono_cliente" name="telefono_cliente" required maxlength="9" placeholder="Ej: 1234-5678">
                        </div>
                    </div>
                    <button type="button" id="btnCancelar" class="btn btn-dark"><i class="bi bi-x-octagon-fill"></i> Cancelar</button>
                    <button type="submit" id="btnGuardar" class="btn btn-dark"><i class="bi bi-floppy-fill"></i> Guardar</button>
                    <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                </form>
                <!--Fin del cuerpo del formulario-->
            </div>
            <!--Fin de formulario de clientes -->
        </section>
    </div>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL;?>public_html/customjs/cliente.js"></script>

    <script>
        // Validación del formato de DUI
        document.getElementById('dui_cliente').addEventListener('input', function (e) {
            let dui = e.target.value.replace(/\D/g, ''); // Remover caracteres no numéricos
            if (dui.length > 8) dui = dui.slice(0, 8) + '-' + dui.slice(8, 9); // Agregar guion después de 8 dígitos
            e.target.value = dui;
        });

        // Validación del formato de teléfono
        document.getElementById('telefono_cliente').addEventListener('input', function (e) {
            let tel = e.target.value.replace(/\D/g, ''); // Remover caracteres no numéricos
            if (tel.length > 4) tel = tel.slice(0, 4) + '-' + tel.slice(4, 8); // Agregar guion después de 4 dígitos
            e.target.value = tel;
        });

        // Validación para solo letras en el campo de nombre
        document.getElementById('nombre_cliente').addEventListener('input', function (e) {
            e.target.value = e.target.value.replace(/[^a-zA-Z\s]/g, ''); // Remover cualquier número o caracter especial
        });
    </script>
    <script>
   $(document).ready(function () {
    // Cargar datos dinámicos con cliente.js y luego inicializar DataTables
    cargarDatos();(); // Asegúrate de tener esta función en cliente.js
});



</script>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
        </section>
</body>
</html> 
   
