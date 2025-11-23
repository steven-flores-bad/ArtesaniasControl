// Selectores
const btnViewReport = document.querySelector("#btnViewReport");
const productoInput = document.querySelector("#producto");
const fechaInicio = document.querySelector("#fecha_inicio");
const fechaFin = document.querySelector("#fecha_fin");
const frameReport = document.querySelector("#frameReport");

// Evento principal
btnViewReport.addEventListener("click", verReporte);

// Función para generar y mostrar el reporte
function verReporte() {
    const producto = productoInput.value.trim();
    const inicio = fechaInicio.value;
    const fin = fechaFin.value;

    // Validar ID del producto
    if (!producto) {
        Swal.fire({
            icon: 'warning',
            title: 'ID requerido',
            text: 'Debes ingresar el ID del producto a buscar.',
        });
        return;
    }

    // Validación de fechas
    if (!inicio || !fin) {
        Swal.fire({
            icon: 'warning',
            title: 'Fechas requeridas',
            text: 'Debes seleccionar una fecha de inicio y una de fin.',
        });
        return;
    }

    if (new Date(inicio) > new Date(fin)) {
        Swal.fire({
            icon: 'error',
            title: 'Fecha inválida',
            text: 'La fecha de inicio no puede ser mayor que la fecha de fin.',
        });
        return;
    }

    // Construcción de URL para el PDF
    const url = `${BASE_API}kardex/getReport?producto=${encodeURIComponent(producto)}&fecha_inicio=${inicio}&fecha_fin=${fin}`;
    frameReport.src = url;
}


//////////////BOTON AYUDA////////////
document.addEventListener("DOMContentLoaded", () => {
    const btnAyuda = document.getElementById("btnAyuda");

    btnAyuda.addEventListener("click", () => {
        Swal.fire({
            title: 'Ayuda - Filtro de Movimientos de Producto',
            html: `
                <b>• ID producto a buscar:</b><br>
                Ingresa el código del producto para consultar su historial.<br>
                <i>Ejemplo:</i> 00002<br><br>

                <b>• Fecha inicio:</b><br>
                Selecciona desde qué fecha deseas ver los movimientos.<br>
                <i>Ejemplo:</i> 01/05/2025<br><br>

                <b>• Fecha fin:</b><br>
                Indica hasta qué fecha mostrar los registros.<br>
                <i>Ejemplo:</i> 29/05/2025<br><br>

                <b>• Ver Movimientos:</b><br>
                Genera el reporte filtrado según el producto y el rango de fechas indicados.<br>
                <i>Ejemplo:</i> Al dar clic, se mostrarán las entradas y salidas del producto 00002 entre el 01 y el 29 de mayo de 2025.
            `,
            icon: 'info',
            confirmButtonText: 'Entendido',
            confirmButtonColor: '#3085d6'
        });
    });
});
