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
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php";?> 
    <?php include_once "app/views/sections/logo.php";?>
    <link rel="stylesheet" href="../public_html/css/style.css">
    <title>Lista de Empleados Registrados</title>
    
</head>
<body>
    <!-- Menú -->
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
    </div>

    <!-- Contenido principal -->
    <div class="container mt-5">
        <h2 class="text-center mb-4"><i class="fas fa-users"></i> Lista de Empleados Registrados</h2>
        <hr>
        <!-- Mensajes de éxito o error al eliminar un empleado -->
        <?php if (isset($_GET['message']) && $_GET['message'] == 'success'): ?>
            <div id="successMessage" class="alert alert-success text-center">
                ¡El empleado ha sido eliminado correctamente!
            </div>
        <?php elseif (isset($_GET['message']) && $_GET['message'] == 'error'): ?>
            <div id="errorMessage" class="alert alert-danger text-center">
                Ocurrió un error al intentar eliminar el empleado.
            </div>
        <?php endif; ?>

        <!-- Botones para registrar nuevo empleado y seleccionar estado -->
        <div class="d-flex justify-content-between mb-4">
        <a href="crearEmpleado" class="btn btn-success float-end boton-animado">
        <i class="fas fa-user-plus"></i> Registrar Empleado
            </a>
            <!-- Filtro para mostrar empleados por estado -->
            <select id="estadoEmpleadoFiltro" class="form-select w-auto">
                <option value="activo">Activos</option>
                <option value="desactivado">Desactivados</option>
                <option value="todos">Todos</option>
            </select>
        </div>

        <!-- Mostrar tabla de empleados -->
        <div>
            <table id="contentTable" class=" table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>DUI</th>
                        <th>Fecha de Nacimiento</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Cargo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="empleadoTableBody">
                    <!-- El contenido se actualizará dinámicamente -->
                    <?php foreach ($empleados as $empleado): ?>
                        <tr class="text-center">
                            <td><?php echo $empleado['id_empleado']; ?></td>
                            <td><?php echo $empleado['nombre_empleado']; ?></td>
                            <td><?php echo $empleado['dui_empleado']; ?></td>
                            <td><?php echo $empleado['fnacimiento_empleado']; ?></td>
                            <td><?php echo $empleado['direccion_empleado']; ?></td>
                            <td><?php echo $empleado['telmovil_empleado']; ?></td>
                            <td><?php echo $empleado['correo_empleado']; ?></td>
                            <td><?php echo $empleado['t_cargo_empleado_id_cargo_empleado']; ?></td><!-- Aquí se muestra el nombre del cargo -->
                            <td><?php echo $empleado['estado_empleado']; ?></td>
                            <td>
                                <a href="editarEmpleado&id=<?php echo $empleado['id_empleado']; ?>" class="btn btn-info btn-medium">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="eliminarEmpleado('<?php echo $empleado['id_empleado']; ?>')" class="btn btn-danger btn-medium">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?> 
                </tbody>
            </table>
        </div>

        <div class="response-message mt-3"></div>
    </div>
    
    <!-- DataTables JS y jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    
    <script src="../public_html/customjs/Empleado.js"></script>

    <!-- Inicialización de DataTables -->
    <script>
       ///lista poner esto en el script 
  
  $(document).ready(function() {
    $('#contentTable').DataTable({
        paging: true,           // Activa la paginación
        searching: true,        // Activa el cuadro de búsqueda
        lengthChange: true,     // Permite cambiar el número de registros mostrados
        pageLength: 10,         // Número inicial de registros mostrados
        autoWidth: false,       // Desactiva el ajuste automático de ancho
        language: {
            search: "Buscar:",                // Cambia el texto del cuadro de búsqueda
            lengthMenu: "Mostrar _MENU_ registros por página",
            info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
            infoEmpty: "No hay registros disponibles",
            infoFiltered: "(filtrado de _MAX_ registros totales)",
            paginate: {
                //first: "Primero",
                //last: "Último",
        //next: "Siguiente",
                //previous: "Anterior"
            },
            zeroRecords: "No se encontraron resultados"
        }
    });
});


        // Script para ocultar el mensaje automáticamente después de 3 segundos
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.getElementById('successMessage');
            const errorMessage = document.getElementById('errorMessage');

            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.display = 'none';
                }, 3000);
            }

            if (errorMessage) {
                setTimeout(() => {
                    errorMessage.style.display = 'none';
                }, 3000);
            }
        });

        // Cargar datos según el estado seleccionado en el filtro
        document.querySelector("#estadoEmpleadoFiltro").addEventListener("change", function() {
            cargarDatos(this.value); // Pasa el valor seleccionado al cargar los datos
        });
    </script>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <section id="pie">
        <?php include_once "app/views/sections/footer.php";?>
    </section>
</body>
</html>
