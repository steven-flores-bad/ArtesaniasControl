// Variables y selectores
const btnViewReportDetalle = document.querySelector("#btnViewReportDetalle");
const tProducto = document.querySelector("#t_producto_id_producto");
const tVenta = document.querySelector("#t_venta_id_venta");
const frameReportDetalle = document.querySelector("#frameReportDetalle");

const API = new Api();

// Eventos
document.addEventListener("DOMContentLoaded", cargarDatosDetalle);
btnViewReportDetalle.addEventListener("click", verReporteDetalle);

// Funciones

// Cargar productos y ventas al cargar la página
function cargarDatosDetalle() {
    cargarProductos();
    cargarVentas();
}

// Cargar lista de productos para el filtro
function cargarProductos() {
    API.get("detalleventa/getProductos").then(
        (data) => {
            if (data.success) {
                tProducto.innerHTML = "";
                const optionProducto = document.createElement("option");
                optionProducto.value = 0;
                optionProducto.textContent = "Todos";
                tProducto.append(optionProducto);
                data.records.forEach(
                    (item) => {
                        const { id_producto, nombre_producto } = item;
                        const optionProducto = document.createElement("option");
                        optionProducto.value = id_producto;
                        optionProducto.textContent = nombre_producto;
                        tProducto.append(optionProducto);
                    }
                );
            }
        }
    ).catch(
        (e) => {
            console.error("Error al cargar productos:", e);
        }
    );
}

// Cargar lista de ventas para el filtro
function cargarVentas() {
    API.get("detalleventa/getVentas").then(
        (data) => {
            if (data.success) {
                tVenta.innerHTML = "";
                const optionVenta = document.createElement("option");
                optionVenta.value = 0;
                optionVenta.textContent = "Todas";
                tVenta.append(optionVenta);
                data.records.forEach(
                    (item) => {
                        const { id_venta, fecha_venta } = item;
                        const optionVenta = document.createElement("option");
                        optionVenta.value = id_venta;
                        optionVenta.textContent = `Venta #${id_venta} - ${fecha_venta}`;
                        tVenta.append(optionVenta);
                    }
                );
            }
        }
    ).catch(
        (e) => {
            console.error("Error al cargar ventas:", e);
        }
    );
}

// Generar reporte basado en los filtros seleccionados
// Generar reporte basado en los filtros seleccionados
function verReporteDetalle() {
    const mes = document.querySelector("#mes").value;
    const producto = document.querySelector("#t_producto_id_producto").value;
    const venta = document.querySelector("#t_venta_id_venta").value;

    frameReportDetalle.src = `${BASE_API}detalleventa/getReport?idProducto=${producto}&idVenta=${venta}&mes=${mes}`;
}

/////////BOTON AYUDA//////////

document.addEventListener("DOMContentLoaded", () => {
    const btnAyuda = document.getElementById("btnAyuda");

    btnAyuda.addEventListener("click", () => {
        Swal.fire({
            title: 'Ayuda - Filtros de Detalle de Venta',
            html: `
                <b>1. Producto:</b> Selecciona un producto específico o "Todos" para ver todos.<br><br>
                <b>2. Venta:</b> Filtra por el ID de una venta específica o deja en "Todas".<br><br>
                <b>3. Mes:</b> Permite ver detalles de venta de un mes concreto o de todo el periodo.<br><br>
                <b>4. Botón Ver Detalles:</b> Ejecuta la búsqueda y muestra los resultados según los filtros.
            `,
            icon: 'info',
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#3085d6'
        });
    });
});

