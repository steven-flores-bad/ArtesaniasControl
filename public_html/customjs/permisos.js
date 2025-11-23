document.addEventListener("DOMContentLoaded", () => {
    cargarPermisos();

       // Cada 5 segundos, borra filtros y recarga todo
       setInterval(() => {
        const modulo = document.getElementById("filtroModulo").value;
        const estado = document.getElementById("filtroEstado").value;
        const usuario = document.getElementById("filtroUsuario").value;
    
        // Solo recarga automáticamente si NO hay filtros activos
        if (!modulo && !estado && !usuario) {
            cargarPermisos(); // sin borrar filtros
        }
    }, 5000);
});

function cargarPermisos() {
    const modulo = document.getElementById("filtroModulo").value;
    const estado = document.getElementById("filtroEstado").value;
    const usuario = document.getElementById("filtroUsuario").value;

    const params = new URLSearchParams();
    if (modulo) params.append("modulo", modulo);
    if (estado) params.append("estado", estado);
    if (usuario) params.append("usuario", usuario);

    fetch(`index.php?action=permisos/getAll&${params.toString()}`)
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector("#tablaPermisos tbody");
            tbody.innerHTML = "";
            data.records.forEach((permiso, i) => {
                const row = document.createElement("tr");
                row.innerHTML = `
                <td>${i + 1}</td>
                <td>${permiso.nombre_usuario} (${permiso.id_usuario})</td>
                <td>${permiso.modulo}</td>
                <td>${permiso.registro_visible || 'Todos'}</td>
                <td>${permiso.accion}</td>
                <td>${formatearFecha(permiso.fecha_solicitud)}</td>
                <td>${formatearFecha(permiso.fecha_expiracion)}</td>
                <td>${permiso.estado}</td>
                <td>
                <button onclick="eliminarPermiso(${permiso.id_permiso})" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i> Eliminar
                </button>

                ${permiso.estado === "pendiente" ? `
                    <button onclick="aprobarPermiso(${permiso.id_permiso})" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-check-circle"></i> Aceptar
                    </button>
                    <button onclick="rechazarPermiso(${permiso.id_permiso})" class="btn btn-sm btn-outline-warning">
                        <i class="bi bi-x-circle"></i> Rechazar
                    </button>
                    ` : ''}
                </td>

                    
                `;
                tbody.appendChild(row);
            });
        });
}

function aprobarPermiso(id) {
    fetch(`index.php?action=permisos/aprobar&id=${id}`)
        .then(res => res.json())
        .then(() => cargarPermisos());
}

function rechazarPermiso(id) {
    fetch(`index.php?action=permisos/rechazar&id=${id}`)
        .then(res => res.json())
        .then(() => cargarPermisos());
}
function eliminarPermiso(id) {
    Swal.fire({
        title: "¿Eliminar esta solicitud?",
        text: "Esta acción no se puede deshacer.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`index.php?action=permisos/eliminar&id=${id}`)
                .then(res => res.json())
                .then(() => {
                    Swal.fire("Eliminado", "La solicitud fue eliminada correctamente.", "success");
                    cargarPermisos();
                });
        }
    });
}
function formatearFecha(fechaISO) {
    const fecha = new Date(fechaISO);
    const dia = String(fecha.getDate()).padStart(2, '0');
    const mes = String(fecha.getMonth() + 1).padStart(2, '0');
    const anio = fecha.getFullYear();
    const horas = String(fecha.getHours()).padStart(2, '0');
    const minutos = String(fecha.getMinutes()).padStart(2, '0');

    return `${dia}/${mes}/${anio} ${horas}:${minutos}`;
}


////////BOTON AYUDA///////////

document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Cómo funciona la tabla de Permisos Temporales?',
                html: `
                    <div style="text-align: left; font-size: 16px;">
                        <p><strong>• #:</strong> Número consecutivo que identifica la posición de la solicitud.<br>
                        <em>Ejemplo: 1, 2, 3...</em></p>

                        <p><strong>• Usuario:</strong> Empleado que solicitó el permiso, con su ID entre paréntesis.<br>
                        <em>Ejemplo: Juan Lopez (10)</em></p>

                        <p><strong>• Módulo:</strong> Área del sistema donde se desea realizar una acción.<br>
                        <em>Ejemplo: compras, proveedores, clientes</em></p>

                        <p><strong>• Registro:</strong> Código o ID del registro específico al que aplica la solicitud.<br>
                        <em>Ejemplo: 15, AOCR1127-55, Todos</em></p>

                        <p><strong>• Acción:</strong> La operación que se desea realizar.<br>
                        <em>Ejemplo: editar</em></p>

                        <p><strong>• Fecha solicitud:</strong> Fecha y hora exacta de la solicitud.<br>
                        <em>Ejemplo: 28/05/2025 20:39</em></p>

                        <p><strong>• Fecha expiración:</strong> Tiempo límite en que el permiso sigue activo si se aprueba.<br>
                        <em>Ejemplo: 28/05/2025 20:49</em></p>

                        <p><strong>• Estado:</strong> Muestra si la solicitud está pendiente, aceptada o rechazada.<br>
                        <em>Ejemplo: pendiente, aceptado, rechazado</em></p>

                        <p><strong>• Opciones:</strong> Botones que el administrador usa para aceptar, rechazar o eliminar.<br>
                        <em>Ejemplo: Clic en "Aceptar" para otorgar el permiso.</em></p>

                        <hr>

                        <h5 class="mt-3">📌 Filtros disponibles:</h5>
                        <p><strong>• Todos los módulos:</strong> Filtra las solicitudes por el módulo correspondiente.<br>
                        <em>Ejemplo: “ventas” para ver solo esas solicitudes.</em></p>

                        <p><strong>• Todos los estados:</strong> Filtra por estado de la solicitud.<br>
                        <em>Ejemplo: “pendiente” para revisar las no resueltas.</em></p>

                        <p><strong>• Buscar por ID o nombre:</strong> Campo para escribir y encontrar más rápido.<br>
                        <em>Ejemplo: “Juan” o “15”.</em></p>

                        <p><strong>• Filtrar:</strong> Aplica los filtros seleccionados.<br>
                        <em>Ejemplo: Módulo “clientes” + estado “aceptado”.</em></p>
                    </div>
                `,
                icon: 'info',
                width: 750,
                confirmButtonText: 'Entendido'
            });
        });
    }
});

