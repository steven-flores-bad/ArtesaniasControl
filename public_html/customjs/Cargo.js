// Variables y selectores 
const btnNew = document.querySelector("#btnAgregarCargo");
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formCargo = document.querySelector("#formCargo");
const inputIdCargo = document.querySelector("#id_cargo_empleado");

// Eventos
if (btnNew) btnNew.addEventListener("click", agregarCargo);
if (btnCancelar) btnCancelar.addEventListener("click", cancelarCargo);
if (formCargo) formCargo.addEventListener("submit", guardarCargo);

// Cargar datos al iniciar
document.addEventListener("DOMContentLoaded", function() {
});

// Función para mostrar el formulario para agregar un nuevo cargo
function agregarCargo() {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    formCargo.reset();
    inputIdCargo.value = "";
}

// Función para cancelar el formulario y volver a la lista
function cancelarCargo() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos();
}

// Función para cargar la lista de cargos desde la API


// Crear tabla con datos de cargos y asignar eventos
function crearTabla(records) {
    let html = "";
    records.forEach(item => {
        html += `
            <tr>
                <td>${item.id_cargo_empleado}</td>
                <td>${item.nombre_cargo_empleado}</td>
                <td>${item.descripcion_cargo_empleado}</td>
                <td>
                    <button type="button" class="btn btn-info edit-cargo" data-id="${item.id_cargo_empleado}">Editar</button>
                    <button type="button" class="btn btn-danger delete-cargo" data-id="${item.id_cargo_empleado}">Eliminar</button>
                </td>
            </tr>
        `;
    });
    contentTable.innerHTML = html;
    new DataTable('#contentTable', {
        language: {
            info: 'Mostrando página _PAGE_ de _PAGES_',
            infoEmpty: 'No hay registros disponibles',
            infoFiltered: '(Filtrar de _MAX_ registros totales)',
            search: "Buscar:",
            lengthMenu: 'Mostrar _MENU_ registros por página',
            zeroRecords: 'Nothing found - sorry'
        }
    });
    cargarEventosEliminar(); // Asignar eventos después de crear la tabla
    cargarEventosEditar(); // Asignar eventos después de crear la tabla
}

// Asignar evento de clic a los botones de eliminar
function cargarEventosEliminar() {
    const deleteButtons = document.querySelectorAll(".delete-cargo");
    deleteButtons.forEach(button => {
        button.addEventListener("click", function() {
            const id = this.getAttribute("data-id");
            eliminarCargo(id);
        });
    });
}

// Asignar evento de clic a los botones de editar
function cargarEventosEditar() {
    const editButtons = document.querySelectorAll(".edit-cargo");
    editButtons.forEach(button => {
        button.addEventListener("click", function() {
            const id = this.getAttribute("data-id");
            editarCargo(id);
        });
    });
}

// Guardar o actualizar cargo
function guardarCargo(event) {
    event.preventDefault();
    const formData = new FormData(formCargo);

    fetch('/Artesania/cargos/guardarCargo', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Si la creación fue exitosa, mostrar mensaje de éxito y redirigir a la lista
            Swal.fire({
                icon: 'success',
                title: 'Éxito',
                text: data.message,
                confirmButtonText: 'Aceptar'
            }).then(() => {
                cancelarCargo(); // Oculta el formulario y carga la lista actualizada
            });
        } else {
            // Si el ID ya existe o hubo otro error, mostrar mensaje de error y permanecer en el formulario
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message,
                confirmButtonText: 'Aceptar'
            });
        }
    })
    .catch(error => console.error('Error:', error));
}

// Editar cargo
function editarCargo(id) {
    fetch(`/Artesania/cargos/getOneCargo?id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cargo = data.records[0];
                inputIdCargo.value = cargo.id_cargo_empleado;
                document.querySelector("#nombre_cargo_empleado").value = cargo.nombre_cargo_empleado;
                document.querySelector("#descripcion_cargo_empleado").value = cargo.descripcion_cargo_empleado;
                panelDatos.classList.add("d-none");
                panelForm.classList.remove("d-none");
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                    confirmButtonText: 'Aceptar'
                });
            }
        })
        .catch(e => console.error(e));
}

// Asignar evento de clic a los botones de eliminar
function cargarEventosEliminar() {
    const deleteButtons = document.querySelectorAll(".delete-cargo");
    deleteButtons.forEach(button => {
        button.addEventListener("click", function() {
            const id = this.getAttribute("data-id");
            eliminarCargo(id);
        });
    });
}

// Función para eliminar un cargo
function eliminarCargo(id) {
    Swal.fire({
        title: "¿Estás seguro de que deseas eliminar este cargo?",
        text: "Esta acción no se puede deshacer",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/Artesania/cargoempleado/eliminarCargo?id=${id}`, { method: 'GET' })

                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: "Eliminado",
                            text: "El cargo ha sido eliminado con éxito.",
                            icon: "success",
                            confirmButtonText: "Aceptar",
                            timer: 10000,
                            timerProgressBar: true
                        }).then(() => {
                            location.reload(); // Recargar la página después de cerrar la alerta
                        });
                    } else {
                        Swal.fire("Error", data.message, "error");
                    }
                })
                .catch(e => {
                    console.error("Error eliminando el cargo:", e);
                    Swal.fire("Error", "Hubo un problema al intentar eliminar el cargo.", "error");
                });
        }
    }); 
}


////////////////////BOTON AYUDA//////////////////

document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Qué hace el formulario Cargos?',
                html: `
                    <div style="text-align: left; font-size: 18px;">
                        <p><strong>1. ID del Cargo:</strong><br>
                        Campo obligatorio donde se ingresa un código único de 4 caracteres para identificar el cargo.<br>
                        <em>Ejemplo: CG01</em></p>

                        <p><strong>2. Nombre del Cargo:</strong><br>
                        Campo donde se escribe el nombre del cargo a registrar.<br>
                        <em>Ejemplo: Administrador, Vendedor, Encargado de compras</em></p>

                        <p><strong>3. Descripción del Cargo:</strong><br>
                        Espacio para detallar brevemente las funciones o el rol que desempeña el cargo dentro del sistema.<br>
                        <em>Ejemplo: Responsable de gestionar usuarios y módulos del sistema.</em></p>

                        <p><strong>Botón Cancelar:</strong><br>
                        Cierra el formulario y regresa a la vista anterior sin guardar ningún dato.</p>

                        <p><strong>Botón Registrar Cargo:</strong><br>
                        Guarda el nuevo cargo en la base de datos. Si los campos son válidos, el cargo se registra correctamente y puede ser asignado a un empleado.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 600
            });
        });
    }
});
