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
    <title>Lista de Cargos Registrados</title>
</head>
<body>
    <!-- Menú -->
    <div class="container mt-5">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php"; ?>
        </section>
    </div>

    <!-- Contenido principal -->
    <div class="container mt-5">
        <h2 class="text-center mb-4"><i class="fas fa-user-tie"></i> Lista de Cargos Registrados</h2>

        <!-- Botón para registrar nuevo cargo -->
        <div class="d-flex justify-content-between mb-4">
            <a href="crearCargo" class="btn btn-success float-end boton-animado">
                <i class="fas fa-briefcase"></i> Registrar Nuevo Cargo
            </a>
        </div>

        <!-- Tabla de cargos -->
        <div>
            <table id="contentTable" class="table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre del Cargo</th>
                        <th>Descripción</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cargos as $cargo): ?>
                        <tr class="text-center">
                            <td><?php echo $cargo['id_cargo_empleado']; ?></td>
                            <td><?php echo $cargo['nombre_cargo_empleado']; ?></td>
                            <td><?php echo $cargo['descripcion_cargo_empleado']; ?></td>
                            <td>
                                <a href="editarCargo&id=<?php echo $cargo['id_cargo_empleado']; ?>" class="btn btn-info btn-medium">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="eliminarCargo('<?php echo $cargo['id_cargo_empleado']; ?>')" class="btn btn-danger btn-medium">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div> 
    <!-- Incluir los archivos JS -->
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script> -->
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="../public_html/customjs/Cargo.js"></script>

    <!-- Inicialización de DataTables con opciones en español -->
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

    </script>
    </div>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
      <section id="pie">
        <?php include_once "app/views/sections/footer.php"; ?>
    </section>
</body>
</html> 
