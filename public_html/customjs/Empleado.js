// Variables globales y selectores
const btnNew = document.querySelector("#btnAgregar");
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formEmpleado = document.querySelector("#formEmpleado");
const inputIdEmpleado = document.querySelector("#id_empleado");
const idEmpleadoInput = document.querySelector("#id_empleado"); // ✅ agregado
const nombreEmpleadoInput = document.querySelector("#nombre_empleado");
const btnGuardarEmpleado = document.querySelector("#btnGuardarEmpleado");

// Formato de fecha para mostrar día, mes y año
function formatearFecha(fechaISO) {
    const opciones = { day: '2-digit', month: '2-digit', year: 'numeric' };
    return new Date(fechaISO).toLocaleDateString('es-ES', opciones);
}

// Validaciones
const duiEmpleadoInput = document.querySelector("#dui_empleado");
const telefonoInput = document.querySelector("#telmovil_empleado");

if (nombreEmpleadoInput) {
    nombreEmpleadoInput.addEventListener("input", function () {
        this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });
}

if (duiEmpleadoInput) {
    duiEmpleadoInput.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9-]/g, '');
        if (this.value.length === 9 && this.value[8] !== '-') {
            this.value = this.value.slice(0, 8) + '-' + this.value.slice(8);
        }
    });
}

if (telefonoInput) {
    telefonoInput.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
}

if (idEmpleadoInput) {
    idEmpleadoInput.addEventListener("input", function () {
        const pattern = /^[A-Za-z]{2}[0-9]{2}$/;
        this.setCustomValidity(pattern.test(this.value) ? "" : "Formato inválido: Use dos letras seguidas de dos números (ejemplo: AB01).");
    });
}

// Eventos
const estadoSelector = document.querySelector("#estadoSelector");

if (btnNew) btnNew.addEventListener("click", agregarEmpleado);
if (btnCancelar) btnCancelar.addEventListener("click", cancelarEmpleado);
if (formEmpleado) formEmpleado.addEventListener("submit", guardarEmpleado);

document.addEventListener("DOMContentLoaded", function () {
    const estadoEmpleadoFiltro = document.querySelector("#estadoEmpleadoFiltro");

    if (estadoEmpleadoFiltro) {
        estadoEmpleadoFiltro.addEventListener("change", function () {
            cargarDatos(this.value);
        });
    }

    cargarDatos("activo");
});

// Funciones
function agregarEmpleado() {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    formEmpleado.reset();
    inputIdEmpleado.value = "";
}

function cancelarEmpleado() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos();
}

function cargarDatos(estado = "activo") {
    fetch(`/Artesania/empleados/mostrarEmpleadosTabla?estado=${estado}`)
        .then(response => {
            if (!response.ok) throw new Error("Error en la respuesta del servidor");
            return response.json();
        })
        .then(response => {
            if (response.records.length > 0) {
                crearTabla(response.records);
            } else {
                document.querySelector("#empleadoTableBody").innerHTML = "<tr><td colspan='10' class='text-center'>No se encontraron empleados</td></tr>";
            }
        })
        .catch(error => console.error("Error al cargar empleados:", error));
}

function crearTabla(records) {
    let html = "";
    records.forEach((empleado) => {
        const isDisabled = empleado.estado_empleado === "desactivado" ? "disabled" : "";
        const estadoTexto = empleado.estado_empleado === "desactivado" ? "Empleado ya desactivado" : "Desactivar este empleado";
        html += `
            <tr class="text-center">
                <td>${empleado.id_empleado}</td>
                <td>${empleado.nombre_empleado}</td>
                <td>${empleado.dui_empleado}</td>
                <td>${empleado.fnacimiento_empleado}</td>
                <td>${empleado.direccion_empleado}</td>
                <td>${empleado.telmovil_empleado}</td>
                <td>${empleado.correo_empleado}</td>
                <td>${empleado.t_cargo_empleado_id_cargo_empleado}</td>
                <td>${empleado.estado_empleado}</td>
                <td>
                    <button type="button" class="btn btn-primary edit-empleado" 
                        title="${estadoTexto}" ${isDisabled}
                        onclick="editarEmpleado('${empleado.id_empleado}')">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-danger" 
                        title="${estadoTexto}" ${isDisabled}
                        onclick="eliminarEmpleado('${empleado.id_empleado}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    document.querySelector("#empleadoTableBody").innerHTML = html;
}

function guardarEmpleado(event) {
    event.preventDefault();
    const formData = new FormData(formEmpleado);

    fetch("/Artesania/empleados/save", {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                cancelarEmpleado();
                Swal.fire("Éxito", data.message, "info");
            } else {
                Swal.fire("Error", data.message, "error");
            }
        })
        .catch(e => console.error("Error guardando datos:", e));
}

function editarEmpleado(id) {
    window.location = `/Artesania/empleados/editarEmpleado?id=${id}`;
}

// Eliminar o desactivar empleado
function eliminarEmpleado(id) {
    Swal.fire({
        title: "¿Estás seguro de que deseas desactivar este empleado?",
        text: "Esta acción desactivará al empleado, pero no eliminará su registro.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, desactivar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/Artesania/empleados/desactivarEmpleado?id=${id}`, { method: 'GET' })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire("Desactivado", data.message, "success").then(() => {
                            // Cambia la vista según si fue eliminado o solo desactivado
                            if (data.message.toLowerCase().includes("eliminado")) {
                                cargarDatos("todos");
                            } else {
                                cargarDatos("desactivado");
                            }
                        });
                    } else {
                        Swal.fire("Error", data.message, "error");
                    }
                })
                .catch(e => {
                    console.error("Error desactivando el empleado:", e);
                    Swal.fire("Error", "Hubo un problema al intentar desactivar el empleado.", "error");
                });
        }
    });
}
