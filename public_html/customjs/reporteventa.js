// Variables y selectores
const btnViewReport = document.querySelector("#btnViewReport");
const tCliente = document.querySelector("#t_cliente_id_cliente");
const tEmpleado = document.querySelector("#t_empleado_id_empleado");
const frameReport = document.querySelector("#frameReport");

const API = new Api();

// Eventos
document.addEventListener("DOMContentLoaded", cargarDatos);
btnViewReport.addEventListener("click", verReporte);

// Funciones

// Cargar clientes y empleados al cargar la página
function cargarDatos() {
    cargarClientes();
    cargarEmpleados();
}

// Cargar lista de clientes para el filtro
function cargarClientes() {
    API.get("venta/getClientes").then(
        (data) => {
            if (data.success) {
                tCliente.innerHTML = "";
                const optionCliente = document.createElement("option");
                optionCliente.value = 0;
                optionCliente.textContent = "Todos";
                tCliente.append(optionCliente);
                data.records.forEach(
                    (item) => {
                        const { id_cliente, nombre_cliente } = item;
                        const optionCliente = document.createElement("option");
                        optionCliente.value = id_cliente;
                        optionCliente.textContent = nombre_cliente;
                        tCliente.append(optionCliente);
                    }
                );
            }
        }
    ).catch(
        (e) => {
            console.error("Error al cargar clientes:", e);
        }
    );
}

// Cargar lista de empleados para el filtro
function cargarEmpleados() {
    API.get("venta/getEmpleados").then(
        (data) => {
            if (data.success) {
                tEmpleado.innerHTML = "";
                const optionEmpleado = document.createElement("option");
                optionEmpleado.value = 0;
                optionEmpleado.textContent = "Todos";
                tEmpleado.append(optionEmpleado);
                data.records.forEach(
                    (item) => {
                        const { id_empleado, nombre_empleado } = item;
                        const optionEmpleado = document.createElement("option");
                        optionEmpleado.value = id_empleado;
                        optionEmpleado.textContent = nombre_empleado;
                        tEmpleado.append(optionEmpleado);
                    }
                );
            }
        }
    ).catch(
        (e) => {
            console.error("Error al cargar empleados:", e);
        }
    );
}

// Generar reporte basado en los filtros seleccionados
function verReporte() {
    const cliente = tCliente.value;
    const empleado = tEmpleado.value;
    const mesElement = document.querySelector("#filtro_mes"); // Buscar el campo de mes

    // Validar si el elemento #filtro_mes existe y obtener su valor
    const mes = mesElement ? mesElement.value : "0"; // Si no existe, usar "0" como valor predeterminado

    // Generar la URL del reporte
    frameReport.src = `${BASE_API}venta/getReport?idCliente=${cliente}&idEmpleado=${empleado}&mes=${mes}`;
}


/////BOTON AYUDA/////////

document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.querySelector("#btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Cómo usar el reporte de ventas?',
                html: `
                <ul style="text-align: left;">
                    <li><strong>Cliente:</strong> Menú desplegable para seleccionar un cliente específico. Si se deja en "Todos", se mostrarán ventas de todos los clientes.</li>
                    <li><strong>Empleado:</strong> Permite filtrar por el empleado que registró la venta. "Todos" incluye a cualquier empleado.</li>
                    <li><strong>Mes:</strong> Filtra las ventas según un mes específico. Si se selecciona "Todos", se muestran ventas de cualquier mes.</li>
                    <li><strong>Botón Ver Ventas:</strong> Ejecuta la búsqueda y muestra el reporte según los filtros aplicados.</li>
                </ul>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                customClass: {
                    htmlContainer: 'text-start'
                }
            });
        });
    }
});
