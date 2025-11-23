// Variables globales y selectores
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const contentTable = document.querySelector("#contentTable tbody");
const API = new Api();
const selectProveedor = document.querySelector("#t_proveedor_id_proveedor");
const selectEmpleado = document.querySelector("#t_empleado_id_empleado");
/////////////////////////////////////////////////////////////////
document.addEventListener("DOMContentLoaded", () => {
    const btnCancelar = document.querySelector("#btnCancelar");
    const formCompra = document.querySelector("#formCompra");

    if (btnCancelar) {
        btnCancelar.addEventListener("click", cancelarCompra);
    }

    if (formCompra) {
        formCompra.addEventListener("submit", guardarCompra);
    }

    cargarDatos(); 
    cargarProveedores();
    cargarEmpleados();
});
//////////////////////////////////////////////////////////////////

// Funciones
function agregarCompra() 
{
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm();  // Llamamos a limpiarForm para limpiar el formulario
}

function cancelarCompra() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos();  // Volvemos a cargar la lista después de cancelar
}

// Cargar lista de compras
function cargarDatos() {
    API.get("compras/getAll").then(
        (data) => 
        {
            crearTabla(data.records);
        }
    ).catch(
        (e) => 
            {
                console.error(`Error en la conexión http al cargar compras: ${e}`);
            }
    );
}

// Crear la tabla de compras
function crearTabla(records) 
{
    let html="";
    records.forEach((item, index) => {
        html+=`
            <tr>
                <td>${index + 1}</td>
                <td>${item.id_compra}</td>
                <td>${item.fecha_compra}</td>
                <td>$${item.total_compra}</td>
                <td>${item.nombre_proveedor}</td>
                <td>${item.nombre_empleado}</td>
                <td>
                    <!-- Bloqueo de botón EDITAR si el usuario no es Administrador -->
                    <button type="button" class="btn btn-primary"
                        onclick="${userTipo === 'Administrador' ? `editarCompra(${item.id_compra})` : `verificarYEditar(${item.id_compra})`}">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-danger"
                        onclick="${userTipo === 'Administrador' ? `eliminarCompra(${item.id_compra})` : `verificarYEliminar(${item.id_compra})`}">
                        <i class="bi bi-trash"></i>
                    </button>
                    <!-- Bloqueo de botón ELIMINAR si el usuario no es Administrador -->
                    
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
// ACLARACION! bloque usado para actualizar una compra (guarda solo cuando es edición, ya no se crean compras nuevas desde aquí)
function guardarCompra(event)
{
    event.preventDefault();
    const formData = new FormData(formCompra);
    
    API.post("compras/save", formData).then(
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
                cancelarCompra();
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

// Limpiar el formulario de compras
function limpiarForm()
{
    formCompra.reset();
    document.querySelector("#id_compra").value = "0";
}

// Función para editar una compra
function editarCompra(id) 
{
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    API.get("compras/getOneCompra?id="+id).then(
        (data) =>
        {
            if (data.success)
            {
                mostrarDatosForm(data.records[0]);
            }
            else
            {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg
                })
            }
        }
    ).catch(
        (e) => 
        {
            console.error("Error: ",e);
        }
    );
}

// Mostrar los datos de una compra en el formulario
function mostrarDatosForm(record)
{
    const fecha_sola = record.fecha_compra ? record.fecha_compra.split(" ")[0] : "";
    const { id_compra, total_compra, t_proveedor_id_proveedor, t_empleado_id_empleado } = record;
    document.querySelector("#fecha_compra").value = fecha_sola;
    document.querySelector("#total_compra").value = total_compra;
    document.querySelector("#t_proveedor_id_proveedor").value = t_proveedor_id_proveedor;
    document.querySelector("#t_empleado_id_empleado").value = t_empleado_id_empleado;
    document.querySelector("#id_compra").value = id_compra;
}

// Cargar proveedores en el campo select
function cargarProveedores() {
    API.get("proveedores/getAll").then((data) => {
        let proveedores = data.records;
        selectProveedor.innerHTML = '<option value="">Seleccione un proveedor</option>';
        proveedores.forEach((proveedor) => {
            let option = document.createElement("option");
            option.value = proveedor.id_proveedor;
            option.text = `${proveedor.identificador_unico} - ${proveedor.nombre_proveedor}`; //CONCATENA EL ID Y EL NOMBRE DEL PROVEEDOR MOSTRABLE EN EL FORMULARIO
            selectProveedor.appendChild(option);
        });
    }).catch((error) => {
        console.error("Error cargando proveedores: ", error);
    });
}

// Cargar empleados en el campo select
function cargarEmpleados() {
    API.get("compras/get_All").then((data) => {
        let empleados = data.records;
        selectEmpleado.innerHTML = '<option value="">Seleccione un empleado</option>';
        empleados.forEach((empleado) => {
            let option = document.createElement("option");
            option.value = empleado.id_empleado;
            option.text = `${empleado.id_empleado} - ${empleado.nombre_empleado}`; //SE CONCATENA TANTO EL ID Y EL NOMBRE DEL EMPLEADO
            selectEmpleado.appendChild(option);
        });
    }).catch((error) => {
        console.error("Error cargando empleados: ", error);
    });
}

function eliminarCompra(id)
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
                API.get("compras/deleteCompra?id="+id).then(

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
//Se agrego para permisos
function verificarYEditar(id) {
    API.get(`compras/verificarPermiso?accion=editar&id_registro=${id}`).then(res => {
        if (res.autorizado) editarCompra(id);
        else bloquearAccion('editar', id);
    });
}

function verificarYEliminar(id) {
    API.get(`compras/verificarPermiso?accion=eliminar&id_registro=${id}`).then(res => {
        if (res.autorizado) eliminarCompra(id);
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
            formData.append("accion", accion);
            formData.append("id_registro", result.value === 'único' ? idRegistro : '');

            API.post("compras/solicitarPermiso", formData).then((data) => {
                Swal.fire("Solicitud enviada", data.msg, "success");
            });
        }
    });
}
