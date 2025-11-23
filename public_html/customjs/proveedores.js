// Variables globales y selectores
const btnNew = document.querySelector("#btnAgregar");
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formProveedor = document.querySelector("#formProveedor");
//////////////////////
const direccionProveedor = document.querySelector("#direccion_proveedor");
/////////////////////
const API = new Api();

// Configuración de eventos
btnNew.addEventListener("click", agregarProveedor);
btnCancelar.addEventListener("click", cancelarProveedor);

document.addEventListener("DOMContentLoaded",cargarDatos);

formProveedor.addEventListener("submit", guardarProveedor);

//////////////Validar datos no validos en la direccion del proveedor//////////////////
direccionProveedor.addEventListener("input", () =>
{
    direccionProveedor.value = direccionProveedor.value.replace(/[^A-Za-z0-9áéíóúÁÉÍÓÚñÑ\s,.-]/g, '');
});
///////////////////////////////

// Funciones
function agregarProveedor() 
{
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm();  // Llamamos a limpiarForm para limpiar el formulario
}

function cancelarProveedor() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos();  // Volvemos a cargar la lista después de cancelar
}

// Cargar lista de proveedores
function cargarDatos() {
    API.get("proveedores/getAll").then(
        (data) => 
        {
            crearTabla(data.records);
        }
    ).catch(
        (e) => 
            {
                console.error(`Error en la conexión http al cargar proveedores: ${e}`);
            }
    );
}

function crearTabla(records) {
    let html = "";
    records.forEach((item, index) => {
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.identificador_unico}</td>
                <td>${item.nombre_proveedor}</td>
                <td>${item.direccion_proveedor}</td>
                <td>${item.telefono_proveedor}</td>
                <td>
                <!--Permitir editar solo si es Administrador, de lo contrario bloquear -->
                    <button type="button" class="btn btn-primary"
                        onclick="${userTipo === 'Administrador' ? `editarProveedor(${item.id_proveedor})` : `verificarYEditar(${item.id_proveedor})`}">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                <!--Permitir eliminar solo si es Administrador, de lo contrario bloquear -->   
                   <button type="button" class="btn btn-danger"
                        onclick="${userTipo === 'Administrador' ? `eliminarProveedor(${item.id_proveedor})` : `verificarYEliminar(${item.id_proveedor})`}">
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

function guardarProveedor(event)
{
    event.preventDefault();
    const formData = new FormData(formProveedor);
    
    API.post("proveedores/save", formData).then(
        (data) => 
        {
            if (data.success) 
            {
                Swal.fire({
                    icon: "success",
                    text: data.msg
                }).then(() => {
                    location.reload(); // Recarga completa del navegador después de mostrar el mensaje de éxito
                });
                cancelarProveedor();
            }
            else
            {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg
                });
            }
        }
    ).catch(
        (e) => 
        {
            console.error("Error, guardando datos:", e);
        }
    );
}

function limpiarForm()
{
    formProveedor.reset();
    document.querySelector("#id_proveedor").value = "0";
}


// Función para editar un proveedor
function editarProveedor(id) 
{
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    API.get("proveedores/getOneProveedor?id="+id).then(
        (data)=>
        {
            if (data.success)
                {
                    mostrarDatosForm(data.records[0]);
                }
                else
                {
                    Swal.fire({
                        icon:"error",
                        title:"Error",
                        text: data.msg
                    })
                }
        }
    ).catch(
        (e)=>
            {
                console.error("Error: ",e);
            }
    );
}

function mostrarDatosForm(record)
{
    const {id_proveedor, nombre_proveedor, direccion_proveedor, telefono_proveedor} = record;
    document.querySelector("#nombre_proveedor").value = nombre_proveedor;
    document.querySelector("#direccion_proveedor").value = direccion_proveedor;
    document.querySelector("#telefono_proveedor").value = telefono_proveedor;
    document.querySelector("#id_proveedor").value = id_proveedor;
}
function eliminarProveedor(id)
{
    Swal.fire({
        title:"¿Esta seguro de eliminar el registro?",
        showDenyButton:true,
        confirmButtonText:"Si",
        denyButtonText:"No"
    }).then(

        (resultado)=>
        {
            if (resultado.isConfirmed)
            {
                API.get("proveedores/deleteProveedor?id="+id).then(

                    (data)=>
                    {
                        if (data.success)
                            {
                                Swal.fire({
                                    icon:"success",
                                    text:data.msg
                                }).then(() => {
                                    location.reload();
                                    
                                });
                            }
                            else
                            {
                                Swal.fire({
                                    icon: "error",
                                    title: "Error",
                                    text: data.msg
                                });
                            }
                    }

                ).catch(
                    (e)=>
                        {
                            console.log("Error:",e);
                        }
                );
            }
        }

    );
}
//Se agrego permisos
function verificarYEditar(id) {
    API.get(`proveedores/verificarPermiso?modulo=proveedores&id_registro=${id}&accion=editar`).then(res => {
        if (res.autorizado) editarProveedor(id);
        else bloquearAccion('editar', id);
    });
}

function verificarYEliminar(id) {
    API.get(`proveedores/verificarPermiso?modulo=proveedores&id_registro=${id}&accion=eliminar`).then(res => {
        if (res.autorizado) eliminarProveedor(id);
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
            if (!value) {
                return "Debes seleccionar una opción";
            }
        },
        showCancelButton: true,
        confirmButtonText: "Solicitar permiso",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append("modulo", "proveedores");
            formData.append("accion", accion);
            formData.append("id_registro", result.value === 'único' ? idRegistro : '');

            API.post("proveedores/solicitarPermiso", formData).then((data) => {
                Swal.fire("Solicitud enviada", data.msg, "success");
            });
        }
    });
}

///////////BOTON AYUDA/////////////
document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Cómo llenar el formulario de Proveedores?',
                html: `
                    <div style="text-align: left; font-size: 17px;">
                        <p><strong>1. Campo para colocar el nombre del proveedor:</strong><br>
                        Aquí se ingresa el nombre y apellido del proveedor. Este campo es obligatorio para identificar claramente a cada proveedor en el sistema.<br>
                        <em>Ejemplo: Carlos Pérez</em></p>

                        <p><strong>2. Campo para colocar la dirección del proveedor:</strong><br>
                        Permite escribir la dirección física o ubicación del proveedor. Es útil para tener una referencia completa del origen de los productos o servicios.</p>

                        <p><strong>3. Campo para ingresar un número de teléfono:</strong><br>
                        Se introduce el número telefónico de contacto del proveedor. Este dato es importante para establecer comunicación rápida en caso de consultas, pedidos o seguimiento de entregas.<br>
                        <em>Formato sugerido: 1234-5678</em></p>

                        <hr>

                        <p><strong>4. Botón Cancelar:</strong><br>
                        Al hacer clic, se anulan todos los datos escritos en el formulario y se regresa a la vista anterior sin guardar ningún cambio. Útil si se desea abandonar el registro o corregir desde cero.</p>

                        <p><strong>5. Botón Guardar:</strong><br>
                        Este botón guarda la información ingresada en el formulario. Antes de registrar, el sistema valida que los campos obligatorios estén completos. Si todo está correcto, se almacena el nuevo proveedor en la base de datos y queda disponible para futuras operaciones como compras.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 700
            });
        });
    }
});


