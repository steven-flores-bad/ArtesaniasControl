document.addEventListener("DOMContentLoaded", function () {
    fetch("logoperaciones/mostrarOperaciones")
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                mostrarRegistrosComoFilas(data.records);
            }
        })
        .catch(err => {
            console.error("Error cargando logs:", err);
        });
});

function mostrarRegistrosComoFilas(logs) {
    const tbody = document.querySelector("#tablaLogs tbody");
    tbody.innerHTML = "";

    logs.forEach(log => {
        const fila = document.createElement("tr");

        // Parsear JSON, si no, dejar como "NULL"
        const datosAnteriores = log.datos_anteriores ? formatearJSON(log.datos_anteriores) : "Sin Cambios";
        const datosNuevos = log.datos_nuevos ? formatearJSON(log.datos_nuevos) : "Sin cambios";

        fila.innerHTML = `
            <td>${log.id_log}</td>
            <td>${log.tabla_afectada}</td>
            <td>${log.id_registro_afectado}</td>
            <td>${log.tipo_operacion}</td>
            <td><div class="log-json">${datosAnteriores}</div></td>
            <td><div class="log-json">${datosNuevos}</div></td>
            <td>${log.fecha_operacion}</td>
            <td>${log.usuario}</td>
        `;

        tbody.appendChild(fila);
    });

    inicializarDataTable();
}

function formatearJSON(cadena) {
    try {
        const obj = JSON.parse(cadena);
        let resultado = "";
        for (let clave in obj) {
            if (obj.hasOwnProperty(clave)) {
                resultado += `${clave}: ${obj[clave]}\n`;
            }
        }
        return resultado.trim(); // Quita último salto de línea
    } catch (e) {
        return cadena;
    }
}


function inicializarDataTable() {
    if ($.fn.DataTable.isDataTable('#tablaLogs')) {
        $('#tablaLogs').DataTable().destroy();
    }

    $('#tablaLogs').DataTable({
        pageLength: 10,
        order: [[0, 'desc']]
    });
}

//////////BOTON AYUDA/////////
document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Cómo funciona la Bitácora?',
                html: `
                    <div style="text-align: left; font-size: 18px;">
                        <p><strong>1. ID:</strong> Identificador único de cada entrada en la bitácora.<br>
                        <em>Se genera automáticamente para llevar un control ordenado.</em></p>

                        <p><strong>2. Módulo Afectado:</strong> Muestra en qué parte del sistema se realizó la acción.<br>
                        <em>Ejemplo: Ventas, Compras, Proveedores.</em></p>

                        <p><strong>3. ID Registro:</strong> Es el código del elemento modificado.<br>
                        <em>Ejemplo: ID de una venta actualizada.</em></p>

                        <p><strong>4. Operación:</strong> Tipo de acción registrada.<br>
                        <em>Puede ser: Insertó (nuevo registro), Actualizó (modificación).</em></p>

                        <p><strong>5. Datos Anteriores:</strong> Muestra cómo estaban los datos antes del cambio.<br>
                        <em>Útil para auditar errores o comparaciones.</em></p>

                        <p><strong>6. Datos Nuevos:</strong> Refleja cómo quedaron los datos después del cambio.<br>
                        <em>Permite ver qué se modificó exactamente.</em></p>

                        <p><strong>7. Fecha:</strong> Fecha y hora exactas de la operación.<br>
                        <em>Sirve como registro cronológico para auditoría.</em></p>

                        <p><strong>8. Usuario:</strong> Nombre de quien realizó el cambio.<br>
                        <em>Brinda transparencia y control del sistema.</em></p>
                    </div>
                `,
                icon: 'info',
                width: 700,
                confirmButtonText: 'Entendido'
            });
        });
    }
});
