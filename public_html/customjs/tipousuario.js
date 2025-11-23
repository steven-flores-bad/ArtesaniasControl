// Variables globales y selectores
const btnNew = document.querySelector("#btnAgregar");
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formTipousuario = document.querySelector("#formTipousuario");
const API = new Api();

// Configuración de eventos
btnNew.addEventListener("click", agregarTipousuario);
btnCancelar.addEventListener("click", cancelarTipousuario);

document.addEventListener("DOMContentLoaded", cargarDatos);

formTipousuario.addEventListener("submit", guardarTipousuario);
// Mostrar formulario y ocultar el listado y botón "Regresar"
btnAgregar.addEventListener("click", function () {
    contentList.classList.add("d-none");
    contentForm.classList.remove("d-none");
    backButtonContainer.classList.add("d-none"); // Ocultar el botón "Regresar"
});

// Ocultar formulario y mostrar el listado y botón "Regresar"
btnCancelar.addEventListener("click", function () {
    contentForm.classList.add("d-none");
    contentList.classList.remove("d-none");
    backButtonContainer.classList.remove("d-none"); // Mostrar el botón "Regresar"
});

document.querySelector("#nombre_tipousuario").addEventListener("input", function (event) {
    const input = event.target;
    const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ]*$/;



    // Verifica si el valor contiene caracteres no permitidos
    if (!regex.test(input.value)) {
        Swal.fire({
            icon: "warning",
            title: "Caracter inválido",
            text: "Solo se permiten letras sin espacios al principio ni caracteres especiales.",
            timer: 2000, // Opcional: Cierra automáticamente después de 2 segundos
            showConfirmButton: false,
        });

        // Elimina los caracteres inválidos
        input.value = input.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ]/g, "");
    }
});


// Funciones
function agregarTipousuario() {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm(); // Limpia el formulario
}

function cancelarTipousuario() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos(); // Recarga los datos después de cancelar
}

// Cargar lista de tipos de usuarios
function cargarDatos() {
    API.get("tipousuario/getAll").then(
        (data) => {
            crearTabla(data.records);
        }
    ).catch(
        (e) => {
            console.error(`Error al cargar tipos de usuario: ${e}`);
        }
    );
}

// Crear tabla de tipos de usuarios
function crearTabla(records) {
    // Limpia cualquier instancia previa de DataTable
    if ($.fn.DataTable.isDataTable("#contentTable")) {
        $('#contentTable').DataTable().destroy();
    }

    // Genera el contenido de la tabla
    let html = "";
    records.forEach((item, index) => {
        html += `
            <tr>
                <td>${index + 1}</td> <!-- Número secuencial -->
                <td class="text-center">${item.nombre}</td> <!-- Centrar los registros -->
                <td class="text-end"> <!-- Clase para alinear los botones a la derecha -->
                    <button type="button" class="btn btn-primary" onclick="editarTipousuario('${item.id}')">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-danger" onclick="eliminarTipousuario('${item.id}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    // Inserta el contenido en el cuerpo de la tabla
    contentTable.innerHTML = html;

    // Inicializa DataTable nuevamente
    $('#contentTable').DataTable({
        destroy: true, // Asegura que no haya conflictos con instancias previas
        order: [[0, 'asc']], // Ordena automáticamente por la primera columna (números)
        language: {
            info: 'Mostrando página _PAGE_ de _PAGES_',
            infoEmpty: 'No hay registros disponibles',
            infoFiltered: '(Filtrar de _MAX_ registros totales)',
            search: "Buscar:",
            lengthMenu: 'Mostrar _MENU_ registros por página',
            zeroRecords: 'Nothing found - sorry'
        }
    });
}



// Guardar un tipo de usuario
function guardarTipousuario(event) {
    event.preventDefault();
    const formData = new FormData(formTipousuario);
    const nombre = document.querySelector("#nombre_tipousuario").value.trim();

    // Validar que no sea un espacio vacío
    if (nombre === "") {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "El nombre no puede estar vacío ni contener solo espacios."
        });
        return;
    }

    API.post("tipousuario/save", formData).then(
        (data) => {
            // La respuesta ya es JSON, no es necesario usar JSON.parse()
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "Éxito",
                    text: data.msg,
                    timer: 2000,
                    showConfirmButton: false
                });
                cancelarTipousuario(); // Oculta el formulario y recarga la tabla
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg
                });
            }
        }
    ).catch(
        (e) => {
            console.error("Error en la solicitud:", e);
            Swal.fire({
                icon: "error",
                title: "Error técnico",
                text: "Hubo un problema al guardar los datos. Intenta de nuevo más tarde."
            });
        }
    );
}

// Limpiar el formulario de tipo de usuario
function limpiarForm() {
    formTipousuario.reset();
    document.querySelector("#id_tipousuario").value = "0";
}

// Función para editar un tipo de usuario
function editarTipousuario(id) {
    API.get("tipousuario/getOneTipousuario?id=" + id).then(
        (data) => {
            if (data.success) {
                const record = data.records[0];
                if (record.nombre_tipousuario.toLowerCase() === "administrador") {
                    Swal.fire({
                        icon: "warning",
                        title: "Acción no permitida",
                        text: 'El tipo de usuario "Administrador" no puede ser editado.'
                    });
                    return;
                }
                panelDatos.classList.add("d-none");
                panelForm.classList.remove("d-none");
                mostrarDatosForm(record);
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg
                });
            }
        }
    ).catch((e) => {
        console.error("Error:", e);
    });
}



// Mostrar datos en el formulario para editar
function mostrarDatosForm(record) {
    const { id_tipousuario, nombre_tipousuario } = record;
    document.querySelector("#id_tipousuario").value = id_tipousuario;
    document.querySelector("#nombre_tipousuario").value = nombre_tipousuario;
}

// Función para eliminar un tipo de usuario
function eliminarTipousuario(id) {
    API.get("tipousuario/getOneTipousuario?id=" + id).then(
        (data) => {
            if (data.success) {
                const record = data.records[0];
                if (record.nombre_tipousuario.toLowerCase() === "administrador") {
                    Swal.fire({
                        icon: "warning",
                        title: "Acción no permitida",
                        text: 'El tipo de usuario "Administrador" no puede ser eliminado.'
                    });
                    return;
                }

                Swal.fire({
                    title: "¿Está seguro de eliminar el registro?",
                    showDenyButton: true,
                    confirmButtonText: "Sí",
                    denyButtonText: "No"
                }).then((resultado) => {
                    if (resultado.isConfirmed) {
                        API.get("tipousuario/deleteTipousuario?id=" + id).then(
                            (data) => {
                                if (data.success) {
                                    Swal.fire({
                                        icon: "success",
                                        text: data.msg
                                    });
                                    cargarDatos();
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Error",
                                        text: data.msg
                                    });
                                }
                            }
                        ).catch((e) => {
                            console.error("Error:", e);
                        });
                    }
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg
                });
            }
        }
    ).catch((e) => {
        console.error("Error:", e);
    });
}

/////////BOTON AYUDA//////////
document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Qué hace esta ventana?',
                html: `
                     <div style="text-align: left; font-size: 18px;">
                        <p><strong>• "Nombre":</strong><br>
                        Aquí se debe escribir el nombre del nuevo tipo de usuario que se desea registrar.<br>
                        <em>Ejemplo: Administrador, Empleado</em></p>

                        <p><strong>• Botón "Cancelar":</strong><br>
                        Permite salir del formulario sin guardar los cambios, regresando a la lista de tipos de usuario.</p>

                        <p><strong>• Botón "Guardar":</strong><br>
                        Guarda el nuevo tipo de usuario ingresado. Es necesario que el campo "Nombre" no esté vacío.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 600
            });
        });
    }
}); 
