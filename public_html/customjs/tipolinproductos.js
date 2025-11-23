// Variables globales y selectores
const btnNew = document.querySelector("#btnAgregar");
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formTipolinProducto = document.querySelector("#formTipolinProducto");
const API = new Api();

// Configuración de eventos
btnNew.addEventListener("click", agregarTipolinProducto);
btnCancelar.addEventListener("click", cancelarTipolinProducto);
document.addEventListener("DOMContentLoaded", cargarDatos);
formTipolinProducto.addEventListener("submit", guardarTipolinProducto);

// Funciones principales
function agregarTipolinProducto() {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm();
}

function cancelarTipolinProducto() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos();
}

function cargarDatos() {
    API.get("tipolinproductos/getAll").then((data) => {
        crearTabla(data.records);
    }).catch((e) => {
        console.error(`Error al cargar tipos de línea de productos: ${e}`);
    });
}
///////////////////////////////////////////////cambios en la tabla con permisos en los botones /////////////////////////////////////////////////////////////////////
function crearTabla(records) {
    let html = "";

    // Determinar funciones según tipo de usuario
    const fnEditar = userTipo === "Administrador" ? "editarTipolinProducto" : "verificarYEditar";
    const fnEliminar = userTipo === "Administrador" ? "eliminarTipolinProducto" : "verificarYEliminar";

    records.forEach((item, index) => {
        const botones = `
            <div class="d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-primary btn-sm"
                        onclick="${fnEditar}('${item.cod_tipolinproducto}')">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <button type="button" class="btn btn-danger btn-sm"
                        onclick="${fnEliminar}('${item.cod_tipolinproducto}')">
                    <i class="bi bi-trash"></i>
                </button>
            </div>`;

        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.cod_tipolinproducto}</td>
                <td>${item.nombre_linproducto}</td>
                <td>${item.descripcion_linproducto}</td>
                <td>${botones}</td>
            </tr>`;
    });

    contentTable.innerHTML = html;
    inicializarDataTable();
}

function inicializarDataTable() {
    if ($.fn.dataTable.isDataTable('#contentTable')) {
        $('#contentTable').DataTable().destroy();
    }
    $('#contentTable').DataTable({
        destroy: true,
        language: {
            info: 'Mostrando página _PAGE_ de _PAGES_',
            infoEmpty: 'No hay registros disponibles',
            infoFiltered: '(Filtrado de _MAX_ registros totales)',
            search: "Buscar:",
            lengthMenu: 'Mostrar _MENU_ registros por página',
            zeroRecords: 'No se encontraron resultados',
        },
        columns: [
            { title: "Correlativo" },
            { title: "Código" },
            { title: "Nombre" },
            { title: "Descripción" },
            { title: "Acciones", orderable: false, className: "text-center" }
        ]
    });
}

function guardarTipolinProducto(event) {
    event.preventDefault();
    const nombre = document.querySelector("#nombre_linproducto").value.trim();
    const descripcion = document.querySelector("#descripcion_linproducto").value.trim();
    const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;

    if (!regex.test(nombre) || !regex.test(descripcion)) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Nombre y descripción solo deben tener letras, espacios y tildes."
        });
        return;
    }

    const formData = new FormData(formTipolinProducto);
    API.post("tipolinproductos/save", formData).then((data) => {
        if (data.success) {
            Swal.fire({ icon: "success", text: data.msg }).then(() => location.reload());
            cancelarTipolinProducto();
        } else {
            Swal.fire({ icon: "error", title: "Error", text: data.msg });
        }
    }).catch((e) => {
        console.error("Error guardando datos:", e);
    });
}

function limpiarForm() {
    formTipolinProducto.reset();
    document.querySelector("#cod_tipolinproducto").value = "0";
}

function editarTipolinProducto(id) {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    API.get("tipolinproductos/getOneTipolinProducto?id=" + id).then((data) => {
        if (data.success) mostrarDatosForm(data.records[0]);
        else Swal.fire({ icon: "error", title: "Error", text: data.msg });
    }).catch((e) => console.error("Error:", e));
}

function mostrarDatosForm(record) {
    document.querySelector("#cod_tipolinproducto").value = record.cod_tipolinproducto;
    document.querySelector("#nombre_linproducto").value = record.nombre_linproducto;
    document.querySelector("#descripcion_linproducto").value = record.descripcion_linproducto;
}

function eliminarTipolinProducto(id) {
    Swal.fire({
        title: "¿Está seguro de eliminar el registro?",
        showDenyButton: true,
        confirmButtonText: "Sí",
        denyButtonText: "No"
    }).then((resultado) => {
        if (resultado.isConfirmed) {
            API.get("tipolinproductos/deleteTipolinProducto?id=" + id).then((data) => {
                if (data.success) {
                    Swal.fire({ icon: "success", text: data.msg }).then(() => location.reload());
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "No se puede eliminar",
                        text: data.msg || "Este tipo de línea de producto podría tener productos relacionados."
                    });
                }
            }).catch((e) => console.error("Error:", e));
        }
    });
}
////////////////////////////////////////// Permisos temporales cambios///////////////////////////////////////////////////////////////////////

function verificarYEditar(id) {
    API.get(`tipolinproductos/verificarPermiso?modulo=tipolinproductos&accion=editar&id_registro=${id}`).then(res => {
        if (res.autorizado) editarTipolinProducto(id);
        else bloquearAccion('editar', id);
    });
}

function verificarYEliminar(id) {
    API.get(`tipolinproductos/verificarPermiso?modulo=tipolinproductos&accion=eliminar&id_registro=${id}`).then(res => {
        if (res.autorizado) eliminarTipolinProducto(id);
        else bloquearAccion('eliminar', id);
    });
}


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
            formData.append("modulo", "tipolinproductos");
            formData.append("accion", accion);
            formData.append("id_registro", result.value === 'único' ? idRegistro : '');

            API.post("tipolinproductos/solicitarPermiso", formData).then((data) => {
                // ✅ Mostrar errores detallados si los hay
                if (data.success) {
                    Swal.fire("Solicitud enviada", data.msg, "success");
                } else {
                    console.error("Error en la solicitud:", data);
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: `${data.msg}\n${data.error ?? ''}`
                    });
                }
            }).catch((e) => {
                console.error("Error de red o conexión:", e);
                Swal.fire("Error", "Error de red: " + e.message, "error");
            });
        }
    });
}

///////////BOTON AYUDA////////////////
document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Como llenar el fomulario Linea de productos?',
                html: `
                    <div style="text-align: left; font-size: 18px;">
                        <p><strong>Nombre:</strong><br>
                        Ingresar el nombre del tipo de línea de producto.<br>
                        <em>Ejemplo: Textiles, Cerámica, Joyería</em></p>

                        <p><strong>Descripción:</strong><br>
                        Escribir una breve descripción que detalle qué incluye esa línea.<br>
                        <em>Ejemplo: Productos hechos con hilo y tela artesanal.</em></p>

                        <hr>

                        <p><strong>Cancelar:</strong><br>
                        Cierra el formulario sin guardar los cambios.<br>
                        <em>Ejemplo: Si deseas salir sin registrar nada.</em></p>

                        <p><strong>Guardar:</strong><br>
                        Guarda los datos ingresados en el sistema.<br>
                        <em>Ejemplo: Una vez completado el formulario correctamente.</em></p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 600
            });
        });
    }
});
