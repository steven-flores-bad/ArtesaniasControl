const btnViewReportDetalle = document.querySelector("#btnViewReportDetalle");
const tProducto = document.querySelector("#t_producto_id_producto");
const tCompra = document.querySelector("#t_compra_id_compra");
const frameReportDetalle = document.querySelector("#frameReportDetalle");
const fechaInicio = document.querySelector("#fecha_inicio").value;
const fechaFin = document.querySelector("#fecha_fin").value;

const API = new Api();

document.addEventListener("DOMContentLoaded", cargarDatosDetalle);
btnViewReportDetalle.addEventListener("click", verReporteDetalle);

function cargarDatosDetalle() {
    cargarProductos();
    cargarCompras();
}

function cargarProductos() {
    API.get("detallecompras/getProductos").then(data => {
        if (data.success) {
            tProducto.innerHTML = "<option value='0'>Todos</option>";
            data.records.forEach(item => {
                const opt = document.createElement("option");
                opt.value = item.id_producto;
                opt.textContent = item.nombre_producto;
                tProducto.append(opt);
            });
        }
    });
}

function cargarCompras() {
    API.get("detallecompras/getCompras").then(data => {
        if (data.success) {
            tCompra.innerHTML = "<option value='0'>Todas</option>";
            data.records.forEach(item => {
                const opt = document.createElement("option");
                opt.value = item.id_compra;
                opt.textContent = `Compra #${item.id_compra} - ${item.fecha_compra}`;
                tCompra.append(opt);
            });
        }
    });
}

function verReporteDetalle() {
    const mes = document.querySelector("#mes").value;
    const producto = tProducto.value;
    const compra = tCompra.value;
    const fechaInicio = document.querySelector("#fecha_inicio").value;
    const fechaFin = document.querySelector("#fecha_fin").value;

    frameReportDetalle.src = `${BASE_API}detallecompras/getReport?idProducto=${producto}&idCompra=${compra}&mes=${mes}&fechaInicio=${fechaInicio}&fechaFin=${fechaFin}`;
}

////AYUDA///////
document.addEventListener("DOMContentLoaded", () => {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", () => {
            Swal.fire({
                title: 'Ayuda - Filtros de Detalle de Compra',
                html: `
                    <div style="text-align: left; font-size: 18px;">
                        <p><strong>1. Producto:</strong> Selecciona un producto específico para ver su historial, o elige "Todos" para mostrar todos los productos registrados.</p>
                        <p><strong>2. Compra:</strong> Filtra los detalles por una compra general específica o selecciona "Todas" para incluir todos los registros.</p>
                        <p><strong>3. Mes:</strong> Permite mostrar detalles de un mes en particular. "Todos" mostrará los de cualquier mes.</p>
                        <p><strong>4. Desde:</strong> Fecha inicial del rango para consultar los detalles registrados desde ese día.</p>
                        <p><strong>5. Hasta:</strong> Fecha final del rango para mostrar solo los registros ingresados hasta ese momento.</p>
                        <p><strong>6. Botón Ver Detalles:</strong> Ejecuta la búsqueda con los filtros aplicados y genera el reporte correspondiente.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 700
            });
        });
    }
});
