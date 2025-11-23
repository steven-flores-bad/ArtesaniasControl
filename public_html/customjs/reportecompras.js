// Variables y selectores
const btnViewReport = document.querySelector("#btnViewReport");
const tProveedor = document.querySelector("#t_proveedor_id_proveedor");
const tEmpleado = document.querySelector("#t_empleado_id_empleado");
const fechaInicio = document.querySelector("#fecha_inicio");
const fechaFin = document.querySelector("#fecha_fin");
const frameReport = document.querySelector("#frameReport");


const API = new Api();


// Eventos
document.addEventListener("DOMContentLoaded", cargarDatos);
btnViewReport.addEventListener("click", verReporte);


// Funciones


// Cargar datos de proveedores
function cargarDatos() {
    API.get("proveedores/getAll").then((data) => {
        if (data.success) {
            tProveedor.innerHTML = "";
            const optionProveedor = document.createElement("option");
            optionProveedor.value = 0;
            optionProveedor.textContent = "Todos";
            tProveedor.append(optionProveedor);
            data.records.forEach((item) => {
                const { id_proveedor, nombre_proveedor } = item;
                const optionProveedor = document.createElement("option");
                optionProveedor.value = id_proveedor;
                optionProveedor.textContent = nombre_proveedor;
                tProveedor.append(optionProveedor);
            });
        }
        cargarEmpleados();
    }).catch((e) => {
        console.error("Error:", e);
    });
}


// Cargar datos de empleados
function cargarEmpleados() {
    API.get("compras/get_All").then((data) => {
        if (data.success) {
            tEmpleado.innerHTML = "";
            const optionEmpleado = document.createElement("option");
            optionEmpleado.value = 0;
            optionEmpleado.textContent = "Todos";
            tEmpleado.append(optionEmpleado);
            data.records.forEach((item) => {
                const { id_empleado, nombre_empleado } = item;
                const optionEmpleado = document.createElement("option");
                optionEmpleado.value = id_empleado;
                optionEmpleado.textContent = nombre_empleado;
                tEmpleado.append(optionEmpleado);
            });
        }
    }).catch((e) => {
        console.error("Error:", e);
    });
}


// Generar el reporte basado en los filtros
function verReporte() {
    // Validar que las fechas estén correctamente seleccionadas


    // Validar que la fecha de inicio no sea mayor que la fecha de fin
    if (new Date(fechaInicio.value) > new Date(fechaFin.value)) {
        Swal.fire({
            icon: 'error',
            title: 'Fecha inválida',
            text: 'La fecha de inicio no puede ser mayor que la fecha de finalización.',
        });
        return;
    }


    // Generar la URL del reporte con los filtros seleccionados
    frameReport.src = `${BASE_API}compras/getReport?idproveedor=${tProveedor.value}&idempleado=${tEmpleado.value}&fecha_inicio=${fechaInicio.value}&fecha_fin=${fechaFin.value}`;
}


////////BOTON AYUDA/////////////

document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Cómo usar los filtros del reporte de compras?',
                html: `
                    <div style="text-align: left; font-size: 18px;">
                        <p><strong>1. Proveedor:</strong> Desplegable para seleccionar un proveedor específico o ver todas las compras.<br>
                        <em>Ejemplo: Seleccionar “Carlos Pérez” o “Todos”.</em></p>

                        <p><strong>2. Empleado:</strong> Filtro para elegir al empleado que registró la compra.<br>
                        <em>Ejemplo: “Laura Mendoza” o “Todos”.</em></p>

                        <p><strong>3. Fecha de inicio:</strong> Fecha desde la cual se desea comenzar a consultar.<br>
                        <em>Ejemplo: 01/05/2025.</em></p>

                        <p><strong>4. Fecha de fin:</strong> Fecha hasta la cual se mostrarán las compras.<br>
                        <em>Ejemplo: 28/05/2025.</em></p>

                        <p><strong>5. Botón Ver Compras:</strong> Ejecuta la búsqueda con los filtros seleccionados y muestra el reporte de resultados.</p>
                    </div>
                `,
                icon: 'info',
                width: 700,
                confirmButtonText: 'Entendido'
            });
        });
    }
});
