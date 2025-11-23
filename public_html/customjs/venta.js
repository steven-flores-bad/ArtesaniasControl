// Variables globales y selectores
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formVenta = document.querySelector("#formVenta");
const selectCliente = document.querySelector("#t_cliente_id_cliente");
const selectEmpleado = document.querySelector("#t_empleado_id_empleado"); // Selector para el select de empleados
const API = new Api();

// Configuración de eventos
btnCancelar.addEventListener("click", cancelarVenta);

document.addEventListener("DOMContentLoaded", inicializarPagina);
formVenta.addEventListener("submit", guardarVenta);

function inicializarPagina() {
    cargarDatos();
    cargarClientes(); 
    cargarEmpleados(); // Cargar empleados al iniciar
}

// Función para mostrar el formulario y limpiar campos
function agregarVenta() {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm();
}

// Ocultar formulario y mostrar lista
function cancelarVenta() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos();
}

// Cargar lista de ventas
function cargarDatos() {
    API.get("venta/getAllVentas").then(
        (data) => {
            crearTabla(data.records);
        }
    ).catch(
        (e) => {
            console.error(`Error en la conexión al cargar ventas: ${e}`);
        }
    );
}

// Cargar lista de clientes para el select
function cargarClientes() {
    API.get("venta/getClientes").then((data) => {
        if (data.success) {
            selectCliente.innerHTML = '<option value="">Seleccione un cliente</option>';
            data.records.forEach(cliente => {
                const option = document.createElement("option");
                option.value = cliente.id_cliente;
                option.text = cliente.nombre_cliente;
                selectCliente.appendChild(option);
            });
        } else {
            console.error("Error al cargar clientes:", data.msg);
        }
    }).catch((error) => {
        console.error("Error en la petición de clientes:", error);
    });
}

// Cargar lista de empleados para el select
function cargarEmpleados() {
    API.get("venta/getEmpleados").then((data) => {
        if (data.success) {
            selectEmpleado.innerHTML = '<option value="">Seleccione un empleado</option>';
            data.records.forEach(empleado => {
                const option = document.createElement("option");
                option.value = empleado.id_empleado;
                option.text = empleado.nombre_empleado;
                selectEmpleado.appendChild(option);
            });
        } else {
            console.error("Error al cargar empleados:", data.msg);
        }
    }).catch((error) => {
        console.error("Error en la petición de empleados:", error);
    });
}

// Función para cambiar el formato de fecha
function formatFecha(fecha) {
    const fechaObj = new Date(fecha); // Convierte el string a un objeto de fecha
    const dia = String(fechaObj.getDate()).padStart(2, '0');
    const mes = String(fechaObj.getMonth() + 1).padStart(2, '0'); // Los meses son 0-11
    const anio = fechaObj.getFullYear();
    return `${dia}/${mes}/${anio}`; // Formato DD/MM/AAAA
}

////////////////////////////cambios en botones con permisos/////////////////////////////////////////////////////////////////////

function crearTabla(records) {
    // Iterar sobre cada registro y construir el HTML para la tabla
    let html = "";
    records.forEach((item, index) => {
        // Cambiar el formato de la fecha usando una función
        const fechaFormateada = formatFecha(item.fecha_venta); // Llama a formatFecha para formatear

        // Verificar si el cliente es null o vacío, y dejarlo en blanco si no está presente
        const clienteInfo = item.t_cliente_id_cliente 
            ? `${item.t_cliente_id_cliente} - ${item.nombre_cliente}` 
            : "Cliente no asignado";

        // Construir una fila de la tabla con los datos formateados
        html += `
            <tr>
                <td>${item.id_venta}</td>
                <td>${fechaFormateada}</td> <!-- Muestra la fecha con el nuevo formato -->
                <td>$${item.total_venta}</td>
                <td>${clienteInfo}</td> <!-- Deja en blanco si no hay cliente -->
                <td>${item.t_empleado_id_empleado} - ${item.nombre_empleado}</td>
                <td>
                    <button type="button" class="btn btn-primary"
                        onclick="${userTipo === 'Administrador' ? `editarVenta(${item.id_venta})` : `verificarYEditar(${item.id_venta})`}">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-danger"
                        onclick="${userTipo === 'Administrador' ? `eliminarVenta(${item.id_venta})` : `verificarYEliminar(${item.id_venta})`}">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>

            </tr>
        `;
    });
    

    // Insertar las filas generadas en la tabla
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

//cambio permiso
function bloquearAccion(accion) {
    Swal.fire({
        icon: "error",
        title: "Acceso Denegado",
        text: `No tienes permisos para ${accion} ventas.`
    });
}

// Guardar una venta con validación de límite de tres dígitos en total de venta
function guardarVenta(event) {
    event.preventDefault();
    const formData = new FormData(formVenta);
// Guardar una venta con validación de límites y valores negativos

function guardarVenta(event) {
    event.preventDefault();
    const formData = new FormData(formVenta);

    // Obtener y validar el valor del total de venta
    const totalVenta = parseFloat(formData.get("total_venta"));

    // Validación: Total de venta no puede ser negativo
    if (isNaN(totalVenta) || totalVenta < 0) {
        Swal.fire({
            icon: "warning",
            title: "Valor inválido",
            text: "El total de venta no puede ser negativo o estar vacío."
        });
        return; // Detener el envío del formulario
    }

    // Validación: Total de venta no puede superar los tres dígitos
    if (totalVenta > 999) {
        Swal.fire({
            icon: "warning",
            title: "Límite excedido",
            text: "El total de venta no puede superar la cantidad de (1000)."
        });
        return; // Detener el envío del formulario
    }

    //corrección del cliente opcional
    const cliente = formData.get("t_cliente_id_cliente");
    if (cliente === "") {
        formData.set("t_cliente_id_cliente", null); // o formData.delete(...) si en tu backend manejás nulls con isset
    }

    // Enviar los datos al servidor si todas las validaciones pasan
    API.post("venta/saveVenta", formData).then(
        (data) => {
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    text: data.msg
                }).then(() => {
                    location.reload(); // Recarga completa del navegador después de mostrar el mensaje de éxito
                });
                cancelarVenta();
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
            console.error("Error guardando datos:", e);
        }
    );
}
    
    // Código original para guardar la venta
    API.post("venta/saveVenta",formData).then(
        (data) => {
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    text: data.msg
                }).then(() => {
                    location.reload(); // Recarga completa del navegador después de mostrar el mensaje de éxito
                });
                cancelarVenta();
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
            console.error("Error guardando datos:", e);
        }
    );
}

// Limpiar el formulario de ventas
function limpiarForm() {
    formVenta.reset();
    document.querySelector("#id_venta").value = "0";
}

// Función para editar una venta
function editarVenta(id) {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    API.get("venta/getVentaById?id=" + id).then(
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
            console.error("Error al obtener datos:", e);
        }
    );
}

// Función para eliminar una venta
function eliminarVenta(id) {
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
            API.delete(`venta/deleteVenta?id_venta=${id}`).then(
                (data) => {
                    if (data.success) {
                        Swal.fire({
                            title: "Eliminado",
                            text: data.msg,
                            icon: "success"
                        }).then(() => {
                            location.reload(); // Recarga completa del navegador después de mostrar el mensaje de éxito
                        });
                    } else {
                        Swal.fire("Error", data.msg, "error");
                    }
                }
            ).catch((e) => {
                console.error("Error al eliminar la venta:", e);
                Swal.fire({
                    icon: "error",
                    title: "Error de conexión",
                    text: "No se pudo conectar con el servidor"
                });
            });
        }
    });
}


///////se agrego lo de los permisos ////////////////////////////////////////////////////////////
// 🚫 VERIFICAR PERMISOS TEMPORALES PARA EDITAR Y ELIMINAR
function verificarYEditar(id) {
    API.get(`venta/verificarPermiso?modulo=venta&id_registro=${id}&accion=editar`).then(res => {
        if (res.autorizado) editarVenta(id);
        else bloquearAccion('editar', id);
    });
}

function verificarYEliminar(id) {
    API.get(`venta/verificarPermiso?modulo=venta&id_registro=${id}&accion=eliminar`).then(res => {
        if (res.autorizado) eliminarVenta(id);
        else bloquearAccion('eliminar', id);
    });
}

// 🛑 SOLICITAR PERMISO SI NO ESTÁ AUTORIZADO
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
            formData.append("modulo", "venta");
            formData.append("accion", accion);
            formData.append("id_registro", result.value === 'único' ? idRegistro : '');

            API.post("venta/solicitarPermiso", formData).then((data) => {
                Swal.fire("Solicitud enviada", data.msg, "success");
            });
        }
    });
}

////////////////////////////////////////////////////////////////////////////////////////
// Mostrar los datos de una venta en el formulario
function mostrarDatosForm(record) {
    const { id_venta, fecha_venta, total_venta, t_cliente_id_cliente, t_empleado_id_empleado } = record;
    document.querySelector("#fecha_venta").value = fecha_venta.split(" ")[0]; 
    document.querySelector("#total_venta").value = total_venta;
    document.querySelector("#t_cliente_id_cliente").value = t_cliente_id_cliente;
    document.querySelector("#t_empleado_id_empleado").value = t_empleado_id_empleado;
    document.querySelector("#id_venta").value = id_venta;
}