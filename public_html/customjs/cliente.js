// Variables globales y selectores
const btnNew = document.querySelector("#btnAgregar");
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formCliente = document.querySelector("#formCliente");
const API = new Api();

// Configuración de eventos
btnNew.addEventListener("click", agregarCliente);
btnCancelar.addEventListener("click", cancelarCliente);

/////////////////////////////////////////////////////////////////
function inicializarPagina() {
    cargarDatos();
}
document.addEventListener("DOMContentLoaded", inicializarPagina);
//////////////////////////////////////////////////////////////////

formCliente.addEventListener("submit", guardarCliente);

// Validación en tiempo real para nombre y apellido
document.querySelector("#nombre_cliente").addEventListener("input", function (e) {
    let valor = e.target.value;

    // Eliminar caracteres no alfabéticos (excepto espacio)
    valor = valor.replace(/[^a-zA-Z\s]/g, '');

    // No permitir espacios al inicio
    if (valor.startsWith(" ")) {
        valor = valor.trimStart();
    }

    // Reemplazar múltiples espacios internos por uno solo
    valor = valor.replace(/\s{2,}/g, ' ');

    // Dividir por palabras reales
    let partes = valor.split(" ").filter(p => p !== "");

    // Si no se ha escrito nada aún, no permitir escribir un espacio
    if (partes.length === 0 && valor.includes(" ")) {
        valor = "";
    }

    // Si hay más de dos palabras, limitarlo
    if (partes.length > 2) {
        valor = partes.slice(0, 2).join(" ");
    }

    // No permitir espacio al final si ya hay dos palabras
    if (partes.length === 2 && valor.endsWith(" ")) {
        valor = valor.trimEnd();
    }

    e.target.value = valor;
});

// Función para guardar un cliente
function guardarCliente(event) {
    event.preventDefault();
    const formData = new FormData(formCliente);

    // Validación del campo nombre_cliente
    const nombreCliente = formData.get("nombre_cliente").trim();
    const partes = nombreCliente.split(" ").filter(part => part.trim() !== "");

    if (partes.length !== 2) {
        // Mostrar mensaje de error con SweetAlert2
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Debe ingresar un nombre y un apellido.",
            confirmButtonText: "OK"
        });
        return; // No continuar con el envío del formulario
    }

    // Validación del formato de DUI
    const duiCliente = formData.get("dui_cliente").trim();
    if (!/^\d{8}-\d{1}$/.test(duiCliente)) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "El DUI debe tener el formato 12345678-9.",
            confirmButtonText: "OK"
        });
        return;
    }

    // Validación del formato de teléfono
    const telefonoCliente = formData.get("telefono_cliente").trim();
    if (!/^\d{4}-\d{4}$/.test(telefonoCliente)) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "El teléfono debe tener el formato 1234-5678.",
            confirmButtonText: "OK"
        });
        return;
    }

    API.post("cliente/saveCliente", formData).then(
        (data) => {
            if (data.success) {
                
                Swal.fire({
                    icon: "success",
                    text: data.msg || "Cliente guardado con éxito"
                }).then(() => {
                    location.reload(); // Recarga completa del navegador después de mostrar el mensaje de éxito
                });
                cancelarCliente();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg || "Error al guardar el cliente"
                });
            }
        }
    ).catch(
        (e) => {
            console.error("Error, guardando datos:", e);
            Swal.fire({
                icon: "error",
                title: "Error de conexión",
                text: "No se pudo conectar con el servidor"
            });
        }
    );
}

// Función para agregar cliente
function agregarCliente() {
    //agrege par depurar
    console.log("Modo agregar cliente");
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm();  // Llamamos a limpiarForm para limpiar el formulario
}

// Función para cancelar la operación
function cancelarCliente() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos();  // Volvemos a cargar la lista después de cancelar
}

// Cargar lista de clientes
function cargarDatos() {
    API.get("cliente/getAllClientes").then(
        (data) => {
            crearTabla(data.records);
        }
    ).catch(
        (e) => {
            console.error(`Error en la conexión http al cargar clientes: ${e}`);
        }
    );
}

function crearTabla(records) {
    let html = "";
    records.forEach((item, index) => {
        html += `
            <tr>
                <td>${item.id_cliente}</td>
                <td>${item.dui_cliente}</td>
                <td>${item.nombre_cliente}</td>
                <td>${item.telefono_cliente}</td>
                <td>
                    <!--Bloqueo de botón EDITAR si el usuario no es Administrador -->
                    <button type="button" class="btn btn-primary"
                        onclick="${userTipo === 'Administrador' ? `editarCliente(${item.id_cliente})` : `verificarYEditar(${item.id_cliente})`}">
                        <i class="bi bi-pencil-square"></i>
                    </button>

                    <!--Bloqueo de botón ELIMINAR si el usuario no es Administrador -->
                    <button type="button" class="btn btn-danger"
                        onclick="${userTipo === 'Administrador' ? `eliminarCliente(${item.id_cliente})` : `verificarYEliminar(${item.id_cliente})`}">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    contentTable.innerHTML = html;
    function inicializarDataTable() {
        if ($.fn.dataTable.isDataTable('#contentTable')) $('#contentTable').DataTable().destroy();
        new DataTable('#contentTable', {
            language: {
                info: 'Mostrando página _PAGE_ de _PAGES_',
                infoEmpty: 'No hay registros disponibles',
                infoFiltered: '(Filtrar de _MAX_ registros totales)',
                search: "Buscar:",
                lengthMenu: 'Mostrar _MENU_ registros por página',
                zeroRecords: 'No se encontraron resultados',
            }
        });
    }
    
    $('#saveButton').on('click', function () {
        console.log('Guardando datos...');
        inicializarDataTable();
    });
    
    $(document).ready(inicializarDataTable);
    
}

// Inicialización o reinicialización de DataTable


// Función para eliminar un cliente cambiossss
function eliminarCliente(id) {
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Esta acción no se puede deshacer.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            // Enviar el ID como parte de la URL en lugar del cuerpo
            API.delete(`cliente/deleteCliente?id_cliente=${id}`).then(
                (data) => {
                    if (data.success) {
                        Swal.fire({
                            title: "Eliminado",
                            text: data.msg,
                            icon: "success"
                        }).then(() => {
                            location.reload(); // Recarga la página después de mostrar el mensaje de éxito
                        });
                    } else {
                        Swal.fire("Error", data.msg, "error");
                    }
                }
            ).catch((e) => {
                console.error("Error al eliminar el cliente:", e);
            });
        }
    });
}




// Limpiar el formulario de clientes
function limpiarForm() {
    formCliente.reset();
    document.querySelector("#id_cliente").value = "0";
}


// Función para editar un cliente
function editarCliente(id) {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    API.get("cliente/getClienteById?id=" + id).then(
        (data) => {
            if (data.success) {
                mostrarDatosForm(data.records[0]);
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
            console.error("Error: ", e);
        }
    );
}


// Mostrar los datos de un cliente en el formulario
function mostrarDatosForm(record) {
    const { id_cliente, dui_cliente, nombre_cliente, telefono_cliente } = record;
    document.querySelector("#dui_cliente").value = dui_cliente;
    document.querySelector("#nombre_cliente").value = nombre_cliente;
    document.querySelector("#telefono_cliente").value = telefono_cliente;
    document.querySelector("#id_cliente").value = id_cliente;
}

//Se agrego para permisos 
function bloquearAccion(accion, idRegistro) {
    Swal.fire({
        title: "¿Qué tipo de permiso deseas solicitar?",
        input: "radio",
        inputOptions: {
            'único': 'Solo para este registro',
            'todos': 'Para todos los registros del módulo'
        },
        inputValidator: (value) => {
            if (!value) return "Debes seleccionar una opción";
        },
        showCancelButton: true,
        confirmButtonText: "Solicitar permiso",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append("modulo", "clientes");
            formData.append("accion", accion);
            formData.append("id_registro", result.value === 'único' ? idRegistro : '');

            API.post("cliente/solicitarPermiso", formData).then((data) => {
                Swal.fire("Solicitud enviada", data.msg, "success");
            });
        }
    });
}

function verificarYEditar(id) {
    API.get(`cliente/verificarPermiso?modulo=clientes&accion=editar&id_registro=${id}`).then(res => {
        if (res.autorizado) editarCliente(id);
        else bloquearAccion('editar', id);
    });
    
}

function verificarYEliminar(id) {
    API.get(`cliente/verificarPermiso?modulo=clientes&accion=eliminar&id_registro=${id}`).then(res => {
        if (res.autorizado) eliminarCliente(id);
        else bloquearAccion('eliminar', id);
    });
    
}

//////BOTON AYUDA/////////

document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Cómo llenar el formulario de Clientes?',
                html: `
                    <div style="text-align: left; font-size: 17px;">
                        <p><strong>1. Campo para colocar el número de DUI del cliente:</strong><br>
                        Este campo permite ingresar el número único de identificación del cliente. Es obligatorio para validar la identidad del cliente y evitar duplicados.<br>
                        <em>Formato sugerido: 12345678-9</em></p>

                        <p><strong>2. Campo para colocar el nombre y apellido del cliente:</strong><br>
                        Aquí se introduce el nombre completo del cliente. Este dato es fundamental para identificar al cliente en procesos como ventas, consultas o reportes.<br>
                        <em>Ejemplo: Carlos Pérez</em></p>

                        <p><strong>3. Campo para colocar el número de teléfono del cliente:</strong><br>
                        En este campo se escribe el número telefónico del cliente. Es importante para establecer comunicación en caso de seguimiento o atención al cliente.<br>
                        <em>Formato sugerido: 1234-5678</em></p>

                        <hr>

                        <p><strong>4. Botón Cancelar:</strong><br>
                        Al hacer clic en este botón, se cancelan los datos ingresados en el formulario. El sistema descarta la información y regresa a la vista anterior sin realizar ningún guardado.</p>

                        <p><strong>5. Botón Guardar:</strong><br>
                        Este botón permite registrar al cliente en el sistema. Antes de guardar, se realiza una validación de los campos obligatorios. Si todo está correcto, el cliente queda almacenado en la base de datos y disponible para operaciones futuras como ventas o consultas.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 700
            });
        });
    }
});



