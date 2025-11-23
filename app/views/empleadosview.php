<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php";?> 
    <?php include_once "app/views/sections/logo.php";?>
    <link rel="stylesheet" href="../public_html/css/style.css">
    <link rel="stylesheet" href="../public_html/css/formularios.css">
    <link rel="stylesheet" href="../public_html/css/cargoEmpleado.css?v=<?php echo time(); ?>">
    
    <title>Registrar Empleado</title>
</head>
<body>
    <div class="container">
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section>
    </div>
    
    <div class="container mt-5"> 
    <div id="form-container"> <!-- CAMBIO: id en lugar de class -->
        <form id="empleadoForm" class="form" action="guardarEmpleado" method="POST">
            <h2><i class="bi bi-people-fill"></i> Registrar empleados</h2>

            <div id="errorIdEmpleado" class="alert alert-danger" style="display: none;">
                ¡El ID del empleado ya existe! Por favor, introduce un ID diferente.
            </div>

            <div class="mb-3">
                <label for="id_empleado" class="form-label">ID del Empleado</label>
                <input type="text" class="form-control" id="id_empleado" name="id_empleado"
                       placeholder="Ejemplo: AB01"
                       maxlength="4"
                       value="<?php echo isset($empleado) ? $empleado['id_empleado'] : ''; ?>" 
                       <?php echo isset($empleado) ? 'readonly' : 'required'; ?>>
            </div>

            <div class="mb-3">
                <label for="nombre_empleado" class="form-label">Nombre del Empleado</label>
                <input type="text" class="form-control" id="nombre_empleado" name="nombre_empleado"
                       pattern="[A-Za-z\s]+" title="Solo se permiten letras"
                       value="<?php echo isset($empleado) ? $empleado['nombre_empleado'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="dui_empleado" class="form-label">DUI del Empleado</label>
                <input type="text" class="form-control" id="dui_empleado" name="dui_empleado"
                       pattern="[0-9]{8}-[0-9]{1}" title="Debe seguir el formato: 12345678-9"
                       value="<?php echo isset($empleado) ? $empleado['dui_empleado'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="telmovil_empleado" class="form-label">Teléfono Móvil</label>
                <input type="tel" class="form-control" id="telmovil_empleado" name="telmovil_empleado"
                       placeholder="Ejemplo: 1234-5678"
                       pattern="[0-9]{4}-[0-9]{4}" title="Debe seguir el formato: 0000-0000"
                       value="<?php echo isset($empleado) ? $empleado['telmovil_empleado'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="fnacimiento_empleado" class="form-label">Fecha de Nacimiento</label>
                <input type="date" class="form-control" id="fnacimiento_empleado" name="fnacimiento_empleado"
                       value="<?php echo isset($empleado) ? $empleado['fnacimiento_empleado'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="direccion_empleado" class="form-label">Dirección</label>
                <input type="text" class="form-control" id="direccion_empleado" name="direccion_empleado"
                       value="<?php echo isset($empleado) ? $empleado['direccion_empleado'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="correo_empleado" class="form-label">Correo Electrónico</label>
                <input type="email" class="form-control" id="correo_empleado" name="correo_empleado"
                       value="<?php echo isset($empleado) ? $empleado['correo_empleado'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="t_cargo_empleado_id_cargo_empleado" class="form-label">Cargo</label>
                <select class="form-select" id="t_cargo_empleado_id_cargo_empleado" name="t_cargo_empleado_id_cargo_empleado" required>
                    <option value="">Seleccione un cargo</option>
                    <?php foreach ($cargos as $cargo): ?>
                        <option value="<?php echo $cargo['id_cargo_empleado']; ?>"
                            <?php echo (isset($empleado) && $empleado['t_cargo_empleado_id_cargo_empleado'] == $cargo['id_cargo_empleado']) ? 'selected' : ''; ?>>
                            <?php echo $cargo['nombre_cargo_empleado']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Botones -->
            <div class="d-flex justify-content-between">
                <button type="button" class="btn" id="btnCancelar" onclick="window.location.href='mostrarEmpleados'">
                    <i class="bi bi-x-octagon-fill"></i> Cancelar
                </button>
                <button type="submit" class="btn" id="btnGuardar">
                    <i class="bi bi-floppy-fill"></i>
                    <?php echo isset($empleado) ? 'Guardar Cambios' : 'Guardar'; ?>
                </button>
            </div>
        </form>
    </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Validaciones adicionales con JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const idEmpleadoInput = document.querySelector('#id_empleado');
            const nombreEmpleadoInput = document.querySelector('#nombre_empleado');
            const btnGuardarEmpleado = document.querySelector('#btnGuardarEmpleado');
            const errorIdEmpleado = document.querySelector('#errorIdEmpleado');

            // Verificar ID único al perder el foco en el campo ID
            if (idEmpleadoInput) {
                idEmpleadoInput.addEventListener('blur', function () {
                    let idEmpleado = this.value.trim();

                    if (idEmpleado !== '') {
                        fetch(`verificarId?id=${idEmpleado}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.exists) {
                                    errorIdEmpleado.style.display = 'block';
                                    nombreEmpleadoInput.disabled = true;
                                    btnGuardarEmpleado.disabled = true;
                                    nombreEmpleadoInput.value = ''; 
                                } else {
                                    errorIdEmpleado.style.display = 'none';
                                    nombreEmpleadoInput.disabled = false;
                                    btnGuardarEmpleado.disabled = false;
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'ID disponible',
                                        text: 'Puedes continuar con el registro.',
                                        confirmButtonText: 'Entendido'
                                    });
                                }
                            })
                            .catch(error => console.error('Error:', error));
                    }
                });
            }
        });
    </script>
    <?php include_once "app/views/sections/scripts.php";?>
    <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
    <script src="<?php echo URL; ?>public_html/customjs/empleados.js"></script>
    <section id="pie">
        <?php include_once "app/views/sections/footer.php";?>
    </section>
</body>
</html> 
