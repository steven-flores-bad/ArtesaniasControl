<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="../public_html/css/cargo.css"> -->
    <?php include_once "app/views/sections/css.php";?> 
    <?php include_once "app/views/sections/logo.php";?>
    <?php include_once "app/views/sections/scripts.php";?>
    <link rel="stylesheet" href="../public_html/css/style.css">
    <!-- <link rel="stylesheet" href="../public_html/css/CargoEmpleado.css"> -->
    <link rel="stylesheet" href="../public_html/css/cargoEmpleado.css?v=<?php echo time(); ?>">

    <title><?php echo isset($cargo) ? 'Editar' : 'Registrar'; ?> Cargo</title>
    <style>
        body {
    background-color: #f7f7f7;
}

.container {
    max-width: 600px;
    background-color: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    margin-top: 50px;
}

h2 {
    font-size: 26px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 30px;
    color: #333;
}

.form-label {
    font-weight: 500;
    color: #555;
}

.form-control {
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #ddd;
    background-color: #f9f9f9;
    transition: background-color 0.3s ease, border-color 0.3s ease;
} 

.form-control:focus {
    background-color: #fff;
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.25);
}



.btn-primary:hover {
    background-color: #0056b3;
}



.btn-secondary:hover {
    background-color: #5a6268;
}

.mb-3 {
    margin-bottom: 20px;
}

.alert {
    margin-bottom: 20px;
}

    </style>
</head>
<body> 
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
    </div>
    <div class="container">
        <h2><i class="bi bi-person-badge"></i><?php echo isset($cargo) ? 'Editar' : 'Registrar'; ?> Cargo</h2>

        <!-- Formulario de registro/edición -->
        <form id="cargoForm" action="guardarCargo" method="POST">
            <div id="errorIdCargo" class="alert alert-danger" style="display: none;">
                ¡El ID del cargo ya existe! Por favor, introduce un ID diferente.
            </div>

            <div class="mb-3">
                <label for="id_cargo_empleado" class="form-label">ID del Cargo</label>
                <input type="text" class="form-control" id="id_cargo_empleado" name="id_cargo_empleado"
                placeholder="Ejemplo: CG001" required
                 maxlength="5"
                value="<?php echo isset($cargo) ? $cargo['id_cargo_empleado'] : ''; ?>"
                       <?php echo isset($cargo) ? 'readonly' : 'required'; ?>>
            </div>
            <div class="mb-3">
                <label for="nombre_cargo_empleado" class="form-label">Nombre del Cargo</label>
                <input type="text" class="form-control" id="nombre_cargo_empleado" name="nombre_cargo_empleado"
                       value="<?php echo isset($cargo) ? $cargo['nombre_cargo_empleado'] : ''; ?>" required>
            </div>
            <div class="mb-3">
                <label for="descripcion_cargo_empleado" class="form-label">Descripción del Cargo</label>
                <input type="text" class="form-control" id="descripcion_cargo_empleado" name="descripcion_cargo_empleado"
                       value="<?php echo isset($cargo) ? $cargo['descripcion_cargo_empleado'] : ''; ?>" required>
            </div>

            <!-- Campo oculto para indicar si es una edición -->
            <input type="hidden" name="esEdicion" value="<?php echo isset($cargo) ? 'true' : 'false'; ?>">

            <div>
             <!-- Botón Cancelar -->
                <button type="button" class="btn btn-danger" style="background-color: #D32F2F; color: white; border-color: #D32F2F;" onclick="window.location.href='mostrarCargos'">
                    <i class="bi bi-x-octagon-fill"></i> Cancelar
                </button>

                <!-- Botón Registrar/Guardar Cambios -->
                <button type="submit" class="btn btn-primary" style="background-color: #00274D; color: white; border-color: #00274D;">
                    <i class="bi bi-floppy-fill"></i>
                    <?php echo isset($cargo) ? 'Guardar Cambios' : 'Registrar Cargo'; ?>
                </button>
                <button type="button" class="btn btn-info" id="btnAyuda"><i class="bi bi-info-circle-fill"></i>Ayuda</button>
                        </div>
 
        </form>
    </div>


    <!-- Incluye SweetAlert para mostrar mensajes -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../public_html/customjs/Cargo.js"></script>

    <script>
        // Mostrar el mensaje de error si el ID ya existe
        document.getElementById('cargoForm').addEventListener('submit', function(event) {
            event.preventDefault();
            
            const formData = new FormData(this);
            fetch('guardarCargo', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: data.message,
                        confirmButtonText: 'Aceptar'
                    }).then(() => {
                        window.location.href = 'mostrarCargos'; // Redirige a la lista de cargos
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                        confirmButtonText: 'Aceptar'
                    });
                }
            })
            .catch(error => console.error('Error:', error));
        });
    </script>
    <section id="pie">
            <?php include_once "app/views/sections/footer.php";?>
    </section>
</body>
</html>
